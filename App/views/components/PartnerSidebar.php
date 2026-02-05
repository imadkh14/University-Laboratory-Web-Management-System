<?php
require_once __DIR__ . '/Component.php';

class PartnerSidebar extends Component {
    private $partenaires;

    public function __construct(array $partenaires) {
        $this->partenaires = $partenaires;
    }

    public function render(): void {
        if (empty($this->partenaires)) return;
        ?>
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <h3 class="text-xl font-bold text-gray-800 mb-6 font-serif flex items-center gap-2">
                <i class="fas fa-handshake text-secondary"></i> Partenaires
            </h3>

            <ul class="space-y-4">
                <?php foreach ($this->partenaires as $part): ?>
                    <li class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-300">
                        <?php if (!empty($part['url_logo'])): ?>
                            <img src="<?= $this->asset($part['url_logo']) ?>" class="w-10 h-10 object-contain bg-white rounded p-1 border border-gray-200">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center text-gray-500">
                                <i class="fas fa-building"></i>
                            </div>
                        <?php endif; ?>

                        <div>
                            <div class="font-bold text-sm text-gray-800"><?= htmlspecialchars($part['nom']) ?></div>
                            <div class="text-xs text-gray-500 uppercase"><?= htmlspecialchars($part['type']) ?></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
    }
}