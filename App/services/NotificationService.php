<?php

require_once __DIR__ . '/../models/NotificationModel.php';

/**
 * NotificationService - Service centralisé pour la création automatique des notifications
 * 
 * Ce service est le point d'entrée unique pour créer des notifications.
 * Il garantit la cohérence des messages et évite les doublons.
 * 
 * Usage:
 *   $notifService = new NotificationService();
 *   $notifService->notifierPublicationValidee($publicationId);
 */
class NotificationService
{
    private NotificationModel $notifModel;

    public function __construct()
    {
        $this->notifModel = new NotificationModel();
    }

    // =========================================================================
    // NOTIFICATIONS PUBLICATIONS
    // =========================================================================

    /**
     * Notifier les auteurs qu'une publication a été validée
     */
    public function notifierPublicationValidee(int $publicationId, array $publication): void
    {
        $auteurs = $this->getAuteursPublication($publicationId);

        foreach ($auteurs as $auteur) {
            $auteurId = $auteur['id'] ?? $auteur['utilisateur_id'] ?? null;

            if (!$auteurId) {
                continue;
            }

            // Éviter les doublons
            if ($this->notifModel->existePour('publication_validee', 'publication', $publicationId, (int)$auteurId)) {
                continue;
            }

            $this->notifModel->creer([
                'utilisateur_id' => (int)$auteurId,
                'type'           => 'publication_validee',
                'titre'          => 'Publication validée',
                'message'        => "Votre publication \"{$publication['titre']}\" a été validée et est maintenant visible publiquement.",
                'lien'           => "/LabApp/publications/{$publicationId}",
                'entite_type'    => 'publication',
                'entite_id'      => $publicationId
            ]);
        }
    }

    /**
     * Notifier les auteurs qu'une publication a été refusée
     */
    public function notifierPublicationRejetee(int $publicationId, array $publication, ?string $motif = null): void
    {
        $auteurs = $this->getAuteursPublication($publicationId);

        $message = "Votre publication \"{$publication['titre']}\" a été refusée.";
        if ($motif) {
            $message .= " Motif : {$motif}";
        }

        foreach ($auteurs as $auteur) {
            $auteurId = $auteur['id'] ?? $auteur['utilisateur_id'] ?? null;

            if (!$auteurId) {
                continue;
            }

            // Éviter les doublons
            if ($this->notifModel->existePour('publication_rejetee', 'publication', $publicationId, (int)$auteurId)) {
                continue;
            }

            $this->notifModel->creer([
                'utilisateur_id' => (int)$auteurId,
                'type'           => 'publication_rejetee',
                'titre'          => 'Publication refusée',
                'message'        => $message,
                'lien'           => "/LabApp/publications/{$publicationId}/edit",
                'entite_type'    => 'publication',
                'entite_id'      => $publicationId
            ]);
        }
    }

    // =========================================================================
    // NOTIFICATIONS RÉSERVATIONS
    // =========================================================================

    /**
     * Notifier l'utilisateur que sa réservation a été confirmée
     */
    public function notifierReservationConfirmee(int $reservationId, array $reservation): void
    {
        $utilisateurId = $reservation['utilisateur_id'];

        // Éviter les doublons
        if ($this->notifModel->existePour('reservation_confirmee', 'reservation', $reservationId, $utilisateurId)) {
            return;
        }

        $equipementNom = $reservation['equipement_nom'] ?? 'Équipement';
        $dateDebut = $this->formatDate($reservation['debut']);
        $dateFin = $this->formatDate($reservation['fin']);

        $this->notifModel->creer([
            'utilisateur_id' => $utilisateurId,
            'type'           => 'reservation_confirmee',
            'titre'          => 'Réservation confirmée',
            'message'        => "Votre réservation de \"{$equipementNom}\" du {$dateDebut} au {$dateFin} a été confirmée.",
            'lien'           => "/LabApp/equipements/{$reservation['equipement_id']}",
            'entite_type'    => 'reservation',
            'entite_id'      => $reservationId
        ]);
    }

    /**
     * Notifier l'utilisateur que sa réservation a été annulée
     */
    public function notifierReservationAnnulee(int $reservationId, array $reservation, ?string $motif = null): void
    {
        $utilisateurId = $reservation['utilisateur_id'];

        // Éviter les doublons
        if ($this->notifModel->existePour('reservation_annulee', 'reservation', $reservationId, $utilisateurId)) {
            return;
        }

        $equipementNom = $reservation['equipement_nom'] ?? 'Équipement';
        $dateDebut = $this->formatDate($reservation['debut']);
        $dateFin = $this->formatDate($reservation['fin']);

        $message = "Votre réservation de \"{$equipementNom}\" du {$dateDebut} au {$dateFin} a été annulée.";
        if ($motif) {
            $message .= " Motif : {$motif}";
        }

        $this->notifModel->creer([
            'utilisateur_id' => $utilisateurId,
            'type'           => 'reservation_annulee',
            'titre'          => 'Réservation annulée',
            'message'        => $message,
            'lien'           => "/LabApp/equipements",
            'entite_type'    => 'reservation',
            'entite_id'      => $reservationId
        ]);
    }

    // =========================================================================
    // MÉTHODES UTILITAIRES
    // =========================================================================

    /**
     * Récupérer les auteurs d'une publication
     */
    private function getAuteursPublication(int $publicationId): array
    {
        require_once __DIR__ . '/../models/PublicationModel.php';
        $pubModel = new PublicationModel();
        return $pubModel->getAuteurs($publicationId);
    }

    /**
     * Formater une date pour l'affichage
     */
    private function formatDate(?string $date): string
    {
        if (!$date) {
            return 'N/A';
        }
        $timestamp = strtotime($date);
        return date('d/m/Y à H:i', $timestamp);
    }

    // =========================================================================
    // MÉTHODES POUR LE CONTROLLER
    // =========================================================================

    /**
     * Récupérer les notifications d'un utilisateur
     */
    public function getNotifications(int $utilisateurId, array $options = []): array
    {
        return $this->notifModel->getByUtilisateur($utilisateurId, $options);
    }

    /**
     * Compter les notifications non lues
     */
    public function countNonLues(int $utilisateurId): int
    {
        return $this->notifModel->countNonLues($utilisateurId);
    }

    /**
     * Marquer une notification comme lue
     */
    public function marquerLue(int $notificationId, int $utilisateurId): bool
    {
        // Vérifier que la notification appartient à l'utilisateur
        if (!$this->notifModel->appartientA($notificationId, $utilisateurId)) {
            return false;
        }
        return $this->notifModel->marquerLue($notificationId);
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function marquerToutesLues(int $utilisateurId): bool
    {
        return $this->notifModel->marquerToutesLues($utilisateurId);
    }

    /**
     * Supprimer une notification
     */
    public function supprimer(int $notificationId, int $utilisateurId): bool
    {
        if (!$this->notifModel->appartientA($notificationId, $utilisateurId)) {
            return false;
        }
        return $this->notifModel->supprimer($notificationId);
    }

    /**
     * Récupérer la configuration d'un type
     */
    public function getTypeConfig(string $type): array
    {
        $types = NotificationModel::getTypesConfig();
        return $types[$type] ?? [
            'icon'  => 'fa-bell',
            'color' => 'gray',
            'label' => 'Notification'
        ];
    }
}
