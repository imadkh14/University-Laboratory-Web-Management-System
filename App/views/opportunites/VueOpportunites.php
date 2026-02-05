<?php

require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FilterBar.php';
require_once __DIR__ . '/../components/CarteOpportunite.php';

class VueOpportunites extends VueGenerale
{
    private array $opportunites;
    private array $filters;
    private string $sort;
    private array $filterFields;
    private array $sortConfig;
    private array $stats;

    public function __construct($data)
    {
        parent::__construct($data);

        $this->opportunites = $this->data['opportunites'] ?? [];
        $this->filters = $this->data['filters'] ?? [];
        $this->sort = $this->data['sort'] ?? 'date_desc';
        $this->stats = $this->data['stats'] ?? [];

        $this->initialiser_config_filtres();
    }

    private function initialiser_config_filtres()
    {
        $this->filterFields = [
            [
                'name' => 'q',
                'label' => 'Recherche',
                'type' => 'text',
                'value' => $this->filters['search'] ?? '',
                'placeholder' => 'Rechercher une opportunité...'
            ],
            [
                'name' => 'type',
                'label' => 'Type',
                'type' => 'select',
                'value' => $this->filters['type'] ?? '',
                'empty_label' => 'Tous les types',
                'options' => [
                    'stage'         => 'Stages',
                    'these'         => 'Thèses',
                    'bourse'        => 'Bourses',
                    'collaboration' => 'Collaborations'
                ]
            ],
            [
                'name' => 'statut',
                'label' => 'Statut',
                'type' => 'select',
                'value' => $this->filters['statut'] ?? 'actives',
                'options' => [
                    'actives' => 'En cours',
                    'expirees' => 'Expirées',
                    'toutes'  => 'Toutes'
                ]
            ]
        ];

        $this->sortConfig = [
            'value' => $this->sort,
            'options' => [
                'date_desc'   => 'Plus récentes',
                'date_asc'    => 'Plus anciennes',
                'limite_asc'  => 'Date limite (proche)',
                'limite_desc' => 'Date limite (lointaine)'
            ]
        ];
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php
                (new EntetePage(
                    "Opportunités",
                    "Découvrez les offres de stages, thèses, bourses et collaborations proposées par notre laboratoire.",
                    "Carrière & Formation"
                ))->render();
                ?>

                <?php $this->afficher_stats(); ?>

                <?php
                (new FilterBar(
                    "",
                    $this->filterFields,
                    $this->sortConfig,
                    "/LabApp/opportunites"
                ))->render();
                ?>

                <?php if (empty($this->opportunites)): ?>
                    <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-briefcase text-3xl text-gray-300"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-700 mb-2">Aucune opportunité trouvée</h3>
                        <p class="text-gray-500 text-sm">Modifiez vos critères de recherche ou revenez plus tard.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($this->opportunites as $opp): ?>
                            <?php (new CarteOpportunite($opp))->render(); ?>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-8 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">
                        <?= count($this->opportunites) ?> opportunité<?= count($this->opportunites) > 1 ? 's' : '' ?> trouvée<?= count($this->opportunites) > 1 ? 's' : '' ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php
    }

    private function afficher_stats()
    {
        $typeConfig = [
            'stage'         => ['icon' => 'fa-user-graduate', 'color' => 'blue',   'label' => 'Stages'],
            'these'         => ['icon' => 'fa-graduation-cap', 'color' => 'purple', 'label' => 'Thèses'],
            'bourse'        => ['icon' => 'fa-award',         'color' => 'green',  'label' => 'Bourses'],
            'collaboration' => ['icon' => 'fa-handshake',     'color' => 'orange', 'label' => 'Collaborations']
        ];
    ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <?php foreach ($typeConfig as $type => $config):
                $count = 0;
                foreach ($this->stats as $stat) {
                    if ($stat['type'] === $type) {
                        $count = $stat['total'];
                        break;
                    }
                }
            ?>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-<?= $config['color'] ?>-100 flex items-center justify-center">
                        <i class="fas <?= $config['icon'] ?> text-<?= $config['color'] ?>-500 text-lg"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-800"><?= $count ?></div>
                        <div class="text-xs text-gray-500 uppercase font-medium"><?= $config['label'] ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
<?php
    }
}
