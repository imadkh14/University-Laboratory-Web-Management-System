<?php

/**
 * AdminPublicationController - Gestion des publications (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/PublicationModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../services/NotificationService.php';
require_once __DIR__ . '/../views/admin/publications/VueGestionPublications.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class AdminPublicationController extends AdminBaseController
{
    private $pubModel;
    private $userModel;
    private NotificationService $notifService;

    public function __construct()
    {
        parent::__construct();
        $this->pubModel     = new PublicationModel();
        $this->userModel    = new UserModel();
        $this->notifService = new NotificationService();
    }

    public function publications()
    {
        $filters = [
            'search'    => $this->get('search'),
            'type'      => $this->get('type'),
            'auteur_id' => $this->get('auteur_id'),
            'annee'     => $this->get('annee'),
            'statut'    => $this->get('statut'),
        ];

        $publications = $this->pubModel->getAllAdmin($filters);

        // Enrichissement avec auteurs et projet
        foreach ($publications as &$pub) {
            $pub['auteurs']      = $this->pubModel->getAuteurs($pub['id']);
            $pub['projet_titre'] = $this->pubModel->getProjetTitre($pub['id']);
        }

        $stats = [
            'total'      => $this->pubModel->countAll(),
            'valide'     => $this->pubModel->countByStatut('valide'),
            'soumis'     => $this->pubModel->countByStatut('soumis'),
            'rejete'     => $this->pubModel->countByStatut('rejete'),
            'par_type'   => $this->pubModel->getStatistiquesParType(),
            'par_annee'  => $this->pubModel->getStatistiquesParAnnee(),
            'par_auteur' => $this->pubModel->getStatistiquesParAuteur()
        ];

        $vue = new VueGestionPublications([
            'titre'          => 'Gestion des Publications',
            'parametres'     => $this->getParametres(),
            'publications'   => $publications,
            'filters'        => $filters,
            'stats'          => $stats,
            'auteurs'        => $this->userModel->getAll(),
            'user'           => $this->getAdminData(),
            'anneesRapport'  => $this->pubModel->getAnneesAvecPublications(),
            'auteursRapport' => $this->pubModel->getAuteursAvecPublications()
        ]);
        $vue->afficher();
    }

    public function publicationValider($id)
    {
        // Récupérer la publication AVANT la mise à jour pour avoir les infos
        $publication = $this->pubModel->find($id);

        $this->pubModel->valider($id);

        // Notifier les auteurs
        if ($publication) {
            $this->notifService->notifierPublicationValidee($id, $publication);
        }

        $this->successRedirect('/admin/publications', 'Publication validée. Les auteurs ont été notifiés.');
    }

    public function publicationRejeter($id)
    {
        // Récupérer la publication AVANT la mise à jour pour avoir les infos
        $publication = $this->pubModel->find($id);

        $this->pubModel->rejeter($id);

        // Notifier les auteurs avec le motif optionnel
        if ($publication) {
            $motif = $this->post('motif'); // Si un champ motif est fourni
            $this->notifService->notifierPublicationRejetee($id, $publication, $motif);
        }

        $this->successRedirect('/admin/publications', 'Publication refusée. Les auteurs ont été notifiés.');
    }

    // =========================================================================
    // RAPPORTS BIBLIOGRAPHIQUES PDF
    // =========================================================================

    /**
     * Génération du rapport bibliographique par année (PDF)
     */
    public function rapportAnnee($annee)
    {
        $publications = $this->pubModel->getRapportParAnnee($annee);
        $stats        = $this->pubModel->getStatistiquesAnnee($annee);
        $parametres   = $this->getParametres();

        $typesLabels = [
            'article'       => 'Article',
            'these'         => 'These',
            'rapport'       => 'Rapport',
            'communication' => 'Communication',
            'poster'        => 'Poster'
        ];

        // Grouper par type
        $publicationsParType = [];
        foreach ($publications as $pub) {
            $type = $pub['type'] ?? 'autre';
            if (!isset($publicationsParType[$type])) {
                $publicationsParType[$type] = [];
            }
            $publicationsParType[$type][] = $pub;
        }

        ob_start();
        include __DIR__ . '/../views/rapports/template_rapport_publications_annee_pdf.php';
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
        $fileName = "Rapport_Publications_Annee_{$annee}_" . date('Ymd_His') . ".pdf";
        $dompdf->stream($fileName, ["Attachment" => false]);
        exit();
    }

    /**
     * Génération du rapport bibliographique par auteur (PDF)
     */
    public function rapportAuteur($id)
    {
        $publications = $this->pubModel->getRapportParAuteur($id);
        $stats        = $this->pubModel->getStatistiquesAuteur($id);
        $auteur       = $this->userModel->getById($id);
        $parametres   = $this->getParametres();

        if (!$auteur) {
            $this->back('/admin/publications');
            return;
        }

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
        $fileName  = "Rapport_Publications_Auteur_{$nomAuteur}_" . date('Ymd_His') . ".pdf";
        $dompdf->stream($fileName, ["Attachment" => false]);
        exit();
    }
}
