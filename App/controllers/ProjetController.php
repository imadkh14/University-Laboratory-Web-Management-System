<?php

/**
 * ProjetController - Contrôleur des projets (public + création/édition membre)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ProjetModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PublicationModel.php';
require_once __DIR__ . '/../models/PartenaireModel.php';
require_once __DIR__ . '/../views/projets/VueProjets.php';
require_once __DIR__ . '/../views/projets/VueProjetDetail.php';
require_once __DIR__ . '/../views/projets/VueProjetEdit.php';
require_once __DIR__ . '/../views/projets/VueProjetCreate.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class ProjetController extends BaseController
{
    private $projetModel;
    private $userModel;
    private $pubModel;
    private $partenaireModel;

    public function __construct()
    {
        parent::__construct();

        $this->projetModel     = new ProjetModel();
        $this->userModel       = new UserModel();
        $this->pubModel        = new PublicationModel();
        $this->partenaireModel = new PartenaireModel();
    }

    // =========================================================================
    // ACTIONS PUBLIQUES
    // =========================================================================

    /**
     * Affiche le catalogue des projets
     */
    public function liste()
    {
        $filters = $this->getFiltresRequete();
        $sort    = $this->getTriRequete();

        $projets = $this->projetModel->getAll($filters);
        $projets = $this->trierProjets($projets, $sort);
        $projets = $this->preparerProjets($projets);

        $data = [
            'titre'        => 'Catalogue des projets',
            'projets'      => $projets,
            'themes'       => $this->projetModel->getThemes(),
            'responsables' => $this->projetModel->getResponsables(),
            'filters'      => $filters,
            'sort'         => $sort,
            'parametres'   => $this->getParametres()
        ];

        $vue = new VueProjets($data);
        $vue->afficher();
    }

    /**
     * Affiche le détail public d'un projet
     */
    public function detail($id)
    {
        $projet = $this->projetModel->getById($id);

        if (!$projet) {
            $this->redirect('/projets');
        }

        $data = [
            'titre'        => "Projet : " . $projet['titre'],
            'projet'       => $projet,
            'membres'      => $this->projetModel->getMembres($id),
            'partenaires'  => $this->projetModel->getPartenaires($id),
            'publications' => $this->getPublicationsProjet($id),
            'parametres'   => $this->getParametres()
        ];

        $vue = new VueProjetDetail($data);
        $vue->afficher();
    }

    /**
     * Affiche et traite le formulaire de création de projet
     */
    public function create()
    {
        $this->requireAuth();
        $userId = $this->getUserId();

        if (!$this->peutCreerProjet($userId)) {
            $this->redirect('/dashboard');
        }

        $message = null;
        $isAdmin = $this->isAdmin();

        if ($this->isPost()) {
            if ($this->traiterCreationProjet($isAdmin, $userId)) {
                $this->redirect('/dashboard');
            } else {
                $message = "Erreur lors de la création.";
            }
        }

        $listeResponsables = $isAdmin ? $this->userModel->getResponsablesPotentiels() : [];
        $partenaires = $this->partenaireModel->getAll();

        $vue = new VueProjetCreate([
            'titre'              => 'Nouveau projet',
            'message'            => $message,
            'is_admin'           => $isAdmin,
            'liste_responsables' => $listeResponsables,
            'partenaires'        => $partenaires,
            'parametres'         => $this->getParametres()
        ]);
        $vue->afficher();
    }

    /**
     * Affiche et traite l'édition d'un projet
     */
    public function edit($id)
    {
        $this->requireAuth();
        $projet = $this->projetModel->getById($id);

        if (!$projet) {
            $this->redirect('/dashboard');
        }

        $userId  = $this->getUserId();
        $isAdmin = $this->isAdmin();

        // Vérification des droits sur ce projet
        if ($projet['responsable_id'] != $userId && !$isAdmin) {
            $this->redirect('/dashboard');
        }

        $message = null;

        if ($this->isPost()) {
            $message = $this->traiterEditionProjet($id, $projet, $isAdmin);
            $projet = $this->projetModel->getById($id);
        }

        $vue = new VueProjetEdit([
            'titre'                    => 'Gestion du projet',
            'projet'                   => $projet,
            'membres'                  => $this->projetModel->getMembres($id),
            'tous_utilisateurs'        => $this->userModel->getAll(),
            'projet_pubs'              => $this->getPublicationsProjet($id),
            'publications_disponibles' => $this->pubModel->getNonLieesAuProjet($id),
            'responsables'             => $isAdmin ? $this->userModel->getResponsablesPotentiels() : [],
            'partenaires'              => $this->projetModel->getPartenaires($id),
            'tous_partenaires'         => $this->partenaireModel->getAll(),
            'is_admin'                 => $isAdmin,
            'message'                  => $message,
            'parametres'               => $this->getParametres()
        ]);
        $vue->afficher();
    }

    /**
     * Génère un rapport PDF pour un projet spécifique
     */
    public function rapportProjet($id)
    {
        $this->requireAuth();
        $projet = $this->projetModel->getById($id);

        if (!$projet) {
            $this->redirect('/dashboard');
        }

        $userId  = $this->getUserId();
        $isAdmin = $this->isAdmin();

        // Vérification des droits sur ce projet
        if ($projet['responsable_id'] != $userId && !$isAdmin) {
            $this->redirect('/dashboard');
        }

        // Récupérer toutes les données du projet
        $membres = $this->projetModel->getMembres($id);
        $publications = $this->getPublicationsProjet($id);
        $partenaires = $this->projetModel->getPartenaires($id);
        $responsable = $this->userModel->getById($projet['responsable_id']);

        // Générer le HTML du rapport
        ob_start();
        include __DIR__ . '/../views/projets/template_rapport_projet_pdf.php';
        $html = ob_get_clean();

        // Configuration de Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Nom du fichier basé sur le titre du projet
        $titreSanitized = preg_replace('/[^a-zA-Z0-9_-]/', '_', $projet['titre']);
        $titreSanitized = substr($titreSanitized, 0, 50);
        $fileName = "Rapport_Projet_" . $titreSanitized . "_" . date('Ymd_His') . ".pdf";

        $dompdf->stream($fileName, ["Attachment" => false]);
        exit();
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Traite les différentes actions du formulaire d'édition
     */
    private function traiterEditionProjet($id, $projetActuel, $isAdmin)
    {
        // 1. Mise à jour des informations générales
        if (isset($_POST['update_info'])) {
            $data = [
                'titre'          => $this->post('titre'),
                'theme'          => $this->post('theme'),
                'statut'         => $this->post('statut') ?: $projetActuel['statut'],
                'date_fin'       => $this->post('date_fin') ?: null,
                'avancement'     => $this->post('avancement') ?: 0,
                'responsable_id' => $isAdmin ? ($this->post('responsable_id') ?: $projetActuel['responsable_id']) : $projetActuel['responsable_id']
            ];

            if ($this->projetModel->update($id, $data)) {
                return "Informations mises à jour.";
            }
        }

        // 2. Gestion des membres
        if (isset($_POST['add_member']) && $this->post('new_member_id')) {
            $this->projetModel->addMembre($id, $this->post('new_member_id'));
            return "Membre ajouté.";
        }
        if ($this->post('remove_member_id')) {
            $this->projetModel->removeMembre($id, $this->post('remove_member_id'));
            return "Membre retiré.";
        }

        // 3. Gestion des publications
        if ($this->post('lier_publication_id')) {
            if ($this->pubModel->lierProjet($this->post('lier_publication_id'), $id)) {
                return "Publication liée avec succès au projet.";
            }
            return "Erreur : Impossible de lier la publication.";
        }

        // 4. Gestion des partenaires
        if (isset($_POST['add_partenaire']) && $this->post('new_partenaire_id')) {
            $this->projetModel->addPartenaire($id, $this->post('new_partenaire_id'));
            return "Partenaire ajouté.";
        }
        if (isset($_POST['create_partenaire']) && $this->post('new_part_nom')) {
            $logoPath = $this->handleLogoUpload();

            $newPartId = $this->partenaireModel->create([
                'nom'      => $this->post('new_part_nom'),
                'type'     => $this->post('new_part_type'),
                'url_logo' => $logoPath
            ]);
            if ($newPartId) {
                $this->projetModel->addPartenaire($id, $newPartId);
                return "Nouveau partenaire créé et ajouté.";
            }
        }
        if ($this->post('remove_partenaire_id')) {
            $this->projetModel->removePartenaire($id, $this->post('remove_partenaire_id'));
            return "Partenaire retiré.";
        }

        // Validation administrative
        if (isset($_POST['valider_projet']) && $isAdmin) {
            $this->projetModel->update($id, ['statut' => 'en_cours']);
            return "Projet validé.";
        }

        return null;
    }

    /**
     * Traite la création d'un projet
     */
    private function traiterCreationProjet($isAdmin, $userId)
    {
        $statutInitial = $isAdmin ? 'en_cours' : 'en_attente';
        $responsableId = ($isAdmin && $this->post('responsable_id'))
            ? $this->post('responsable_id')
            : $userId;

        // Gestion des partenaires
        $partenairesIds = $_POST['partenaires'] ?? [];

        if ($this->post('new_part_nom')) {
            $logoPath = $this->handleLogoUpload();

            $newPartId = $this->partenaireModel->create([
                'nom'      => $this->post('new_part_nom'),
                'type'     => $this->post('new_part_type'),
                'url_logo' => $logoPath
            ]);
            if ($newPartId) {
                $partenairesIds[] = $newPartId;
            }
        }

        $data = [
            'titre'            => $this->post('titre'),
            'theme'            => $this->post('theme'),
            'date_debut'       => $this->post('date_debut'),
            'date_fin'         => $this->post('date_fin') ?: null,
            'type_financement' => $this->post('type_financement'),
            'statut'           => $statutInitial,
            'responsable_id'   => $responsableId,
            'partenaires'      => $partenairesIds
        ];

        return $this->projetModel->create($data);
    }

    /**
     * Gère l'upload du logo partenaire
     */
    private function handleLogoUpload(): ?string
    {
        $file = $this->file('new_part_logo');

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $result = $this->handleUpload($file, 'logos', $allowedTypes, 2097152); // 2MB max

        return $result['success'] ? $result['path'] : null;
    }

    /**
     * Vérifie si l'utilisateur a le droit de créer un projet
     */
    private function peutCreerProjet($userId): bool
    {
        $user = $this->userModel->getById($userId);
        $grade = $user['grade'] ?? '';
        $role = $user['role'];

        if ($role === 'admin') return true;

        $gradesAutorises = ['MCA', 'Professeur', 'Professor', 'Maitre de conference A', 'Maître de Conférences A'];
        return in_array($grade, $gradesAutorises);
    }

    /**
     * Récupère les publications d'un projet avec auteurs
     */
    private function getPublicationsProjet($projetId): array
    {
        $publications = $this->projetModel->getPublications($projetId);

        foreach ($publications as &$pub) {
            $pub['auteurs'] = $this->pubModel->getAuteurs($pub['id']);
        }

        return $publications;
    }

    private function getFiltresRequete(): array
    {
        return [
            'theme'          => $this->get('theme'),
            'statut'         => $this->get('statut'),
            'responsable_id' => $this->get('responsable_id'),
            'search'         => $this->get('search')
        ];
    }

    private function getTriRequete(): string
    {
        return $this->get('sort', 'date_desc');
    }

    private function trierProjets(array $projets, string $sort): array
    {
        usort($projets, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'titre_asc':
                    return strcmp($a['titre'] ?? '', $b['titre'] ?? '');
                case 'titre_desc':
                    return strcmp($b['titre'] ?? '', $a['titre'] ?? '');
                case 'avancement_desc':
                    return ($b['avancement'] ?? 0) <=> ($a['avancement'] ?? 0);
                default:
                    $dateA = isset($a['date_debut']) ? strtotime($a['date_debut']) : 0;
                    $dateB = isset($b['date_debut']) ? strtotime($b['date_debut']) : 0;
                    return $dateB <=> $dateA;
            }
        });
        return $projets;
    }

    private function preparerProjets(array $projets): array
    {
        foreach ($projets as &$p) {
            $p['membres_preview'] = $this->projetModel->getMembresResumes($p['id'], 3) ?? [];
            $p['nb_membres'] = $this->projetModel->countMembres($p['id']) ?? 0;

            if (empty($p['responsable_nom'])) {
                $p['responsable_nom'] = "N/A";
                $p['responsable_prenom'] = "";
            }

            $p['date_debut_formatee'] = !empty($p['date_debut']) ? date('d/m/Y', strtotime($p['date_debut'])) : null;
            $p['date_fin_formatee'] = !empty($p['date_fin']) ? date('d/m/Y', strtotime($p['date_fin'])) : "En cours";
        }
        return $projets;
    }
}
