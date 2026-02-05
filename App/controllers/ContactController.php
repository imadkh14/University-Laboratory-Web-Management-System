<?php

/**
 * ContactController - Contrôleur du formulaire de contact
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ContactMessageModel.php';
require_once __DIR__ . '/../views/contact/VueContact.php';

class ContactController extends BaseController
{
    private $contactModel;

    public function __construct()
    {
        parent::__construct();
        $this->contactModel = new ContactMessageModel();
    }

    // =========================================================================
    // ACTIONS PUBLIQUES
    // =========================================================================

    /**
     * Affiche le formulaire vide (GET)
     */
    public function formulaire()
    {
        $this->render();
    }

    /**
     * Traite la soumission du formulaire (POST)
     */
    public function envoyer()
    {
        $message = null;
        $messageType = null;

        if ($this->isPost()) {
            // 1. Récupération et nettoyage
            $data = $this->getCleanPostData();

            // 2. Validation
            $error = $this->validateData($data);

            if ($error) {
                $message = $error;
                $messageType = "error";
            } else {
                // 3. Tentative d'enregistrement
                if ($this->contactModel->create($data)) {
                    $message = "Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.";
                    $messageType = "success";
                    $_POST = []; // Vider le formulaire en cas de succès
                } else {
                    $message = "Une erreur technique est survenue. Veuillez réessayer plus tard.";
                    $messageType = "error";
                }
            }
        }

        $this->render($message, $messageType);
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Récupère et nettoie les données du formulaire
     */
    private function getCleanPostData(): array
    {
        return [
            'sender_name'  => $this->post('nom', ''),
            'sender_email' => $this->post('email', ''),
            'subject'      => $this->post('sujet', ''),
            'message'      => $this->post('message', '')
        ];
    }

    /**
     * Valide les données. Retourne un message d'erreur ou null si tout est OK.
     */
    private function validateData(array $data): ?string
    {
        if (empty($data['sender_name']) || empty($data['sender_email']) || empty($data['message'])) {
            return "Veuillez remplir tous les champs obligatoires (*).";
        }

        if (!filter_var($data['sender_email'], FILTER_VALIDATE_EMAIL)) {
            return "L'adresse email n'est pas valide.";
        }

        return null;
    }

    /**
     * Prépare les données et instancie la vue
     */
    private function render($msg = null, $type = null)
    {
        $data = [
            'titre'       => 'Contact & Collaboration',
            'parametres'  => $this->getParametres(),
            'message'     => $msg,
            'messageType' => $type,
            'old'         => $_POST
        ];

        $vue = new VueContact($data);
        $vue->afficher();
    }
}
