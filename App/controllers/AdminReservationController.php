<?php

/**
 * AdminReservationController - Gestion des réservations (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../services/NotificationService.php';
require_once __DIR__ . '/../views/admin/reservations/VueReservations.php';

class AdminReservationController extends AdminBaseController
{
    private $resModel;
    private NotificationService $notifService;

    public function __construct()
    {
        parent::__construct();
        $this->resModel     = new ReservationModel();
        $this->notifService = new NotificationService();
    }

    public function reservations()
    {
        $reservations = $this->resModel->getAll(['statut' => 'en_attente']);

        // Détecter les conflits pour chaque réservation
        foreach ($reservations as &$res) {
            $res['conflits'] = $this->resModel->detecterConflits(
                $res['equipement_id'],
                $res['debut'],
                $res['fin'],
                $res['id']
            );
        }

        $vue = new VueReservations([
            'titre'        => 'Gestion des Réservations',
            'reservations' => $reservations,
            'parametres'   => $this->getParametres()
        ]);
        $vue->afficher();
    }

    public function reservationConfirmer($id)
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/equipements?tab=conflits');
        }

        $res = $this->resModel->getById($id);
        if ($res) {
            $this->resModel->confirmer($id);

            // Notifier l'utilisateur de la confirmation
            $this->notifService->notifierReservationConfirmee($id, $res);

            // Annuler les réservations en conflit
            $conflits = $this->resModel->detecterConflits(
                $res['equipement_id'],
                $res['debut'],
                $res['fin'],
                $id
            );

            foreach ($conflits as $conflit) {
                $this->resModel->annuler($conflit['id']);
                // Notifier chaque utilisateur dont la réservation est annulée
                $resConflit = $this->resModel->getById($conflit['id']);
                if ($resConflit) {
                    $this->notifService->notifierReservationAnnulee(
                        $conflit['id'],
                        $resConflit,
                        'Conflit avec une autre réservation prioritaire.'
                    );
                }
            }

            $this->successRedirect('/admin/equipements?tab=conflits', 'Réservation confirmée. Les utilisateurs concernés ont été notifiés.');
        }

        $this->redirect('/admin/equipements?tab=conflits');
    }

    public function reservationAnnuler($id)
    {
        if ($this->isPost()) {
            // Récupérer la réservation AVANT l'annulation
            $res = $this->resModel->getById($id);

            $this->resModel->annuler($id);

            // Notifier l'utilisateur
            if ($res) {
                $motif = $this->post('motif'); // Si un champ motif est fourni
                $this->notifService->notifierReservationAnnulee($id, $res, $motif);
            }

            $this->successRedirect('/admin/equipements?tab=conflits', 'Réservation annulée. L\'utilisateur a été notifié.');
        }
        $this->redirect('/admin/equipements?tab=conflits');
    }
}
