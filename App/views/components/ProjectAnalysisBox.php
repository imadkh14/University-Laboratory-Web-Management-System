<?php
require_once __DIR__ . '/Component.php';

class ProjectAnalysisBox extends Component
{
    private string $title;
    private string $icon;
    private array $items;
    private string $type;

    public function __construct(string $title, string $icon, array $items, string $type)
    {
        $this->title = $title;
        $this->icon = $icon;
        $this->items = $items;
        $this->type = $type;
    }

    public function render(): void
    {
?>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 flex items-center gap-2">
                <i class="fas <?= $this->icon ?> text-secondary"></i> <?= $this->title ?>
            </h3>
            <div class="space-y-3">
                <?php if (empty($this->items)): ?>
                    <p class="text-sm text-gray-400 italic">Aucune donnée</p>
                <?php else: ?>
                    <?= $this->renderContent() ?>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    private function renderContent()
    {
        if ($this->type === 'theme') {
            foreach (array_slice($this->items, 0, 4) as $t) { ?>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-700 truncate w-2/3"><?= htmlspecialchars($t['theme']) ?></span>
                    <span class="font-bold text-secondary"><?= $t['total'] ?></span>
                </div>
            <?php }
        } elseif ($this->type === 'annee') { ?>
            <div class="grid grid-cols-5 gap-2">
                <?php foreach (array_slice($this->items, 0, 5) as $a) { ?>
                    <div class="text-center p-3 bg-gray-50 rounded-lg border border-gray-100 hover:border-secondary hover:bg-secondary/5 transition">
                        <div class="text-2xl font-bold text-secondary"><?= $a['total'] ?></div>
                        <div class="text-xs text-gray-500 font-medium mt-1"><?= $a['annee'] ?></div>
                    </div>
                <?php } ?>
            </div>
            <?php } elseif ($this->type === 'responsable') {
            foreach (array_slice($this->items, 0, 3) as $r) { ?>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 text-xs font-bold">
                        <?= strtoupper(substr($r['nom'] ?? '', 0, 1) . substr($r['prenom'] ?? '', 0, 1)) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate"><?= htmlspecialchars($r['nom'] . ' ' . $r['prenom']) ?></p>
                        <p class="text-xs text-gray-500"><?= $r['total'] ?> projet(s)</p>
                    </div>
                </div>
<?php }
        }
    }
}
