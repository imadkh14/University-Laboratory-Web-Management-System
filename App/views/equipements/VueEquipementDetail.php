<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EquipementHeader.php';
require_once __DIR__ . '/../components/ReservationForm.php';
require_once __DIR__ . '/../components/PlanningList.php';
require_once __DIR__ . '/../components/EquipementStats.php';
require_once __DIR__ . '/../components/HistoryTimeline.php';

class VueEquipementDetail extends VueGenerale
{
    protected function afficher_corps()
    {
        $d = $this->data; 
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php (new EquipementHeader($d['equipement']))->render(); ?>

                <?php if (!empty($d['message'])): ?>
                    <div class="mb-8 p-4 rounded-lg border-l-4 shadow-sm flex items-start gap-3 <?= $d['messageType'] === 'success' ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700' ?>">
                        <i class="fas <?= $d['messageType'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mt-1 text-xl"></i>
                        <div>
                            <span class="font-bold block"><?= $d['messageType'] === 'success' ? 'Succès' : 'Attention' ?></span>
                            <?= htmlspecialchars($d['message']) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-8">
                        <?php (new ReservationForm($d['equipement'], $d['is_logged'] ?? false))->render(); ?>
                        <?php (new PlanningList($d['planning']))->render(); ?>
                    </div>

                    <aside class="space-y-8">
                        <?php (new EquipementStats($d['stats']))->render(); ?>
                        <?php (new HistoryTimeline($d['historique']))->render(); ?>
                    </aside>
                </div>

            </div>
        </div>
<?php
    }
}
