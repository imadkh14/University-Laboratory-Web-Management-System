<?php

require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FilterBar.php';
require_once __DIR__ . '/../components/PublicationCard.php';

class VuePublications extends VueGenerale
{
    private array $publications;
    private array $filters;
    private array $annees;
    private array $domaines;
    private string $sort;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->publications = $this->data['publications'] ?? [];
        $this->filters      = $this->data['filters'] ?? [];
        $this->annees       = $this->data['annees'] ?? [];
        $this->domaines     = $this->data['domaines'] ?? [];
        $this->sort         = $this->data['sort'] ?? 'date_desc';
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php
                (new EntetePage(
                    "Publications",
                    "Consultez nos articles, thèses, communications et rapports de recherche.",
                    "Base Documentaire"
                ))->render();
                ?>

                <?php
                $fields = [
                    [
                        'name' => 'q',
                        'label' => 'Recherche',
                        'type' => 'text',
                        'placeholder' => 'Titre ou auteur...',
                        'value' => $this->filters['search'] ?? '',
                        'col_span' => 'lg:col-span-4'
                    ],
                    [
                        'name' => 'annee',
                        'label' => 'Année',
                        'type' => 'select',
                        'options' => array_column($this->annees, 'annee', 'annee'),
                        'value' => $this->filters['annee'] ?? '',
                        'empty_label' => 'Toutes'
                    ],
                    [
                        'name' => 'domaine',
                        'label' => 'Domaine',
                        'type' => 'select',
                        'options' => array_column($this->domaines, 'domaine', 'domaine'),
                        'value' => $this->filters['domaine'] ?? '',
                        'empty_label' => 'Tous'
                    ],
                    [
                        'name' => 'type',
                        'label' => 'Type',
                        'type' => 'select',
                        'options' => [
                            'article' => 'Article',
                            'these' => 'Thèse',
                            'rapport' => 'Rapport',
                            'communication' => 'Conférence'
                        ],
                        'value' => $this->filters['type'] ?? '',
                    ]
                ];

                $sortConfig = [
                    'value' => $this->sort,
                    'options' => [
                        'date_desc' => 'Récent',
                        'date_asc'  => 'Ancien',
                        'titre_asc' => 'A-Z',
                        'titre_desc' => 'Z-A'
                    ]
                ];

                (new FilterBar("publications", $fields, $sortConfig, "publications"))->render();
                ?>

                <div class="mb-6 text-sm text-gray-500 font-medium px-1">
                    <?= count($this->publications) ?> publication(s) trouvée(s)
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($this->publications as $pub): ?>
                        <?php (new PublicationCard($pub))->render(); ?>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($this->publications)): ?>
                    <div class="bg-white p-12 rounded-xl text-center border border-dashed border-gray-300 mt-6">
                        <p class="text-gray-500">Aucun document ne correspond à vos critères.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
<?php
    }
}
