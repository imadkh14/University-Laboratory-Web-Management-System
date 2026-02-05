<?php

/**
 * AdminEquipementController - Gestion des équipements et maintenance (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/EquipementModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../models/MaintenanceModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../views/admin/equipements/VueGestionEquipements.php';
require_once __DIR__ . '/../views/admin/equipements/VueEquipementCreate.php';
require_once __DIR__ . '/../views/admin/equipements/VueEquipementEdit.php';
require_once __DIR__ . '/../views/admin/equipements/VueMaintenanceCreate.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class AdminEquipementController extends AdminBaseController
{
    private $equipModel;
    private $resModel;
    private $maintModel;
    private $userModel;

    private const CATEGORIES = ['PC', 'Serveur', 'Robot', 'Imprimante', 'Salle', 'Capteur'];

    public function __construct()
    {
        parent::__construct();
        $this->equipModel = new EquipementModel();
        $this->resModel   = new ReservationModel();
        $this->maintModel = new MaintenanceModel();
        $this->userModel  = new UserModel();

        $this->equipModel->updateEtatsAutomatique();
    }

    public function equipements()
    {
        $filters = [
            'search'    => $this->get('q'),
            'categorie' => $this->get('categorie'),
            'etat'      => $this->get('etat')
        ];

        $equipements = $this->equipModel->getAll($filters);

        // Statistiques globales
        $stats = $this->equipModel->getStatsRapides();

        // Réservations en attente avec détection des conflits
        $reservationsEnAttente = $this->resModel->getAll(['statut' => 'en_attente']);
        foreach ($reservationsEnAttente as &$res) {
            $res['conflits'] = $this->resModel->detecterConflits(
                $res['equipement_id'],
                $res['date_debut'],
                $res['date_fin'],
                $res['id']
            );
        }

        // Historique
        $histFilters = [
            'search'    => $this->get('hist_search'),
            'categorie' => $this->get('hist_cat'),
            'statut'    => $this->get('hist_statut')
        ];

        $vue = new VueGestionEquipements([
            'titre'                => 'Gestion des Équipements',
            'equipements'          => $equipements,
            'filters'              => $filters,
            'histFilters'          => $histFilters,
            'categories'           => self::CATEGORIES,
            'parametres'           => $this->getParametres(),
            'reservations_attente' => $reservationsEnAttente,
            'historique'           => $this->resModel->getAll($histFilters, 20),
            'stats'                => $stats
        ]);
        $vue->afficher();
    }

    public function equipementDelete($id)
    {
        $this->equipModel->delete($id);
        $this->successRedirect('/admin/equipements', 'Équipement supprimé avec succès.');
    }

    public function equipementMaintenance($id)
    {
        $eq = $this->equipModel->getById($id);
        if (!$eq) {
            $this->redirect('/admin/equipements');
        }

        if ($eq['etat'] === 'maintenance') {
            // Sortir de maintenance
            $this->maintModel->endMaintenance($id);
            $this->equipModel->changeEtat($id, 'libre');
            $this->equipModel->updateEtatsAutomatique();
            $this->successRedirect('/admin/equipements', 'Équipement sorti de maintenance.');
        }

        // Formulaire planification maintenance
        $this->redirect("/admin/equipements/$id/maintenance/create");
    }

    public function maintenanceCreate($id)
    {
        $eq = $this->equipModel->getById($id);
        if (!$eq) {
            $this->redirect('/admin/equipements');
        }

        $vue = new VueMaintenanceCreate(['equipement' => $eq]);
        $vue->afficher();
    }

    public function maintenanceStore($id)
    {
        if (!$this->isPost()) {
            $this->redirect("/admin/equipements/$id/maintenance/create");
        }

        $debut       = $this->post('debut', '');
        $fin         = $this->post('fin', '');
        $description = $this->post('description', '');

        if (empty($debut) || empty($fin)) {
            $this->errorRedirect("/admin/equipements/$id/maintenance/create", 'Les dates sont obligatoires.');
        }

        if (strtotime($debut) >= strtotime($fin)) {
            $this->errorRedirect("/admin/equipements/$id/maintenance/create", 'La date de fin doit être après la date de début.');
        }

        $data = [
            'equipement_id' => $id,
            'date_debut'    => $debut,
            'date_fin'      => $fin,
            'description'   => $description
        ];

        if ($this->maintModel->create($data)) {
            $this->equipModel->updateEtatsAutomatique();
            $this->successRedirect('/admin/equipements', 'Maintenance planifiée.');
        }

        $this->errorRedirect("/admin/equipements/$id/maintenance/create", 'Erreur lors de la planification.');
    }

    public function equipementCreate()
    {
        $vue = new VueEquipementCreate([]);
        $vue->afficher();
    }

    public function equipementStore()
    {
        if (!$this->isPost()) return;

        $data = [
            'nom'         => $this->post('nom'),
            'categorie'   => $this->post('categorie'),
            'etat'        => $this->post('etat'),
            'description' => $this->post('description', ''),
            'date_achat'  => $this->post('date_achat') ?: null
        ];

        if ($this->equipModel->create($data)) {
            $this->successRedirect('/admin/equipements', 'Équipement ajouté avec succès.');
        }

        $this->errorRedirect('/admin/equipements', 'Erreur lors de l\'ajout.');
    }

    public function equipementEdit($id)
    {
        $equipement = $this->equipModel->getById($id);
        if (!$equipement) {
            $this->errorRedirect('/admin/equipements', 'Équipement introuvable.');
        }

        $vue = new VueEquipementEdit(['equipement' => $equipement]);
        $vue->afficher();
    }

    public function equipementUpdate($id)
    {
        if (!$this->isPost()) return;

        $data = [
            'nom'         => $this->post('nom'),
            'categorie'   => $this->post('categorie'),
            'etat'        => $this->post('etat'),
            'description' => $this->post('description', ''),
            'date_achat'  => $this->post('date_achat') ?: null
        ];

        if ($this->equipModel->update($id, $data)) {
            $this->successRedirect('/admin/equipements', 'Équipement mis à jour.');
        }

        $this->errorRedirect('/admin/equipements', 'Erreur lors de la mise à jour.');
    }

    /**
     * Génération du rapport d'utilisation des équipements (PDF)
     */
    public function rapportUtilisation()
    {
        $filters = [
            'categorie'      => $this->get('categorie'),
            'utilisateur_id' => $this->get('utilisateur_id')
        ];

        $statsEquipements = $this->equipModel->getStatistiquesGlobales($filters);

        $statsReservations = $this->resModel->getStatistiquesGlobales();

        $tauxOccupation = $this->equipModel->getTauxOccupation();

        $statsParUtilisateur = $this->resModel->getStatistiquesParUtilisateur(null, null, 15);

        $statsParCategorie = $this->resModel->getStatistiquesParCategorie();

        $equipementsPlusUtilises = $this->equipModel->getEquipementsPlusUtilises(10);

        $utilisateurNom = null;
        if (!empty($filters['utilisateur_id'])) {
            $user = $this->userModel->getById($filters['utilisateur_id']);
            $utilisateurNom = ($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '');
        }

        if (!empty($filters['categorie'])) {
            $titreRapport = "Rapport d'utilisation – Catégorie : " . $filters['categorie'];
        } elseif (!empty($filters['utilisateur_id']) && $utilisateurNom) {
            $titreRapport = "Rapport d'utilisation – Utilisateur : " . trim($utilisateurNom);
        } else {
            $titreRapport = "Rapport global d'utilisation des équipements";
        }

        ob_start();
        include __DIR__ . '/../views/admin/equipements/template_rapport_equipements_pdf.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $fileName = "Rapport_Equipements_" . date('Ymd_His') . ".pdf";
        $dompdf->stream($fileName, ["Attachment" => false]);
        exit();
    }
}
