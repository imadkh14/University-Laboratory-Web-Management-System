<?php
require_once __DIR__ . '/Component.php';

class HistoryTimeline extends Component
{
    private array $historique;

    public function __construct(array $historique)
    {
        $this->historique = $historique;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4 uppercase text-xs tracking-wider border-b pb-2">Historique récent</h3>

            <?php if (empty($this->historique)): ?>
                <p class="text-xs text-gray-400 italic text-center py-4">Aucun historique disponible.</p>
            <?php else: ?>
                <ul class="relative border-l-2 border-gray-100 ml-2 space-y-6 pb-2">
                    <?php foreach (array_slice($this->historique, 0, 5) as $hist): ?>
                        <li class="ml-6 relative">
                            <div class="absolute -left-[31px] mt-1 w-3 h-3 bg-gray-300 rounded-full border-2 border-white ring-1 ring-gray-100"></div>

                            <p class="text-xs font-bold text-gray-500 mb-0.5">
                                <?= date('d/m/Y', strtotime($hist['debut'])) ?>
                            </p>
                            <p class="text-sm font-medium text-gray-800">
                                <?= $this->e($hist['utilisateur_prenom'] . ' ' . $hist['utilisateur_nom']) ?>
                            </p>
                            <p class="text-[10px] text-gray-400">
                                <?= date('H:i', strtotime($hist['debut'])) ?> - <?= date('H:i', strtotime($hist['fin'])) ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
<?php
    }
}
