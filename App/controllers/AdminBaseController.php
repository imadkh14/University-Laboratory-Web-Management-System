<?php

/**
 * AdminBaseController - Contrôleur de base pour tous les contrôleurs Admin
 * Hérite de BaseController et ajoute la vérification admin automatique
 */

require_once __DIR__ . '/BaseController.php';

abstract class AdminBaseController extends BaseController
{
    public function __construct()
    {
        parent::__construct();

        // Vérifier automatiquement l'accès admin
        $this->verifierAccesAdmin();
    }

    /**
     * Vérifie que l'utilisateur est connecté et est admin
     */
    protected function verifierAccesAdmin(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }

        if (!$this->isAdmin()) {
            $this->redirect('/dashboard');
        }
    }

    /**
     * Prépare les données communes pour toutes les vues admin
     */
    protected function getAdminData(): array
    {
        return [
            'user' => $this->getUser(),
            'parametres' => $this->getParametres(),
            'flash' => $this->getAllFlash(),
        ];
    }

    /**
     * Définit un message de succès et redirige
     */
    protected function successRedirect(string $path, string $message): void
    {
        $this->setFlash('success', $message);
        $this->redirect($path);
    }

    /**
     * Définit un message d'erreur et redirige
     */
    protected function errorRedirect(string $path, string $message): void
    {
        $this->setFlash('error', $message);
        $this->redirect($path);
    }

    /**
     * Vérifie une action POST avec CSRF optionnel
     */
    protected function validatePostRequest(): bool
    {
        if (!$this->isPost()) {
            return false;
        }

        // Plus tard on peut activer : return $this->verifyCsrf();
        return true;
    }
}
