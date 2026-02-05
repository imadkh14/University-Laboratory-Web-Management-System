<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FilterBar.php';
require_once __DIR__ . '/../components/ActualiteCard.php';

class VueActualites extends VueGenerale
{
    private array $actualites;
    private EntetePage $entete;
    private FilterBar $filterBar;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->actualites = $this->data['actualites'] ?? [];
        $f = $this->data['filters'] ?? [];
        $typesData = $this->data['types'] ?? [];
        $sort = $this->data['sort'] ?? '';

        $this->entete = new EntetePage(
            "Toutes les Actualités",
            "Restez informé des dernières nouvelles, événements et annonces du laboratoire.",
            "Vie du Laboratoire"
        );

        $catOptions = [];
        foreach ($typesData as $t) {
            $catOptions[$t['type']] = ucfirst($t['type']);
        }

        $this->filterBar = new FilterBar(
            "", 
            [
                [
                    'name' => 'q',
                    'label' => 'Recherche',
                    'type' => 'text',
                    'value' => $f['search'] ?? '',
                    'placeholder' => 'Titre, contenu...'
                ],
                [
                    'name' => 'type',
                    'label' => 'Catégorie',
                    'type' => 'select',
                    'value' => $f['type'] ?? '',
                    'empty_label' => 'Toutes',
                    'options' => $catOptions
                ]
            ],
            [
                'value' => $sort,
                'options' => [
                    'date_desc' => 'Plus récent',
                    'date_asc' => 'Plus ancien',
                    'titre_asc' => 'Titre (A-Z)',
                    'titre_desc' => 'Titre (Z-A)'
                ]
            ],
            'actualites' 
        );
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php $this->entete->render(); ?>

                <?php $this->filterBar->render(); ?>

                <div class="mb-6 text-sm text-gray-500 font-medium px-1">
                    <?= count($this->actualites) ?> actualité(s) trouvée(s)
                </div>

                <?php if (empty($this->actualites)): ?>
                    <div class="bg-white p-12 rounded-xl shadow-sm text-center border border-dashed border-gray-300">
                        <div class="text-gray-300 mb-4 text-5xl"><i class="far fa-newspaper"></i></div>
                        <h3 class="text-lg font-bold text-gray-700">Aucune actualité trouvée</h3>
                        <p class="text-gray-500 mb-4">Essayez de modifier vos filtres de recherche.</p>
                        <a href="actualites" class="text-secondary font-semibold hover:underline">Voir toutes les actualités</a>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($this->actualites as $actu): ?>
                            <?php (new ActualiteCard($actu))->render(); ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
<?php
    }
}
