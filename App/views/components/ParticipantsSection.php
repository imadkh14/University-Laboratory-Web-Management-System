<?php
class ParticipantsSection extends Component
{
    private $inscrits;
    private $nbInscrits;

    public function __construct($inscrits, $nbInscrits)
    {
        $this->inscrits = $inscrits;
        $this->nbInscrits = $nbInscrits;
    }

    public function render(): void
    {
        if ($this->nbInscrits <= 0) return;
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-users text-secondary"></i> Participants inscrits
                <span class="bg-secondary/10 text-secondary text-sm px-2 py-0.5 rounded-full"><?= $this->nbInscrits ?></span>
            </h2>
            <div class="flex flex-wrap gap-3">
                <?php foreach (array_slice($this->inscrits, 0, 12) as $inscrit): ?>
                    <div class="flex items-center gap-2 bg-gray-50 px-3 py-2 rounded-lg">
                        <?php if (!empty($inscrit['photo'])): ?>
                            <img src="<?= $this->asset($inscrit['photo']) ?>" alt="" class="w-8 h-8 rounded-full object-cover">
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-bold">
                                <?= strtoupper(substr($inscrit['prenom'] ?? '', 0, 1) . substr($inscrit['nom'] ?? '', 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <span class="text-sm text-gray-700"><?= $this->e(($inscrit['prenom'] ?? '') . ' ' . ($inscrit['nom'] ?? '')) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if ($this->nbInscrits > 12): ?>
                    <div class="flex items-center gap-2 bg-gray-100 px-3 py-2 rounded-lg text-gray-500 text-sm">+<?= $this->nbInscrits - 12 ?> autres</div>
                <?php endif; ?>
            </div>
        </div>
<?php
    }
}
