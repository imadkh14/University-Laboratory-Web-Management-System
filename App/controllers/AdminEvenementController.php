<?php

/**
 * AdminEvenementController - Gestion des événements (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/EvenementModel.php';
require_once __DIR__ . '/../views/admin/evenements/VueGestionEvenements.php';
require_once __DIR__ . '/../views/admin/evenements/VueEvenementCreate.php';
require_once __DIR__ . '/../views/admin/evenements/VueEvenementEdit.php';
require_once __DIR__ . '/../views/admin/evenements/VueEvenementInscriptions.php';

class AdminEvenementController extends AdminBaseController
{
    private $evenementModel;

    public function __construct()
    {
        parent::__construct();
        $this->evenementModel = new EvenementModel();
    }

    public function evenements()
    {
        $filters = [
            'search'     => $this->get('q', ''),
            'type'       => $this->get('type', ''),
            'est_public' => $this->get('est_public') !== '' ? $this->get('est_public') : null
        ];

        // Statistiques globales
        $stats = $this->evenementModel->getStatistiquesGlobales();

        $vue = new VueGestionEvenements([
            'titre'      => 'Gestion des Événements',
            'evenements' => $this->evenementModel->getAll($filters),
            'filters'    => $filters,
            'parametres' => $this->getParametres(),
            'stats'      => $stats
        ]);
        $vue->afficher();
    }

    public function evenementCreate()
    {
        $vue = new VueEvenementCreate([
            'titre'      => 'Créer un événement',
            'parametres' => $this->getParametres()
        ]);
        $vue->afficher();
    }

    public function evenementStore()
    {
        if (!$this->isPost()) return;

        $data = $this->getEvenementData();

        if (empty($data['titre']) || empty($data['date_evenement'])) {
            $this->errorRedirect('/admin/evenements/create', 'Veuillez remplir les champs obligatoires.');
        }

        $this->evenementModel->create($data);
        $this->successRedirect('/admin/evenements', 'Événement créé avec succès.');
    }

    public function evenementEdit($id)
    {
        $evenement = $this->evenementModel->getById($id);
        if (!$evenement) {
            $this->errorRedirect('/admin/evenements', 'Événement introuvable.');
        }

        if ($this->isPost()) {
            $data = $this->getEvenementData();

            if (empty($data['titre']) || empty($data['date_evenement'])) {
                $this->errorRedirect("/admin/evenements/$id/edit", 'Veuillez remplir les champs obligatoires.');
            }

            $this->evenementModel->update($id, $data);
            $this->successRedirect('/admin/evenements', 'Événement mis à jour avec succès.');
        }

        $vue = new VueEvenementEdit([
            'titre'      => 'Modifier l\'événement',
            'evenement'  => $evenement,
            'parametres' => $this->getParametres()
        ]);
        $vue->afficher();
    }

    public function evenementDelete($id)
    {
        if ($this->isPost()) {
            $this->evenementModel->delete($id);
            $this->successRedirect('/admin/evenements', 'Événement supprimé avec succès.');
        }
        $this->redirect('/admin/evenements');
    }

    public function evenementToggleOuverture($id)
    {
        $this->verifierAccesAdmin();
        $this->evenementModel->toggleOuverture($id);
        $this->successRedirect('/admin/evenements', 'État de l\'événement modifié.');
    }

    public function evenementInscriptions($id)
    {
        $evenement = $this->evenementModel->getById($id);
        if (!$evenement) {
            $this->errorRedirect('/admin/evenements', 'Événement introuvable.');
        }

        $vue = new VueEvenementInscriptions([
            'titre'      => 'Inscriptions - ' . $evenement['titre'],
            'evenement'  => $evenement,
            'inscrits'   => $this->evenementModel->getInscrits($id),
            'parametres' => $this->getParametres()
        ]);
        $vue->afficher();
    }

    public function evenementInscriptionAnnuler($id, $user_id)
    {
        if ($this->isPost()) {
            $this->evenementModel->desinscrire($id, $user_id);
            $this->successRedirect("/admin/evenements/$id/inscriptions", 'Inscription annulée.');
        }
        $this->redirect("/admin/evenements/$id/inscriptions");
    }

    public function evenementInscriptionAccepter($id, $user_id)
    {
        if ($this->isPost()) {
            $this->evenementModel->accepterInscription($id, $user_id);
            $this->successRedirect("/admin/evenements/$id/inscriptions", 'Inscription acceptée.');
        }
        $this->redirect("/admin/evenements/$id/inscriptions");
    }

    /**
     * Récupère les données d'événement depuis POST
     */
    private function getEvenementData(): array
    {
        return [
            'titre'          => $this->post('titre'),
            'type'           => $this->post('type'),
            'date_evenement' => $this->post('date_evenement'),
            'description'    => $this->post('description', ''),
            'contenu'        => $this->post('contenu', ''),
            'est_public'     => $this->post('est_public') ? 1 : 0,
            'est_ouvert'     => $this->post('est_ouvert') ? 1 : 0
        ];
    }
}
