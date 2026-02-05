<?php
class EventHeader extends Component
{
    private $evt;
    private $typeConfig;
    private $dateEvt;
    private $estPasse;
    private $nbInscrits;
    private $moisComplet;
    private $dateComplete;

    public function __construct($evt, $typeConfig, $dateEvt, $estPasse, $nbInscrits, $moisComplet, $dateComplete)
    {
        $this->evt = $evt;
        $this->typeConfig = $typeConfig;
        $this->dateEvt = $dateEvt;
        $this->estPasse = $estPasse;
        $this->nbInscrits = $nbInscrits;
        $this->moisComplet = $moisComplet;
        $this->dateComplete = $dateComplete;
    }

    public function render(): void
    {
?>
        <div class="relative bg-gradient-to-r <?= $this->typeConfig['gradient'] ?> text-white py-16">
            <div class="absolute inset-0 bg-black/20"></div>
            <div class="container mx-auto px-4 relative z-10">
                <a href="<?= Router::url('/evenements') ?>" class="inline-flex items-center gap-2 text-sm opacity-80 hover:opacity-100 transition mb-6">
                    <i class="fas fa-arrow-left"></i> Retour aux événements
                </a>
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                    <div class="max-w-3xl">
                        <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-medium mb-4">
                            <i class="fas <?= $this->typeConfig['icon'] ?>"></i>
                            <?= $this->typeConfig['label'] ?>
                            <?php if ($this->estPasse): ?>
                                <span class="bg-gray-800/50 px-2 py-0.5 rounded text-xs">Passé</span>
                            <?php endif; ?>
                        </span>
                        <h1 class="text-4xl lg:text-5xl font-bold font-serif mb-4"><?= $this->e($this->evt['titre']) ?></h1>
                        <p class="text-lg opacity-90 mb-6"><?= $this->e($this->evt['description'] ?? '') ?></p>
                        <div class="flex flex-wrap gap-6 text-sm">
                            <div class="flex items-center gap-2"><i class="fas fa-calendar-alt"></i><span><?= $this->dateComplete ?></span></div>
                            <div class="flex items-center gap-2"><i class="fas fa-clock"></i><span><?= date('H:i', $this->dateEvt) ?></span></div>
                            <div class="flex items-center gap-2"><i class="fas fa-users"></i><span><?= $this->nbInscrits ?> inscrit<?= $this->nbInscrits > 1 ? 's' : '' ?></span></div>
                        </div>
                    </div>
                    <div class="bg-white text-gray-900 rounded-xl p-6 shadow-xl text-center min-w-[150px]">
                        <div class="text-5xl font-bold text-primary"><?= date('d', $this->dateEvt) ?></div>
                        <div class="text-lg font-medium"><?= $this->moisComplet ?></div>
                        <div class="text-gray-500"><?= date('Y', $this->dateEvt) ?></div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
