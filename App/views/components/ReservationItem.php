<?php
require_once __DIR__ . '/Component.php';

class ReservationItem extends Component
{
    private array $res;

    public function __construct(array $reservation)
    {
        $this->res = $reservation;
    }

    public function render(): void
    {
        $date = strtotime($this->res['debut']);
        $mois = date('M', $date);
        $jour = date('d', $date);
        $heureDebut = date('H:i', $date);
        $heureFin = date('H:i', strtotime($this->res['fin']));
?>
        <div class="flex items-start gap-4 relative z-10 mb-4 last:mb-0">
            <div class="flex-shrink-0 w-10 h-10 bg-white border-2 border-orange-200 text-orange-500 rounded-full flex flex-col items-center justify-center shadow-sm leading-none">
                <span class="text-[9px] font-bold uppercase"><?= $mois ?></span>
                <span class="text-sm font-bold"><?= $jour ?></span>
            </div>

            <div class="flex-grow bg-slate-50 hover:bg-orange-50 transition rounded-lg p-3 border border-slate-100 group">
                <p class="text-sm font-bold text-slate-800 group-hover:text-orange-700 transition truncate">
                    <?= $this->e($this->res['equipement_nom']) ?>
                </p>
                <div class="flex justify-between items-center mt-1">
                    <p class="text-xs text-slate-500">
                        <?= $heureDebut ?> - <?= $heureFin ?>
                    </p>
                    <span class="text-[9px] px-1.5 py-0.5 bg-white border border-slate-200 text-slate-500 rounded uppercase font-bold">
                        <?= $this->e($this->res['statut']) ?>
                    </span>
                </div>
            </div>
        </div>
<?php
    }
}
