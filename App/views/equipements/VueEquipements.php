<?php

require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FilterBar.php';
require_once __DIR__ . '/../components/EquipementCard.php';

class VueEquipements extends VueGenerale
{
    private array $filters;
    private array $categories;
    private array $equipements;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->filters     = $this->data['filters'] ?? [];
        $this->categories  = $this->data['categories'] ?? [];
        $this->equipements = $this->data['equipements'] ?? [];
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php
                (new EntetePage(
                    "Équipements & Ressources",
                    "Consultez la disponibilité des salles, serveurs et matériels du laboratoire.",
                    "Logistique"
                ))->render();
                ?>

                <?php
                // On ajuste les spans pour faire 11 (le bouton reset prendra la 12ème colonne)
                $fields = [
                    [
                        'name' => 'q',
                        'label' => 'Recherche',
                        'type' => 'text',
                        'placeholder' => 'Nom, emplacement...',
                        'value' => $this->filters['search'] ?? '',
                        'col_span' => 'lg:col-span-4'
                    ],
                    [
                        'name' => 'categorie',
                        'label' => 'Catégorie',
                        'type' => 'select',
                        'options' => array_combine($this->categories, $this->categories),
                        'value' => $this->filters['categorie'] ?? '',
                        'empty_label' => 'Toutes',
                    ],
                    [
                        'name' => 'etat',
                        'label' => 'État',
                        'type' => 'select',
                        'options' => [
                            'libre' => 'Libre',
                            'reserve' => 'Réservé',
                            'maintenance' => 'Maintenance'
                        ],
                        'value' => $this->filters['etat'] ?? '',
                        'empty_label' => 'Tous',
                    ]
                ];

                $sortConfig = [
                    'value' => '',
                    'options' => []
                ];

                (new FilterBar("equipements", $fields, $sortConfig, "equipements"))->render();
                ?>

                <div class="mb-6 text-sm text-gray-500 font-medium px-1">
                    <i class="fas fa-microchip mr-2 text-secondary"></i>
                    <?= count($this->equipements) ?> ressource(s) trouvée(s)
                </div>

                <?php if (empty($this->equipements)): ?>
                    <div class="bg-white p-12 rounded-xl shadow-sm text-center border border-dashed border-gray-200">
                        <div class="text-gray-300 mb-4 text-5xl"><i class="fas fa-search"></i></div>
                        <h3 class="text-lg font-bold text-gray-700">Aucun équipement trouvé</h3>
                        <p class="text-gray-500">Essayez de modifier vos filtres de recherche.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($this->equipements as $eq): ?>
                            <?php (new EquipementCard($eq))->render(); ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
<?php
    }
}
