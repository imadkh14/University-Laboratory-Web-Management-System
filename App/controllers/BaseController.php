<?php

/**
 * BaseController - Contrôleur de base pour tous les contrôleurs
 * Fournit les outils communs : session, redirect, render, sécurité, paramètres
 */

require_once __DIR__ . '/../models/ParametreModel.php';
require_once __DIR__ . '/../services/NotificationService.php';

abstract class BaseController
{
    protected $paramModel;
    protected $parametres = null;
    protected $viewPath;
    protected ?NotificationService $notificationService = null;

    public function __construct()
    {
        // Démarrer la session si nécessaire
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->paramModel = new ParametreModel();
        $this->notificationService = new NotificationService();

        $this->viewPath = __DIR__ . '/../views/';
    }

    // ========================
    // GESTION DE SESSION
    // ========================

    /**
     * Vérifie si un utilisateur est connecté
     */
    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Récupère l'ID de l'utilisateur connecté
     */
    protected function getUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Récupère le rôle de l'utilisateur connecté
     */
    protected function getUserRole(): ?string
    {
        return $_SESSION['user_role'] ?? $_SESSION['role'] ?? null;
    }

    /**
     * Vérifie si l'utilisateur est admin
     */
    protected function isAdmin(): bool
    {
        return $this->getUserRole() === 'admin';
    }

    /**
     * Récupère les données utilisateur en session
     */
    protected function getUser(): ?array
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'nom' => $_SESSION['user_nom'] ?? '',
            'prenom' => $_SESSION['user_prenom'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $this->getUserRole(),
            'photo' => $_SESSION['user_photo'] ?? null,
        ];
    }

    /**
     * Crée une session utilisateur
     */
    protected function createSession(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_photo'] = $user['photo'] ?? null;
        $_SESSION['role'] = $user['role']; // Compatibilité
    }

    /**
     * Détruit la session
     */
    protected function destroySession(): void
    {
        session_destroy();
    }

    // ========================
    // AUTHENTIFICATION & SÉCURITÉ
    // ========================

    /**
     * Exige une authentification, redirige sinon
     */
    protected function requireAuth(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    /**
     * Exige un rôle admin, redirige sinon
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();

        if (!$this->isAdmin()) {
            $this->redirect('/dashboard');
        }
    }

    /**
     * Vérifie le token CSRF
     */
    protected function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Génère un token CSRF
     */
    protected function generateCsrf(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // ========================
    // REDIRECTION & NAVIGATION
    // ========================

    /**
     * Redirige vers une URL (relative au basePath)
     */
    protected function redirect(string $path): void
    {
        $basePath = '/LabApp';

        // Si le path commence déjà par le basePath, ne pas le doubler
        if (strpos($path, $basePath) === 0) {
            header('Location: ' . $path);
        } else {
            header('Location: ' . $basePath . $path);
        }
        exit;
    }

    /**
     * Redirige vers la page précédente
     */
    protected function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/LabApp/';
        header('Location: ' . $referer);
        exit;
    }

    // ========================
    // MESSAGES FLASH
    // ========================

    /**
     * Définit un message flash
     */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    /**
     * Récupère et supprime un message flash
     */
    protected function getFlash(string $type): ?string
    {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $message;
    }

    /**
     * Récupère tous les messages flash
     */
    protected function getAllFlash(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }

    // ========================
    // PARAMÈTRES DU SITE
    // ========================

    /**
     * Récupère tous les paramètres du site (avec cache)
     */
    protected function getParametres(): array
    {
        if ($this->parametres === null) {
            $all = $this->paramModel->getAll();
            $this->parametres = [];
            foreach ($all as $p) {
                $this->parametres[$p['cle_parametre']] = $p['valeur'];
            }
        }
        return $this->parametres;
    }

    /**
     * Récupère un paramètre spécifique
     */
    protected function getParametre(string $cle, $default = null)
    {
        $parametres = $this->getParametres();
        return $parametres[$cle] ?? $default;
    }

    // ========================
    // NOTIFICATIONS
    // ========================

    /**
     * Récupère les données de notifications pour l'affichage dans le header
     * À appeler dans les contrôleurs pour passer aux vues
     */
    protected function getNotificationsData(): array
    {
        if (!$this->isLoggedIn()) {
            return [
                'notifications' => [],
                'notifications_count' => 0
            ];
        }

        $userId = $this->getUserId();
        $notifications = $this->notificationService->getNotifications($userId, ['limit' => 5]);

        // Enrichir avec les configs (icônes, couleurs, temps relatif)
        foreach ($notifications as &$notif) {
            $config = $this->notificationService->getTypeConfig($notif['type']);
            $notif['icon'] = $config['icon'];
            $notif['color'] = $config['color'];
            $notif['label'] = $config['label'];
            $notif['temps_relatif'] = $this->getTempsRelatif($notif['created_at']);
        }

        return [
            'notifications' => $notifications,
            'notifications_count' => $this->notificationService->countNonLues($userId)
        ];
    }

    /**
     * Calcule le temps relatif pour une date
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

    // ========================
    // VALIDATION & SANITISATION
    // ========================

    /**
     * Nettoie une chaîne ou un tableau d'entrée
     * @param mixed $value
     * @return string|array
     */
    protected function sanitize($value)
    {
        if (is_array($value)) {
            return array_map([$this, 'sanitize'], $value);
        }
        return htmlspecialchars(trim((string)($value ?? '')), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Récupère une valeur POST nettoyée
     */
    protected function post(string $key, $default = null)
    {
        return isset($_POST[$key]) ? $this->sanitize($_POST[$key]) : $default;
    }

    /**
     * Récupère une valeur GET nettoyée
     */
    protected function get(string $key, $default = null)
    {
        return isset($_GET[$key]) ? $this->sanitize($_GET[$key]) : $default;
    }

    /**
     * Récupère un fichier uploadé
     */
    protected function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    /**
     * Vérifie si la requête est POST
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Vérifie si la requête est AJAX
     */
    protected function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    // ========================
    // RÉPONSES JSON (API)
    // ========================

    /**
     * Envoie une réponse JSON
     */
    protected function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Réponse JSON de succès
     */
    protected function jsonSuccess($data = null, string $message = 'Succès'): void
    {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * Réponse JSON d'erreur
     */
    protected function jsonError(string $message, int $statusCode = 400, $errors = null): void
    {
        $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        $this->json($response, $statusCode);
    }

    // ========================
    // UPLOAD DE FICHIERS
    // ========================

    /**
     * Gère l'upload d'un fichier
     */
    protected function handleUpload(
        array $file,
        string $destination,
        array $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'],
        int $maxSize = 5242880 // 5MB
    ): array {
        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Erreur lors de l\'upload du fichier.'];
        }

        // Vérifier la taille
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => 'Le fichier est trop volumineux (max ' . ($maxSize / 1024 / 1024) . ' MB).'];
        }

        // Vérifier le type MIME
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'error' => 'Type de fichier non autorisé.'];
        }

        // Générer un nom de fichier unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . strtolower($extension);

        // Créer le dossier de destination si nécessaire
        $fullDestination = __DIR__ . '/../../public/assets/uploads/' . $destination;
        if (!is_dir($fullDestination)) {
            mkdir($fullDestination, 0755, true);
        }

        $filepath = $fullDestination . '/' . $filename;

        // Déplacer le fichier
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'path' => 'assets/uploads/' . $destination . '/' . $filename
            ];
        }

        return ['success' => false, 'error' => 'Impossible de déplacer le fichier uploadé.'];
    }

    /**
     * Supprime un fichier uploadé
     */
    protected function deleteUpload(string $path): bool
    {
        $fullPath = __DIR__ . '/../../public/' . $path;
        if (file_exists($fullPath) && is_file($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }

    protected function component(string $component, array $props = [])
    {
        extract($props, EXTR_SKIP);

        $componentFile = $this->viewPath . 'components/' . $component . '.php';

        if (!file_exists($componentFile)) {
            return;
        }

        require $componentFile;
    }
}
