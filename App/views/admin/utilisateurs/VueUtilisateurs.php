<?php
require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/FilterBar.php';
require_once __DIR__ . '/../../components/TableAdmin.php';

class VueUtilisateurs extends VueGenerale
{
    private EntetePage $entete;
    private FilterBar $filterBar;
    private TableAdmin $table;
    private array $users;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->users = $this->data['users'] ?? [];
        $filters = $this->data['filters'] ?? [];
        $grades = $this->data['grades'] ?? [];
        $domaines = $this->data['domaines'] ?? [];

        // 1. Initialisation de l'En-tête
        $this->entete = new EntetePage(
            "Gestion des Utilisateurs",
            "Gerez les comptes utilisateurs, leurs rôles, statuts et informations académiques.",
            "Administration"
        );

        // 2. Initialisation de la FilterBar
        $filterFields = [
            ['name' => 'q', 'label' => 'Recherche', 'type' => 'text', 'value' => $filters['search'] ?? '', 'placeholder' => 'Nom, prénom...'],
            ['name' => 'role', 'label' => 'Rôle', 'type' => 'select', 'value' => $filters['role'] ?? '', 'options' => ['admin' => 'Admin', 'enseignant' => 'Enseignant', 'doctorant' => 'Doctorant', 'etudiant' => 'Etudiant']],
            ['name' => 'grade', 'label' => 'Grade', 'type' => 'select', 'value' => $filters['grade'] ?? '', 'options' => array_column($grades, 'grade', 'grade')],
            ['name' => 'domaine', 'label' => 'Domaine', 'type' => 'select', 'value' => $filters['domaine'] ?? '', 'options' => array_column($domaines, 'domaine_recherche', 'domaine_recherche')],
            ['name' => 'status', 'label' => 'Statut', 'type' => 'select', 'value' => $filters['status'] ?? '', 'options' => ['ACTIVE' => 'Actif', 'SUSPENDED' => 'Suspendu']]
        ];

        $sortConfig = [
            'value' => $filters['sort'] ?? 'nom_asc',
            'options' => ['nom_asc' => 'Nom (A-Z)', 'nom_desc' => 'Nom (Z-A)', 'pubs_desc' => 'Publications (Desc)']
        ];

        $this->filterBar = new FilterBar("/LabApp/admin/utilisateurs", $filterFields, $sortConfig, "/LabApp/admin/utilisateurs");

        // 3. Initialisation du Tableau avec le moteur de rendu de ligne (Callback)
        $headers = [
            'Utilisateur' => '',
            'Rôle' => '',
            'Grade' => '',
            'Domaine' => '',
            'Statut' => '',
            'Nb Pubs' => 'text-center',
            'Actions' => 'text-right'
        ];

        $this->table = new TableAdmin(
            $headers,
            $this->users,
            [$this, 'renderUserRow'], 
            "Affichage de " . count($this->users) . " utilisateur(s)"
        );
    }


    public function renderUserRow(array $u): void
    {
        $photo = !empty($u['url_photo']) ? $this->asset($u['url_photo']) : "https://ui-avatars.com/api/?name=" . urlencode($u['prenom'] . ' ' . $u['nom']) . "&background=random";
        $isActive = ($u['status'] ?? 'ACTIVE') === 'ACTIVE';

        $roleColors = [
            'admin' => 'bg-purple-100 text-purple-700',
            'enseignant' => 'bg-blue-100 text-blue-700',
            'doctorant' => 'bg-indigo-100 text-indigo-700',
            'etudiant' => 'bg-green-100 text-green-700'
        ];
        $roleColor = $roleColors[$u['role']] ?? 'bg-gray-100 text-gray-600';
?>
        <td class="px-6 py-4">
            <div class="flex items-center gap-3">
                <img src="<?= $photo ?>" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                <div>
                    <div class="font-bold text-gray-900"><?= $this->e($u['prenom'] . ' ' . $u['nom']) ?></div>
                    <div class="text-xs text-gray-500"><?= $this->e($u['email']) ?></div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4">
            <span class="inline-block px-2 py-1 text-xs font-bold rounded-full <?= $roleColor ?>"><?= ucfirst($this->e($u['role'])) ?></span>
        </td>
        <td class="px-6 py-4 text-sm text-gray-700"><?= $this->e($u['grade'] ?: '-') ?></td>
        <td class="px-6 py-4 text-sm text-gray-700"><?= $this->e($u['domaine_recherche'] ?: '-') ?></td>
        <td class="px-6 py-4">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium <?= $isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                <?= $isActive ? 'Actif' : 'Suspendu' ?>
            </span>
        </td>
        <td class="px-6 py-4 text-center">
            <span class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-gray-100 text-xs font-bold"><?= $u['nb_publications'] ?? 0 ?></span>
        </td>
        <td class="px-6 py-4 text-right">
            <div class="flex justify-end gap-2">
                <a href="/LabApp/admin/utilisateurs/<?= $u['id'] ?>/edit" class="p-2 text-gray-400 hover:text-blue-600"><i class="fas fa-pen"></i></a>
                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <form action="/LabApp/admin/utilisateurs/<?= $u['id'] ?>/toggle-status" method="POST" class="inline">
                        <button type="submit" class="p-2 text-gray-400 hover:text-orange-600"><i class="fas <?= $isActive ? 'fa-user-slash' : 'fa-user-check' ?>"></i></button>
                    </form>
                    <form action="/LabApp/admin/utilisateurs/<?= $u['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer ?');" class="inline">
                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                    </form>
                <?php endif; ?>
            </div>
        </td>
    <?php
    }

    protected function afficher_corps()
    {
    ?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-7xl">

                <?php $this->entete->render(); ?>

                <div class="flex justify-center gap-4 mb-10 -mt-6">
                    <a href="/LabApp/admin" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-arrow-left"></i> Tableau de bord
                    </a>
                    <a href="/LabApp/admin/utilisateurs/create" class="bg-secondary text-white px-5 py-2 rounded-lg font-bold hover:bg-primary transition shadow-sm flex items-center gap-2">
                        <i class="fas fa-user-plus"></i> Ajouter
                    </a>
                </div>

                <?php $this->filterBar->render(); ?>

                <?php $this->table->render(); ?>

            </div>
        </div>
<?php
    }
}
