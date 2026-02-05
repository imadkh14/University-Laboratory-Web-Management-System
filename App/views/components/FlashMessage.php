<?php
require_once __DIR__ . '/Component.php';

class FlashMessage extends Component
{
    private string $message;
    private string $type;

    public function __construct(string $message, string $type = 'error')
    {
        $this->message = $message;
        $this->type = $type;
    }

    public function render(): void
    {
        if (empty($this->message)) return;

        $configs = [
            'success' => [
                'class' => 'bg-green-50 text-green-700 border-green-200',
                'icon'  => 'fa-check-circle',
                'label' => 'Succès'
            ],
            'error' => [
                'class' => 'bg-red-50 text-red-700 border-red-200',
                'icon'  => 'fa-exclamation-circle',
                'label' => 'Erreur'
            ],
            'warning' => [
                'class' => 'bg-amber-50 text-amber-700 border-amber-200',
                'icon'  => 'fa-exclamation-triangle',
                'label' => 'Attention'
            ],
            'info' => [
                'class' => 'bg-blue-50 text-blue-700 border-blue-200',
                'icon'  => 'fa-info-circle',
                'label' => 'Information'
            ]
        ];

        $conf = $configs[$this->type] ?? $configs['error'];
?>
        <div class="mb-6 p-4 rounded-lg flex items-start gap-3 text-sm border shadow-sm <?= $conf['class'] ?>">
            <i class="fas <?= $conf['icon'] ?> mt-0.5 text-lg"></i>
            <div>
                <span class="font-bold block mb-1"><?= $conf['label'] ?></span>
                <div class="leading-relaxed">
                    <?= $this->e($this->message) ?>
                </div>
            </div>
        </div>
<?php
    }
}
