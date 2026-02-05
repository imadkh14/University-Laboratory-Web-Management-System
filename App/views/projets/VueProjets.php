<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/ProjetCard.php';
require_once __DIR__ . '/../components/FilterBar.php';

class VueProjets extends VueGenerale
{
    // Attributs de la vue
    private array $projets;
    private array $champsFiltres;
    private array $sortConfig;
    private int $nbProjets;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->projets = $data['projets'] ?? [];
        $this->nbProjets = count($this->projets);
        $filtresActifs = $data['filters'] ?? [];
        $sortValue = $data['sort'] ?? 'date_desc';

        $optionsThemes = [];
        foreach (($data['themes'] ?? []) as $t) {
            $optionsThemes[$t['theme']] = $t['theme'];
        }

        $optionsResponsables = [];
        foreach (($data['responsables'] ?? []) as $r) {
            $optionsResponsables[$r['id']] = $r['nom'] . ' ' . $r['prenom'];
        }

        $this->champsFiltres = [
            [
                'type' => 'text',
                'name' => 'search',
                'label' => 'Recherche',
                'value' => $filtresActifs['search'] ?? '',
                'col_span' => 'lg:col-span-4'
            ],
            [
                'type' => 'select',
                'name' => 'theme',
                'label' => 'Thématique',
                'value' => $filtresActifs['theme'] ?? '',
                'options' => $optionsThemes
            ],
            [
                'type' => 'select',
                'name' => 'responsable_id',
                'label' => 'Encadrant',
                'value' => $filtresActifs['responsable_id'] ?? '',
                'options' => $optionsResponsables
            ],
            [
                'type' => 'select',
                'name' => 'statut',
                'label' => 'Statut',
                'value' => $filtresActifs['statut'] ?? '',
                'options' => ['en_cours' => 'En cours', 'termine' => 'Terminé', 'soumis' => 'Soumis']
            ]
        ];

        $this->sortConfig = [
            'value' => $sortValue,
            'options' => [
                'date_desc' => 'Récent',
                'date_asc' => 'Ancien',
                'titre_asc' => 'A-Z',
                'titre_desc' => 'Z-A'
            ]
        ];
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php (new EntetePage(
                    "Catalogue des Projets",
                    "Consultez l'ensemble des projets du laboratoire, classés par thématique et statut."
                ))->render(); ?>

                <?php (new FilterBar('projets', $this->champsFiltres, $this->sortConfig, 'projets'))->render(); ?>

                <div class="mb-6 text-sm text-gray-500 font-medium px-1">
                    <?= $this->nbProjets ?> projet(s) trouvé(s)
                </div>

                <?php if ($this->nbProjets === 0): ?>
                    <div class="bg-white p-12 rounded-xl shadow-sm text-center border border-dashed border-gray-300">
                        <div class="text-gray-300 mb-4 text-5xl"><i class="fas fa-folder-open"></i></div>
                        <h3 class="text-lg font-bold text-gray-700">Aucun projet trouvé</h3>
                        <a href="projets" class="text-secondary font-semibold hover:underline">Voir tous les projets</a>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($this->projets as $p): ?>
                            <?php (new ProjetCard($p))->render(); ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
<?php
    }
}
