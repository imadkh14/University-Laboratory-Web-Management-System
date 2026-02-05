<?php

require_once __DIR__ . '/components/Component.php';
require_once __DIR__ . '/components/PageHead.php';
require_once __DIR__ . '/components/Header.php';
require_once __DIR__ . '/components/Footer.php';
require_once __DIR__ . '/../services/NotificationService.php';

abstract class VueGenerale
{
    protected $data;
    protected ?NotificationService $notificationService = null;

    public function __construct($data = [])
    {
        $this->data = $data;

        // Initialiser le service de notifications pour les utilisateurs connectés
        if ($this->isUserLoggedIn() && !isset($this->data['notifications'])) {
            $this->loadNotifications();
        }
    }

    /**
     * Vérifie si un utilisateur est connecté
     */
    private function isUserLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Charge les notifications pour l'utilisateur connecté
     */
    private function loadNotifications(): void
    {
        try {
            $this->notificationService = new NotificationService();
            $userId = (int)$_SESSION['user_id'];

            // Debug: stocker l'ID utilisateur
            $this->data['debug_user_id'] = $userId;

            $notifications = $this->notificationService->getNotifications($userId, ['limit' => 5]);

            // Debug: stocker le nombre brut
            $this->data['debug_notif_count_raw'] = count($notifications);

            // Enrichir les notifications
            $enrichedNotifications = [];
            foreach ($notifications as $notif) {
                $config = $this->notificationService->getTypeConfig($notif['type'] ?? 'gray');
                $notif['icon'] = $config['icon'];
                $notif['color'] = $config['color'];
                $notif['label'] = $config['label'];
                $notif['temps_relatif'] = $this->getTempsRelatif($notif['cree_le'] ?? date('Y-m-d H:i:s'));
                $enrichedNotifications[] = $notif;
            }

            $this->data['notifications'] = $enrichedNotifications;
            $this->data['notifications_count'] = $this->notificationService->countNonLues($userId);
        } catch (\Exception $e) {
            // En cas d'erreur, initialiser à vide
            $this->data['notifications'] = [];
            $this->data['notifications_count'] = 0;
            $this->data['debug_error'] = $e->getMessage();
        }
    }

    /**
     * Calcule le temps relatif
     */
    private function getTempsRelatif(string $datetime): string
    {
        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return "À l'instant";
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return "Il y a {$minutes} min";
        } elseif ($diff < 86400) {
            $heures = floor($diff / 3600);
            return "Il y a {$heures}h";
        } elseif ($diff < 604800) {
            $jours = floor($diff / 86400);
            return "Il y a {$jours}j";
        } else {
            return date('d/m/Y', $timestamp);
        }
    }

    public function afficher()
    {

        (new PageHead($this->data))->render();

        (new Header($this->data, [$this, 'asset']))->render();

        $this->afficher_corps();

        (new Footer($this->data, [$this, 'asset']))->render();
    }

    abstract protected function afficher_corps();

    public function asset($path)
    {
        $basePath = '/LabApp/public/';
        if (strpos($path, 'assets/') === 0) {
            return $basePath . ltrim($path, '/');
        }
        return $basePath . 'assets/' . ltrim($path, '/');
    }

    protected function e($text)
    {
        return htmlspecialchars($text ?? '');
    }
}
