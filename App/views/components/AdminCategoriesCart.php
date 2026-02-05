<?php
require_once __DIR__ . '/Component.php';

class AdminCategoriesCart extends Component
{
    private string $titre;
    private string $description;
    private string $icon;
    private string $url;
    private string $bgColor;
    private string $textColor;

    public function __construct($titre, $description, $icon, $url, $bgColor, $textColor)
    {
        $this->titre = $titre;
        $this->description = $description;
        $this->icon = $icon;
        $this->url = $url;
        $this->bgColor = $bgColor;
        $this->textColor = $textColor;
    }

    public function render(): void
    {
?>
        <a href="<?= $this->e($this->url) ?>" class="group bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col h-full">
            <div class="p-6 flex items-start gap-4">
                <div class="w-12 h-12 rounded-lg <?= $this->e($this->bgColor) ?>/10 flex items-center justify-center <?= $this->e($this->textColor) ?> text-xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <i class="<?= $this->e($this->icon) ?>"></i>
                </div>
                <div>
                    <h3 class="text-lg font-serif font-bold text-gray-800 mb-1 group-hover:text-primary transition-colors">
                        <?= $this->e($this->titre) ?>
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        <?= $this->e($this->description) ?>
                    </p>
                </div>
            </div>
            <div class="mt-auto bg-gray-50 px-6 py-3 border-t border-gray-100 flex justify-between items-center">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wide group-hover:text-primary transition-colors">Accéder</span>
                <i class="fas fa-arrow-right text-gray-400 text-sm group-hover:text-primary group-hover:translate-x-1 transition-all"></i>
            </div>
        </a>
<?php
    }
}
