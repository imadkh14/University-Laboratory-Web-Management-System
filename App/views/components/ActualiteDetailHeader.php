<?php
require_once __DIR__ . '/Component.php';

class ActualiteDetailHeader extends Component {
    private array $actu;
    private string $date;
    private string $icon;

    public function __construct(array $actu) {
        $this->actu = $actu;
        $this->date = date('d F Y', strtotime($actu['cree_le']));
        
        // Mapping icône
        $icons = [
            'publication' => 'fa-book-open',
            'evenement'   => 'fa-calendar-check',
            'projet'      => 'fa-project-diagram',
            'general'     => 'fa-newspaper'
        ];
        $this->icon = $icons[$actu['type']] ?? 'fa-newspaper';
    }

    public function render(): void {
        $actu = $this->actu;
        ?>
        <div class="relative h-[400px] w-full overflow-hidden bg-gray-900">
            <?php if (!empty($actu['url_image'])): ?>
                <img src="<?= htmlspecialchars($this->asset($actu['url_image'])) ?>"
                    alt="<?= htmlspecialchars($actu['titre']) ?>"
                    class="w-full h-full object-cover opacity-60">
            <?php else: ?>
                <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary opacity-90"></div>
            <?php endif; ?>

            <div class="absolute inset-0 flex flex-col justify-end container mx-auto px-4 pb-12">
                <span class="inline-flex items-center gap-2 bg-secondary/30 text-secondary border border-secondary px-4 py-1.5 rounded-full text-sm font-bold uppercase tracking-wider w-fit mb-4 shadow-lg">
                    <i class="fas <?= $this->icon ?>"></i>
                    <?= htmlspecialchars(ucfirst($actu['type'])) ?>
                </span>

                <h1 class="text-3xl md:text-5xl font-bold font-serif text-white leading-tight drop-shadow-md mb-4">
                    <?= htmlspecialchars($actu['titre']) ?>
                </h1>

                <div class="flex items-center text-gray-200 text-sm font-medium">
                    <i class="far fa-calendar-alt mr-2"></i> Publié le <?= $this->date ?>
                </div>
            </div>
        </div>
        <?php
    }
}