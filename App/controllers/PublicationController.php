<?php

/**
 * PublicationController - Contrôleur des publications (public + création/édition membre)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/PublicationModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../views/publications/VuePublications.php';
require_once __DIR__ . '/../views/publications/VuePublicationCreate.php';
require_once __DIR__ . '/../views/publications/VuePublicationEdit.php';
require_once __DIR__ . '/../views/publications/VuePublicationDetail.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class PublicationController extends BaseController
{
    private $pubModel;
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->pubModel  = new PublicationModel();
        $this->userModel = new UserModel();
    }

    // =========================================================================
    // ACTIONS PUBLIQUES
    // =========================================================================

    /**
     * Affiche la liste publique des publications
     */
    public function liste()
    {
        $filters = $this->getFiltresRequete();
        $sort    = $this->getTriRequete();

        $publications = $this->pubModel->getAll($filters);
        $this->enrichirEtTrierPublications($publications, $sort);

        $data = [
            'titre'        => 'Base Documentaire',
            'publications' => $publications,
            'filters'      => $filters,
            'sort'         => $sort,
            'annees'       => $this->pubModel->getAnnees(),
            'domaines'     => $this->pubModel->getDomaines(),
            'auteurs'      => $this->userModel->getAll(),
            'parametres'   => $this->getParametres()
        ];

        $vue = new VuePublications($data);
        $vue->afficher();
    }

    /**
     * Affiche le détail d'une publication
     */
    public function detail($id)
    {
        $pub = $this->pubModel->getById($id);

        if (!$pub) {
            $this->redirect('/publications');
        }

        $data = [
            'titre'       => $pub['titre'],
            'publication' => $pub,
            'auteurs'     => $this->pubModel->getAuteurs($id),
            'parametres'  => $this->getParametres()
        ];

        $vue = new VuePublicationDetail($data);
        $vue->afficher();
    }

    /**
     * Affiche et traite le formulaire de création
     */
    public function create()
    {
        $this->requireAuth();

        $projetId = $this->get('projet_id') ?? $this->post('projet_id');
        $message  = null;

        if ($this->isPost()) {
            $result = $this->traiterCreation($projetId);

            if ($result['succes']) {
                return; // Redirection gérée dans traiterCreation
            }
            $message = $result['message'];
        }

        $vue = new VuePublicationCreate([
            'titre'             => 'Nouvelle Publication',
            'projet_id_prefill' => $projetId,
            'message'           => $message,
            'domaines'          => $this->pubModel->getDomaines(),
            'tous_auteurs'      => $this->userModel->getAll(),
            'parametres'        => $this->getParametres()
        ]);
        $vue->afficher();
    }

    /**
     * Affiche et traite le formulaire d'édition
     */
    public function edit($id)
    {
        $this->requireAuth();
        $pub = $this->pubModel->getById($id);

        if (!$pub) {
            $this->redirect('/dashboard');
        }

        $message = null;

        if ($this->isPost()) {
            $result = $this->traiterEdition($id, $pub);
            $message = $result['message'];
            $pub = $this->pubModel->getById($id);
        }

        $currentAuteursIds = $this->getIdsAuteurs($id);

        $vue = new VuePublicationEdit([
            'titre'               => 'Modifier la publication',
            'pub'                 => $pub,
            'message'             => $message,
            'domaines'            => $this->pubModel->getDomaines(),
            'tous_auteurs'        => $this->userModel->getAll(),
            'current_auteurs_ids' => $currentAuteursIds,
            'parametres'          => $this->getParametres()
        ]);
        $vue->afficher();
    }

    /**
     * Supprime ou détache une publication
     */
    public function delete($id)
    {
        $this->requireAuth();

        // Cas 1 : Détachement d'un projet
        $projetId = $this->post('projet_id');
        if (!empty($projetId)) {
            $this->pubModel->detachProjet($id, $projetId);
            $this->redirect('/admin/projets/' . $projetId . '/edit');
        }

        // Cas 2 : Suppression totale
        $this->pubModel->delete($id);
        $this->redirect('/dashboard');
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Gère la logique de création
     */
    private function traiterCreation($projetId)
    {
        // 1. Upload Fichier
        $uploadResult = $this->gererUploadFichier();
        if (!$uploadResult['succes']) {
            return ['succes' => false, 'message' => $uploadResult['message']];
        }

        // 2. Préparation des données
        $data = [
            'titre'            => $this->post('titre'),
            'type'             => $this->post('type'),
            'resume'           => $this->post('resume'),
            'domaine'          => $this->post('domaine'),
            'date_publication' => $this->post('date_publication') ?: date('Y-m-d'),
            'doi'              => $this->post('doi'),
            'url_fichier'      => $uploadResult['path'],
            'statut'           => 'soumis'
        ];

        // 3. Insertion
        $newPubId = $this->pubModel->create($data);

        if ($newPubId) {
            // 4. Gestion des auteurs
            $auteurs = $_POST['auteurs'] ?? [$this->getUserId()];
            $this->gererAuteurs($newPubId, $auteurs, false);

            // 5. Liaison Projet
            if (!empty($projetId)) {
                $this->pubModel->lierProjet($newPubId, $projetId);
                $this->redirect('/projets/' . $projetId . '/edit#pub-section');
            }

            $this->redirect('/dashboard');
        }

        return ['succes' => false, 'message' => "Erreur lors de l'insertion en base."];
    }

    /**
     * Gère la logique d'édition
     */
    private function traiterEdition($id, $pubActuelle)
    {
        $dataUpdate = [
            'titre'            => $this->post('titre'),
            'resume'           => $this->post('resume'),
            'type'             => $this->post('type'),
            'date_publication' => $this->post('date_publication'),
            'doi'              => $this->post('doi'),
            'domaine'          => $this->post('domaine'),
            'url_fichier'      => $pubActuelle['url_fichier']
        ];

        // Upload Fichier si nouveau
        $file = $this->file('fichier');
        if ($file && $file['size'] > 0) {
            $uploadResult = $this->gererUploadFichier();

            if ($uploadResult['succes']) {
                // Suppression de l'ancien fichier
                if ($pubActuelle['url_fichier']) {
                    $this->deleteUpload($pubActuelle['url_fichier']);
                }
                $dataUpdate['url_fichier'] = $uploadResult['path'];
            } else {
                return ['succes' => false, 'message' => $uploadResult['message']];
            }
        }

        if ($this->pubModel->update($id, $dataUpdate)) {
            $auteursSelectionnes = $_POST['auteurs'] ?? [$this->getUserId()];
            $this->gererAuteurs($id, $auteursSelectionnes, true);
            return ['succes' => true, 'message' => "Succès : Publication mise à jour."];
        }

        return ['succes' => false, 'message' => "Erreur lors de la mise à jour."];
    }

    /**
     * Gère l'upload physique du fichier PDF
     */
    private function gererUploadFichier()
    {
        $file = $this->file('fichier');

        if (!$file || $file['size'] == 0) {
            return ['succes' => true, 'path' => null, 'message' => null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $msg = ($file['error'] === UPLOAD_ERR_INI_SIZE)
                ? "Fichier trop volumineux."
                : "Erreur upload code " . $file['error'];
            return ['succes' => false, 'message' => $msg];
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($extension !== 'pdf') {
            return ['succes' => false, 'message' => "Seul le format PDF est accepté."];
        }

        $result = $this->handleUpload($file, 'pubs', ['application/pdf'], 20971520); // 20MB max

        if ($result['success']) {
            return ['succes' => true, 'path' => $result['path']];
        }

        return ['succes' => false, 'message' => $result['error']];
    }

    /**
     * Gère l'association des auteurs
     */
    private function gererAuteurs($pubId, $auteursIds, $isUpdate = false)
    {
        if ($isUpdate) {
            $anciens = $this->pubModel->getAuteurs($pubId);
            foreach ($anciens as $a) {
                $this->pubModel->removeAuteur($pubId, $a['id']);
            }
        }

        if (is_array($auteursIds)) {
            foreach ($auteursIds as $auteurId) {
                $this->pubModel->addAuteur($pubId, $auteurId);
            }
        }
    }

    private function getFiltresRequete(): array
    {
        return [
            'search'    => $this->get('q'),
            'type'      => $this->get('type'),
            'annee'     => $this->get('annee'),
            'domaine'   => $this->get('domaine'),
            'auteur_id' => $this->get('auteur'),
            'equipe_id' => $this->get('equipe'),
            'statut'    => 'valide'
        ];
    }

    private function getTriRequete(): string
    {
        return $this->get('sort', 'date_desc');
    }

    private function enrichirEtTrierPublications(array &$publications, string $sort): void
    {
        foreach ($publications as &$pub) {
            $pub['auteurs'] = $this->pubModel->getAuteurs($pub['id']);
        }
        unset($pub);

        usort($publications, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'date_asc':
                    return strtotime($a['date_publication']) - strtotime($b['date_publication']);
                case 'titre_asc':
                    return strcasecmp($a['titre'], $b['titre']);
                case 'titre_desc':
                    return strcasecmp($b['titre'], $a['titre']);
                case 'type':
                    return strcasecmp($a['type'], $b['type']);
                default:
                    return strtotime($b['date_publication']) - strtotime($a['date_publication']);
            }
        });
    }

    private function getIdsAuteurs($pubId): array
    {
        $auteurs = $this->pubModel->getAuteurs($pubId);
        return array_map(fn($a) => $a['id'], $auteurs);
    }

    // =========================================================================
    // RAPPORT BIBLIOGRAPHIQUE PDF (Pour l'utilisateur connecté)
    // =========================================================================

    /**
     * Génère le rapport bibliographique PDF de l'utilisateur connecté
     */
    public function monRapport()
    {
        $this->requireAuth();

        $id = $this->getUserId();
        $auteur = $this->userModel->getById($id);

        if (!$auteur) {
            $this->redirect('/dashboard');
            return;
        }

        $publications = $this->pubModel->getRapportParAuteur($id);
        $stats        = $this->pubModel->getStatistiquesAuteur($id);
        $parametres   = $this->getParametres();

        $typesLabels = [
            'article'       => 'Article',
            'these'         => 'These',
            'rapport'       => 'Rapport',
            'communication' => 'Communication',
            'poster'        => 'Poster'
        ];

        // Grouper par année
        $publicationsParAnnee = [];
        foreach ($publications as $pub) {
            $year = date('Y', strtotime($pub['date_publication']));
            if (!isset($publicationsParAnnee[$year])) {
                $publicationsParAnnee[$year] = [];
            }
            $publicationsParAnnee[$year][] = $pub;
        }
        krsort($publicationsParAnnee);

        ob_start();
        include __DIR__ . '/../views/rapports/template_rapport_publications_auteur_pdf.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        if (ob_get_length()) ob_end_clean();
        $nomAuteur = strtolower(str_replace(' ', '_', $auteur['nom'] . '_' . $auteur['prenom']));
        $fileName  = "Mon_Rapport_Bibliographique_{$nomAuteur}_" . date('Ymd_His') . ".pdf";
        $dompdf->stream($fileName, ["Attachment" => false]);
        exit();
    }
}
