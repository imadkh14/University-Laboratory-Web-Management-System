<?php

/**
 * AdminProjetController - Gestion des projets (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/ProjetModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../views/admin/projets/VueGestionProjets.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class AdminProjetController extends AdminBaseController
{
    private $projetModel;
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->projetModel = new ProjetModel();
        $this->userModel   = new UserModel();
    }

    public function projets()
    {
        // Traitement des actions POST
        if ($this->isPost()) {
            $action = $this->post('action');
            $id     = $this->post('id');

            if ($action === 'valider' && $id) {
                $this->projetModel->validerProjet($id);
            } elseif ($action === 'supprimer' && $id) {
                $this->projetModel->delete($id);
            }

            $this->redirect('/admin/projets');
        }

        $filters = [
            'search'         => $this->get('q'),
            'theme'          => $this->get('theme'),
            'responsable_id' => $this->get('responsable_id'),
            'statut'         => $this->get('statut'),
            'annee'          => $this->get('annee'),
        ];

        $projets = $this->projetModel->getAll($filters);

        // Enrichissement avec le nom du responsable
        foreach ($projets as &$p) {
            $resp = $this->userModel->getById($p['responsable_id']);
            $p['responsable_nom']    = $resp['nom'] ?? 'Inconnu';
            $p['responsable_prenom'] = $resp['prenom'] ?? '';
        }

        $stats = [
            'par_theme'       => $this->projetModel->getStatistiquesParTheme(),
            'par_responsable' => $this->projetModel->getStatistiquesParResponsable(),
            'par_annee'       => $this->projetModel->getStatistiquesParAnnee()
        ];

        $vue = new VueGestionProjets([
            'titre'        => 'Gestion des Projets',
            'parametres'   => $this->getParametres(),
            'projets'      => $projets,
            'filters'      => $filters,
            'stats'        => $stats,
            'themes'       => $this->projetModel->getThemes(),
            'responsables' => $this->projetModel->getResponsables(),
            'user'         => $this->getAdminData()
        ]);
        $vue->afficher();
    }

    public function rapport()
    {
        $filters = [
            'theme'          => $this->get('theme'),
            'responsable_id' => $this->get('responsable_id'),
            'statut'         => $this->get('statut'),
            'annee'          => $this->get('annee'),
            'search'         => $this->get('q')
        ];

        $projets = $this->projetModel->getAll($filters);

        // Enrichir les projets avec les noms des responsables
        foreach ($projets as &$p) {
            if (empty($p['responsable_nom'])) {
                $resp = $this->userModel->getById($p['responsable_id']);
                $p['responsable_nom'] = $resp['nom'] ?? 'Inconnu';
                $p['responsable_prenom'] = $resp['prenom'] ?? '';
            }
        }

        // Récupérer le nom du responsable si filtré
        $responsableNom = null;
        if (!empty($filters['responsable_id'])) {
            $resp = $this->userModel->getById($filters['responsable_id']);
            $responsableNom = ($resp['prenom'] ?? '') . ' ' . ($resp['nom'] ?? '');
        }

        // Calculer les statistiques pour le PDF
        $stats = [
            'total'      => count($projets),
            'en_cours'   => count(array_filter($projets, fn($p) => ($p['statut'] ?? '') === 'en_cours')),
            'termine'    => count(array_filter($projets, fn($p) => ($p['statut'] ?? '') === 'termine')),
            'en_attente' => count(array_filter($projets, fn($p) => ($p['statut'] ?? '') === 'en_attente')),
            'avancement_moyen' => count($projets) > 0
                ? round(array_sum(array_column($projets, 'avancement')) / count($projets), 1)
                : 0
        ];

        // Statistiques par thème pour le PDF
        $themesStats = [];
        foreach ($projets as $p) {
            $theme = $p['theme'] ?? 'Non défini';
            $themesStats[$theme] = ($themesStats[$theme] ?? 0) + 1;
        }
        arsort($themesStats);

        // Déterminer le titre du rapport selon les filtres
        if (!empty($filters['annee'])) {
            $titreRapport = "Rapport des projets – Année " . $filters['annee'];
        } elseif (!empty($filters['theme'])) {
            $titreRapport = "Rapport des projets – Thématique : " . $filters['theme'];
        } elseif (!empty($filters['responsable_id']) && $responsableNom) {
            $titreRapport = "Rapport des projets – Responsable : " . trim($responsableNom);
        } else {
            $titreRapport = "Rapport global des projets de recherche";
        }

        ob_start();
        include __DIR__ . '/../views/admin/projets/template_rapport_pdf.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $fileName = "Rapport_Projets_" . date('Ymd_His') . ".pdf";
        $dompdf->stream($fileName, ["Attachment" => false]);
        exit();
    }
}
