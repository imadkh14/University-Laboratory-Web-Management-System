<?php
require_once __DIR__ . '/Component.php';

class StatCardColor extends Component
{
    private string $title;
    private $value;
    private string $icon;
    private string $gradient;
    private string $iconColor;

    public function __construct(string $title, $value, string $icon, string $gradient, string $iconColor)
    {
        $this->title = $title;
        $this->value = $value;
        $this->icon = $icon;
        $this->gradient = $gradient;
        $this->iconColor = $iconColor;
    }

    public function render(): void
    {
?>
        <div class="bg-gradient-to-br <?= $this->gradient ?> text-white p-6 rounded-2xl shadow-lg relative overflow-hidden group hover:-translate-y-1 transition duration-300">
            <div class="absolute -right-6 -bottom-6 <?= $this->iconColor ?> opacity-30 text-8xl group-hover:scale-110 transition-transform">
                <i class="fas <?= $this->icon ?>"></i>
            </div>
            <div class="relative z-10">
                <p class="opacity-80 text-sm font-medium uppercase tracking-wider mb-1"><?= $this->e($this->title) ?></p>
                <h3 class="text-4xl font-bold"><?= $this->value ?></h3>
            </div>
        </div>
<?php
    }
}
