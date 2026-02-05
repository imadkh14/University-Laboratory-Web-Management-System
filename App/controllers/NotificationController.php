<?php

/**
 * NotificationController - Gestion des notifications utilisateur
 * 
 * Routes:
 *   GET  /notifications           - Liste des notifications (JSON ou page)
 *   POST /notifications/lire/{id} - Marquer une notification comme lue
 *   POST /notifications/lire-tout - Marquer toutes comme lues
 *   POST /notifications/{id}/supprimer - Supprimer une notification
 *   GET  /notifications/count     - Compteur non lues (JSON pour AJAX)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/NotificationService.php';
require_once __DIR__ . '/../views/notifications/VueNotifications.php';

class NotificationController extends BaseController
{
    private NotificationService $notifService;

    public function __construct()
    {
        parent::__construct();
        $this->notifService = new NotificationService();
    }

    /**
     * Liste des notifications de l'utilisateur connecté
     */
    public function index()
    {
        $this->checkAuth();
        $userId = $this->getUserId();

        // Si requête AJAX, retourner JSON
        if ($this->isAjax()) {
            $limit = (int)($this->get('limit') ?? 10);
            $notifications = $this->notifService->getNotifications($userId, ['limit' => $limit]);
            $this->json([
                'success'       => true,
                'notifications' => $this->enrichirNotifications($notifications),
                'count_non_lues' => $this->notifService->countNonLues($userId)
            ]);
            return;
        }

        // Sinon, afficher la page complète
        $filtre = $this->get('filtre'); // 'toutes', 'non_lues', 'lues'
        $options = [];

        if ($filtre === 'non_lues') {
            $options['lu'] = 0;
        } elseif ($filtre === 'lues') {
            $options['lu'] = 1;
        }

        $notifications = $this->notifService->getNotifications($userId, $options);

        $vue = new VueNotifications([
            'titre'         => 'Mes Notifications',
            'parametres'    => $this->getParametres(),
            'notifications' => $this->enrichirNotifications($notifications),
            'count_non_lues' => $this->notifService->countNonLues($userId),
            'filtre'        => $filtre ?? 'toutes',
            'user'          => $this->getUser()
        ]);
        $vue->afficher();
    }

    /**
     * Compteur de notifications non lues (AJAX)
     */
    public function count()
    {
        $this->checkAuth();
        $count = $this->notifService->countNonLues($this->getUserId());
        $this->json(['success' => true, 'count' => $count]);
    }

    /**
     * Marquer une notification comme lue
     */
    public function marquerLue($id)
    {
        $this->checkAuth();
        $success = $this->notifService->marquerLue((int)$id, $this->getUserId());

        if ($this->isAjax()) {
            $this->json([
                'success' => $success,
                'count'   => $this->notifService->countNonLues($this->getUserId())
            ]);
            return;
        }

        // Rediriger vers le lien de la notification si fourni
        $redirect = $this->get('redirect');
        if ($redirect) {
            $this->redirect($redirect);
        } else {
            $this->redirect('/notifications');
        }
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function marquerToutesLues()
    {
        $this->checkAuth();
        $this->notifService->marquerToutesLues($this->getUserId());

        if ($this->isAjax()) {
            $this->json(['success' => true, 'count' => 0]);
            return;
        }

        $this->setFlash('success', 'Toutes les notifications ont été marquées comme lues.');
        $this->redirect('/notifications');
    }

    /**
     * Supprimer une notification
     */
    public function supprimer($id)
    {
        $this->checkAuth();
        $success = $this->notifService->supprimer((int)$id, $this->getUserId());

        if ($this->isAjax()) {
            $this->json([
                'success' => $success,
                'count'   => $this->notifService->countNonLues($this->getUserId())
            ]);
            return;
        }

        if ($success) {
            $this->setFlash('success', 'Notification supprimée.');
        } else {
            $this->setFlash('error', 'Impossible de supprimer cette notification.');
        }
        $this->redirect('/notifications');
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Vérifier si l'utilisateur est connecté, sinon rediriger
     */
    private function checkAuth(): void
    {
        if (!$this->isLoggedIn()) {
            if ($this->isAjax()) {
                http_response_code(401);
                $this->json(['success' => false, 'error' => 'Non authentifié']);
                exit;
            }
            $this->redirect('/login');
        }
    }

    /**
     * Enrichir les notifications avec la configuration des types
     */
    private function enrichirNotifications(array $notifications): array
    {
        foreach ($notifications as &$notif) {
            $config = $this->notifService->getTypeConfig($notif['type']);
            $notif['icon']  = $config['icon'];
            $notif['color'] = $config['color'];
            $notif['label'] = $config['label'];
            $notif['temps_relatif'] = $this->tempsRelatif($notif['cree_le'] ?? date('Y-m-d H:i:s'));
        }
        return $notifications;
    }

    /**
     * Calculer le temps relatif (il y a X minutes/heures/jours)
     */
    private function tempsRelatif(string $datetime): string
    {
        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return "À l'instant";
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return "Il y a {$minutes} minute" . ($minutes > 1 ? 's' : '');
        } elseif ($diff < 86400) {
            $heures = floor($diff / 3600);
            return "Il y a {$heures} heure" . ($heures > 1 ? 's' : '');
        } elseif ($diff < 604800) {
            $jours = floor($diff / 86400);
            return "Il y a {$jours} jour" . ($jours > 1 ? 's' : '');
        } else {
            return date('d/m/Y', $timestamp);
        }
    }
}
