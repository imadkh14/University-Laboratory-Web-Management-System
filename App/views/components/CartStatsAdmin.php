<?php
require_once __DIR__ . '/Component.php';

class CartStatsAdmin extends Component
{
    private string $titre;
    private $valeur;
    private string $icone;
    private array $theme;

    public function __construct(string $titre, $valeur, string $icone, string $couleur = 'blue')
    {
        $this->titre = $titre;
        $this->valeur = $valeur;
        $this->icone = $icone;

        // Configuration des thèmes de couleur
        $themes = [
            'blue'   => ['bg' => 'bg-blue-50',   'text' => 'text-blue-600'],
            'green'  => ['bg' => 'bg-green-50',  'text' => 'text-green-600'],
            'yellow' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-600'],
            'red'    => ['bg' => 'bg-red-50',    'text' => 'text-red-600'],
        ];

        $this->theme = $themes[$couleur] ?? $themes['blue'];
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition-all duration-300 group">
            <div>
                <p class="text-4xl font-bold font-serif text-gray-800 group-hover:text-primary transition-colors">
                    <?= $this->e($this->valeur) ?>
                </p>
                <p class="text-xs text-gray-400 uppercase tracking-wider mt-3">
                    <?= $this->e($this->titre) ?>
                </p>
            </div>
            <div class="w-12 h-12 rounded-full <?= $this->theme['bg'] ?> <?= $this->theme['text'] ?> flex items-center justify-center text-xl group-hover:scale-110 transition-transform duration-300">
                <i class="<?= $this->e($this->icone) ?>"></i>
            </div>
        </div>
<?php
    }
}
