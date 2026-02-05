<?php
require_once __DIR__ . '/Component.php';

class EquipementStats extends Component
{
    private array $stats;

    public function __construct(array $stats)
    {
        $this->stats = $stats;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4 uppercase text-xs tracking-wider border-b pb-2">Statistiques</h3>

            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 bg-blue-50 rounded-xl text-center border border-blue-100">
                    <div class="font-serif text-2xl font-bold text-blue-700"><?= $this->stats['nb_reservations'] ?? 0 ?></div>
                    <div class="text-[10px] uppercase text-blue-400 font-bold mt-1">Confirmées</div>
                </div>
                <div class="p-4 bg-purple-50 rounded-xl text-center border border-purple-100">
                    <div class="font-serif text-2xl font-bold text-purple-700"><?= $this->stats['heures_totales'] ?? 0 ?>h</div>
                    <div class="text-[10px] uppercase text-purple-400 font-bold mt-1">Utilisation</div>
                </div>
                <div class="p-4 bg-yellow-50 rounded-xl text-center border border-yellow-100">
                    <div class="font-serif text-2xl font-bold text-yellow-700"><?= $this->stats['nb_attente'] ?? 0 ?></div>
                    <div class="text-[10px] uppercase text-yellow-400 font-bold mt-1">En attente</div>
                </div>
                <div class="p-4 bg-red-50 rounded-xl text-center border border-red-100">
                    <div class="font-serif text-2xl font-bold text-red-700"><?= $this->stats['nb_annule'] ?? 0 ?></div>
                    <div class="text-[10px] uppercase text-red-400 font-bold mt-1">Annulées</div>
                </div>
            </div>
        </div>
<?php
    }
}
