<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/FilterBar.php';
require_once __DIR__ . '/../components/MembreCard.php';

class VueMembres extends VueGenerale
{
    private array $filters;
    private array $membres;
    private string $sort;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->filters = $this->data['filters'] ?? [];
        $this->membres = $this->data['membres'] ?? [];
        $this->sort    = $this->data['sort'] ?? 'nom_asc';
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">
                <?php $this->afficher_en_tete(); ?>

                <?php $this->preparer_et_afficher_filtres(); ?>

                <?php $this->afficher_resultats(); ?>
            </div>
        </div>
    <?php
    }

    private function afficher_en_tete()
    {
    ?>
        <div class="text-center mb-10">
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-xs font-semibold text-gray-700 mb-2">Équipe</span>
            <h1 class="text-4xl font-bold font-serif text-primary mb-3">Membres du Laboratoire</h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm">
                Découvrez les chercheurs, enseignants et doctorants qui font vivre la recherche.
            </p>
        </div>
    <?php
    }

    private function preparer_et_afficher_filtres()
    {
        $fields = [
            [
                'name' => 'q',
                'label' => 'Recherche',
                'type' => 'text',
                'placeholder' => 'Nom, Prénom...',
                'value' => $this->filters['search'] ?? '',
            ],
            [
                'name' => 'role',
                'label' => 'Rôle',
                'type' => 'select',
                'value' => $this->filters['role'] ?? '',
                'empty_label' => 'Tous',
                'options' => [
                    'enseignant' => 'Enseignant',
                    'chercheur'  => 'Chercheur',
                    'doctorant'  => 'Doctorant',
                    'etudiant'   => 'Étudiant'
                ]
            ]
        ];

        $sortConfig = [
            'value' => $this->sort,
            'options' => [
                'nom_asc'  => 'Nom (A-Z)',
                'nom_desc' => 'Nom (Z-A)'
            ]
        ];

        // Appel du composant FilterBar (qui gère le centrage automatique)
        (new FilterBar("membres", $fields, $sortConfig, "membres"))->render();
    }

    private function afficher_resultats()
    {
    ?>
        <div class="mb-6 text-sm text-gray-500 font-medium px-1">
            <?= count($this->membres) ?> membre(s) trouvé(s)
        </div>

        <?php if (empty($this->membres)): ?>
            <div class="bg-white p-12 rounded-xl shadow-sm text-center border border-dashed border-gray-300">
                <h3 class="text-lg font-bold text-gray-700">Aucun membre trouvé</h3>
                <a href="membres" class="text-secondary font-semibold hover:underline">Voir tout le monde</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($this->membres as $membre): ?>
                    <?php (new MembreCard($membre))->render(); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
<?php
    }
}
