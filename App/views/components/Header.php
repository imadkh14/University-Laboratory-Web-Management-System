<?php

require_once __DIR__ . '/Component.php';
require_once __DIR__ . '/NotificationDropdown.php';

class Header extends Component
{
    // Attributs pour les informations dynamiques
    private $logo;
    private $univUrl;
    private $facebook;
    private $linkedin;
    private $email;
    private $isLoggedIn;
    private $currentPage;
    private $menuItems;
    private array $notifications;
    private int $countNonLues;

    public function __construct($data, $assetHelper)
    {
        $p = $data['parametres'] ?? [];

        // On affecte les valeurs récupérées aux attributs
        $this->logo = $assetHelper($p['logo_laboratoire'] ?? 'assets/imgs/logo_labo.jpg');
        $this->univUrl = $p['url_site_universite'] ?? '#';
        $this->facebook = $p['facebook'] ?? '#';
        $this->linkedin = $p['linkdin'] ?? '#';
        $this->email = $p['email_contact'] ?? '';
        $this->isLoggedIn = isset($_SESSION['user_id']);
        $this->currentPage = $data['current_page'] ?? '';

        // Notifications (si l'utilisateur est connecté)
        $this->notifications = $data['notifications'] ?? [];
        $this->countNonLues = $data['notifications_count'] ?? 0;

        // Menu dynamique
        $this->menuItems = [
            '/' => 'Accueil',
            '/projets' => 'Projets',
            '/publications' => 'Publications',
            '/equipements' => 'Équipements',
            '/opportunites' => 'Opportunités',
            '/membres' => 'Membres',
            '/contact' => 'Contact'
        ];
    }

    public function render(): void
    {
?>
        <header class="bg-white shadow-md sticky top-0 z-50">
            <div class="container mx-auto px-4 flex justify-between items-center border-b border-gray-200">

                <div class="flex items-center space-x-3">
                    <img src="<?= $this->logo ?>" alt="Logo" class="h-20 w-auto max-h-[100px] object-contain">
                </div>

                <nav>
                    <ul class="flex space-x-6">
                        <?php foreach ($this->menuItems as $url => $label): ?>
                            <li>
                                <a href="/LabApp<?= $url ?>"
                                    class="<?= $this->currentPage === $url ? 'font-bold text-red-600' : 'hover:text-secondary transition' ?>">
                                    <?= $this->e($label) ?>
                                </a>
                            </li>
                        <?php endforeach; // Correction ici : c'était end3foreach 
                        ?>
                    </ul>
                </nav>

                <div class="flex items-center space-x-4">
                    <a href="<?= $this->e($this->facebook) ?>" target="_blank" class="text-gray-600 hover:text-secondary transition">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                    <a href="<?= $this->e($this->linkedin) ?>" target="_blank" class="text-gray-600 hover:text-secondary transition">
                        <i class="fab fa-linkedin text-xl"></i>
                    </a>
                    <a href="mailto:<?= $this->e($this->email) ?>" class="text-gray-600 hover:text-secondary transition">
                        <i class="fas fa-envelope text-xl"></i>
                    </a>

                    <?php
                    // Afficher le dropdown des notifications si connecté
                    (new NotificationDropdown(
                        $this->notifications,
                        $this->countNonLues,
                        $this->isLoggedIn
                    ))->render();
                    ?>

                    <a href="<?= $this->isLoggedIn ? '/LabApp/dashboard' : '/LabApp/login' ?>"
                        class="bg-primary text-white px-4 py-1 rounded-lg hover:bg-secondary transition">
                        <i class="fas <?= $this->isLoggedIn ? 'fa-user-circle' : 'fa-sign-in-alt' ?> mr-2"></i>
                        <?= $this->isLoggedIn ? 'Mon Compte' : 'Connexion' ?>
                    </a>
                </div>
            </div>
        </header>
<?php
    }
}
