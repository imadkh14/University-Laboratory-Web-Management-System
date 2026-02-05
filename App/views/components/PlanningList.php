<?php
require_once __DIR__ . '/Component.php';

class PlanningList extends Component
{
    private array $planning;

    public function __construct(array $planning)
    {
        $this->planning = $planning;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2 border-b pb-4">
                <i class="far fa-clock text-gray-500"></i> Prochaines occupations
            </h2>

            <?php if (empty($this->planning)): ?>
                <div class="text-center py-8 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                    <p class="text-gray-500 font-medium">Aucune réservation prévue.</p>
                    <p class="text-xs text-gray-400 mt-1">L'équipement est libre pour les prochains jours.</p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($this->planning as $res): ?>
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-100 hover:border-gray-300 transition">
                            <div class="bg-white p-2 rounded border border-gray-200 text-center min-w-[60px] shadow-sm">
                                <div class="text-[10px] text-gray-500 uppercase font-bold"><?= date('M', strtotime($res['debut'])) ?></div>
                                <div class="text-xl font-bold text-gray-800 leading-none"><?= date('d', strtotime($res['debut'])) ?></div>
                            </div>

                            <div class="ml-4 flex-grow">
                                <div class="text-sm font-bold text-gray-800 flex items-center gap-2">
                                    <?= date('H:i', strtotime($res['debut'])) ?> <i class="fas fa-arrow-right text-[10px] text-gray-400"></i> <?= date('H:i', strtotime($res['fin'])) ?>
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    <i class="fas fa-user-circle mr-1"></i>
                                    Réservé par <?= $this->e($res['utilisateur_prenom'] . ' ' . $res['utilisateur_nom']) ?>
                                </div>
                            </div>

                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-orange-100 text-orange-700 rounded border border-orange-200">
                                Occupé
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
<?php
    }
}
