<?php

require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FilterBar.php';
require_once __DIR__ . '/../components/EventCard.php';

class VueEvenements extends VueGenerale
{
    private array $evenements;
    private array $filters;
    private string $sort;
    private array $filterFields;
    private array $sortConfig;

    public function __construct($data)
    {
        parent::__construct($data);

        $this->evenements = $this->data['evenements'] ?? [];
        $this->filters = $this->data['filters'] ?? [];
        $this->sort = $this->data['sort'] ?? 'date_asc';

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
                'placeholder' => 'Rechercher un événement...'
            ],
            [
                'name' => 'type',
                'label' => 'Type',
                'type' => 'select',
                'value' => $this->filters['type'] ?? '',
                'empty_label' => 'Tous les types',
                'options' => [
                    'conference' => 'Conférences',
                    'seminaire'  => 'Séminaires',
                    'atelier'    => 'Ateliers',
                    'soutenance' => 'Soutenances'
                ]
            ],
            [
                'name' => 'periode',
                'label' => 'Période',
                'type' => 'select',
                'value' => $this->filters['periode'] ?? 'futur',
                'options' => [
                    'futur' => 'À venir',
                    'passe' => 'Passés',
                    'tous'  => 'Tous'
                ]
            ]
        ];

        $this->sortConfig = [
            'value' => $this->sort,
            'options' => [
                'date_asc'  => 'Date (proche)',
                'date_desc' => 'Date (lointain)'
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
                    "Événements",
                    "Conférences, séminaires, ateliers et soutenances organisés par notre laboratoire.",
                    "Activités Scientifiques"
                ))->render();
                ?>

                <?php
                (new FilterBar(
                    "",
                    $this->filterFields,
                    $this->sortConfig,
                    "/LabApp/evenements"
                ))->render();
                ?>

                <?php if (empty($this->evenements)): ?>
                    <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calendar-times text-3xl text-gray-300"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-700 mb-2">Aucun événement trouvé</h3>
                        <p class="text-gray-500 text-sm">Modifiez vos critères de recherche.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($this->evenements as $evt): ?>
                            <?php (new EventCard($evt))->render(); ?>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-8 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">
                        <?= count($this->evenements) ?> événement<?= count($this->evenements) > 1 ? 's' : '' ?> trouvé<?= count($this->evenements) > 1 ? 's' : '' ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
<?php
    }
}
