<?php
require_once __DIR__ . '/Component.php';

class PartnerCard extends Component
{
    private array $part;

    public function __construct(array $part)
    {
        $this->part = $part;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center hover:shadow-xl transition-shadow duration-300">
            <div class="w-32 h-32 mb-4">
                <img src="<?= htmlspecialchars($this->asset(!empty($this->part['url_logo']) ? $this->part['url_logo'] : 'imgs/hero.png')) ?>"
                    alt="<?= htmlspecialchars($this->part['nom'] ?? 'Partenaire') ?>"
                    class="w-full h-full object-cover rounded-full">
            </div>
            <h3 class="font-bold text-lg mb-2 font-serif text-black"><?= htmlspecialchars($this->part['nom']) ?></h3>
            <span class="bg-secondary/20 text-secondary text-xs font-bold px-3 py-1 rounded-full border border-secondary">
                <?= htmlspecialchars(ucfirst($this->part['type'] ?? 'Général')) ?>
            </span>
        </div>
<?php
    }
}
