<?php

require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/FilterBar.php';
require_once __DIR__ . '/../../components/TableAdmin.php';

class VueEquipes extends VueGenerale
{
    private EntetePage $entete;
    private FilterBar $filterBar;
    private TableAdmin $table;
    private array $equipes;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->equipes = $this->data['equipes'] ?? [];
        $search = $this->data['search'] ?? '';
        $sort = $this->data['sort'] ?? 'recent';

        $this->entete = new EntetePage(
            "Gestion des Équipes",
            "Gérez les équipes de recherche du laboratoire, leurs chefs et visualisez leurs performances.",
            "Administration"
        );

        $filterFields = [
            [
                'name' => 'q',
                'label' => 'Recherche',
                'type' => 'text',
                'value' => $search,
                'placeholder' => "Rechercher par nom d'équipe..."
            ]
        ];

        $sortConfig = [
            'value' => $sort,
            'options' => [
                'recent' => 'Plus récents',
                'nom_asc' => 'Nom (A-Z)',
                'nom_desc' => 'Nom (Z-A)'
            ]
        ];

        $this->filterBar = new FilterBar("/LabApp/admin/equipes", $filterFields, $sortConfig, "/LabApp/admin/equipes");

        $headers = [
            "Nom de l'équipe" => "",
            "Date de création" => "",
            "Chef d'équipe" => "",
            "Membres" => "text-center",
            "Publications" => "text-center",
            "Actions" => "text-right"
        ];

        $this->table = new TableAdmin(
            $headers,
            $this->equipes,
            [$this, 'renderEquipeRow'],
            "Affichage de " . count($this->equipes) . " équipe(s)"
        );
    }


    public function renderEquipeRow(array $e): void
    {
?>
        <td class="px-6 py-4">
            <div class="flex flex-col">
                <span class="font-bold text-gray-900 text-base">
                    <?= !empty($e['nom']) ? $this->e($e['nom']) : '<span class="text-gray-400">-</span>' ?>
                </span>
                <?php if (!empty($e['description'])): ?>
                    <span class="text-xs text-gray-500 truncate max-w-xs" title="<?= $this->e($e['description']) ?>">
                        <?= $this->e(substr($e['description'], 0, 50)) . (strlen($e['description']) > 50 ? '...' : '') ?>
                    </span>
                <?php else: ?>
                    <span class="text-xs text-gray-400">-</span>
                <?php endif; ?>
            </div>
        </td>

        <td class="px-6 py-4">
            <div class="text-sm text-gray-600">
                <?php if (!empty($e['date_creation'])): ?>
                    <i class="far fa-calendar-alt mr-1 text-gray-400"></i>
                    <?= date('d/m/Y', strtotime($e['date_creation'])) ?>
                <?php else: ?>
                    <span class="text-gray-400">-</span>
                <?php endif; ?>
            </div>
        </td>

        <td class="px-6 py-4">
            <?php if (!empty($e['chef_id'])): ?>
                <div class="flex items-center gap-3">
                    <?php
                    $chefPhoto = !empty($e['chef_photo']) ? $this->asset($e['chef_photo']) : "https://ui-avatars.com/api/?name=" . urlencode($e['chef_prenom'] . ' ' . $e['chef_nom']) . "&background=e0e7ff&color=4338ca";
                    ?>
                    <img src="<?= $this->e($chefPhoto) ?>" alt="Chef" class="w-8 h-8 rounded-full object-cover border border-gray-200">
                    <div>
                        <div class="text-sm font-medium text-gray-900">
                            <?= $this->e($e['chef_prenom'] . ' ' . $e['chef_nom']) ?>
                        </div>
                        <div class="text-xs text-blue-600">Chef d'équipe</div>
                    </div>
                </div>
            <?php else: ?>
                <span class="text-gray-400 text-sm">-</span>
            <?php endif; ?>
        </td>

        <td class="px-6 py-4 text-center">
            <?php $nbMembres = $e['nb_membres'] ?? 0; ?>
            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold border <?= $nbMembres > 0 ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-gray-100 text-gray-500 border-gray-200' ?>">
                <i class="fas fa-users mr-1.5"></i>
                <?= $nbMembres ?>
            </span>
        </td>

        <td class="px-6 py-4 text-center">
            <?php $nbPubs = $e['nb_publications'] ?? 0; ?>
            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold border <?= $nbPubs > 0 ? 'bg-purple-50 text-purple-700 border-purple-100' : 'bg-gray-100 text-gray-500 border-gray-200' ?>">
                <i class="fas fa-file-alt mr-1.5"></i>
                <?= $nbPubs ?>
            </span>
        </td>

        <td class="px-6 py-4 text-right">
            <div class="flex items-center justify-end gap-2">
                <a href="/LabApp/admin/equipes/<?= $e['id'] ?>/edit" class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Modifier">
                    <i class="fas fa-pen"></i>
                </a>
                <form action="/LabApp/admin/equipes/<?= $e['id'] ?>/delete" method="POST" onsubmit="return confirm('Attention : Suppression irréversible. Continuer ?');" class="inline">
                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Supprimer">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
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
                    <a href="/LabApp/admin/equipes/create" class="bg-secondary text-white px-5 py-2 rounded-lg font-bold hover:bg-primary transition shadow-sm flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i> Ajouter une équipe
                    </a>
                </div>

                <?php $this->filterBar->render(); ?>

                <?php $this->table->render(); ?>

            </div>
        </div>
<?php
    }
}
