<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/CartStatsAdmin.php';
require_once __DIR__ . '/../components/AdminCategoriesCart.php';

class VueAdminAccueil extends VueGenerale
{
    private array $stats;
    private EntetePage $entete;

    public function __construct(array $data)
    {
        parent::__construct($data);

        // 1. Préparation des données
        $user = $this->data['user'] ?? [];
        $nomComplet = ($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? 'Administrateur');
        $this->stats = $this->data['stats'] ?? [];

        // 2. Initialisation du composant EntetePage existant
        $this->entete = new EntetePage(
            "Tableau de Bord",
            "Bienvenue, " . $nomComplet . ". Sélectionnez une catégorie pour gérer le contenu du laboratoire.",
            "Espace Administration"
        );
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php $this->entete->render(); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 max-w-7xl mx-auto">
                    <?php
                    (new CartStatsAdmin('Membres actifs', $this->stats['membres_actifs'] ?? 0, 'fas fa-users', 'blue'))->render();
                    (new CartStatsAdmin('Projets en cours', $this->stats['projets_en_cours'] ?? 0, 'fas fa-project-diagram', 'green'))->render();
                    (new CartStatsAdmin('Publications en attente', $this->stats['pubs_attente'] ?? 0, 'fas fa-file-alt', 'yellow'))->render();
                    (new CartStatsAdmin('Réservations (Conflits)', $this->stats['res_conflits'] ?? 0, 'fas fa-exclamation-triangle', 'red'))->render();
                    ?>
                </div>

                <h2 class="text-2xl font-serif font-bold text-gray-800 mb-6 mt-12 text-center">Sections d'Administration</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-7xl mx-auto">
                    <?php
                    $categories = [
                        ['Gestion des utilisateurs', 'Gérer les comptes, rôles et permissions', 'fas fa-users', '/LabApp/admin/utilisateurs', 'bg-blue-500', 'text-blue-500'],
                        ['Gestion des équipes', 'Gérer les équipes de recherche et membres', 'fas fa-users-cog', '/LabApp/admin/equipes', 'bg-green-500', 'text-green-500'],
                        ['Gestion des projets', 'Gérer les projets de recherche', 'fas fa-project-diagram', '/LabApp/admin/projets', 'bg-purple-500', 'text-purple-500'],
                        ['Équipements & Ressources', 'Inventaire et réservations', 'fas fa-flask', '/LabApp/admin/equipements', 'bg-orange-500', 'text-orange-500'],
                        ['Publications', 'Base documentaire et articles', 'fas fa-book', '/LabApp/admin/publications', 'bg-red-500', 'text-red-500'],
                        ['Événements & Comms', 'Actualités et événements du labo', 'fas fa-calendar-alt', '/LabApp/admin/evenements', 'bg-pink-500', 'text-pink-500'],
                        ['Paramètres Généraux', 'Configuration de l\'application', 'fas fa-cogs', '/LabApp/admin/parametres', 'bg-gray-600', 'text-gray-600'],
                    ];

                    foreach ($categories as $cat) {
                        (new AdminCategoriesCart($cat[0], $cat[1], $cat[2], $cat[3], $cat[4], $cat[5]))->render();
                    }
                    ?>
                </div>

                <div class="mt-12 text-center">
                    <a href="/LabApp/dashboard" class="inline-flex items-center text-gray-600 hover:text-primary transition font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour au tableau de bord personnel
                    </a>
                </div>

            </div>
        </div>
<?php
    }
}
