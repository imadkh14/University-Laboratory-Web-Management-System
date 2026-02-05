<?php
class MiniEventCard extends Component
{
    private $evt;
    private $typeConfig;
    private $dateEvt;
    private $moisCourt;

    public function __construct($evt, $typeConfig, $dateEvt, $moisCourt)
    {
        $this->evt = $evt;
        $this->typeConfig = $typeConfig;
        $this->dateEvt = $dateEvt;
        $this->moisCourt = $moisCourt;
    }

    public function render(): void
    {
?>
        <a href="<?= Router::url('/evenements/' . $this->evt['id']) ?>" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 hover:shadow-md transition group block">
            <div class="flex gap-4">
                <div class="bg-gradient-to-r <?= $this->typeConfig['gradient'] ?> text-white rounded-lg p-3 text-center min-w-[60px]">
                    <div class="text-xl font-bold"><?= date('d', $this->dateEvt) ?></div>
                    <div class="text-xs"><?= $this->moisCourt ?></div>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-gray-900 group-hover:text-primary transition line-clamp-2 text-sm"><?= $this->e($this->evt['titre']) ?></h4>
                    <p class="text-xs text-gray-500 mt-1"><i class="fas <?= $this->typeConfig['icon'] ?> mr-1"></i><?= $this->typeConfig['label'] ?></p>
                </div>
            </div>
        </a>
<?php
    }
}
