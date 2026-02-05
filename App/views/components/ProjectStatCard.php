<?php

require_once __DIR__ . '/Component.php';

class ProjectStatCard extends Component
{
    private string $label;
    private $value;
    private string $icon;
    private string $color;

    public function __construct(string $label, $value, string $icon, string $color)
    {
        $this->label = $label;
        $this->value = $value;
        $this->icon = $icon;
        $this->color = $color;
    }

    public function render(): void
    {
        $colors = [
            'blue'   => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600'],
            'green'  => ['bg' => 'bg-green-100', 'text' => 'text-green-600'],
            'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600'],
            'gray'   => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600'],
        ];
        $c = $colors[$this->color] ?? $colors['gray'];
?>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl <?= $c['bg'] ?> flex items-center justify-center">
                <i class="fas <?= $this->icon ?> <?= $c['text'] ?> text-lg"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800"><?= $this->value ?></div>
                <div class="text-xs text-gray-500 uppercase font-medium"><?= $this->label ?></div>
            </div>
        </div>
<?php
    }
}
