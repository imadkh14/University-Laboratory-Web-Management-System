<?php
require_once __DIR__ . '/Component.php';

class ReservationForm extends Component
{
    private array $eq;
    private bool $isLogged;

    public function __construct(array $eq, bool $isLogged)
    {
        $this->eq = $eq;
        $this->isLogged = $isLogged;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2 border-b pb-4">
                <i class="far fa-calendar-plus text-secondary"></i> Réserver un créneau
            </h2>

            <?php if ($this->eq['etat'] === 'maintenance'): ?>
                <div class="bg-yellow-50 text-yellow-800 p-6 rounded-lg text-center border border-yellow-100">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3 text-yellow-600">
                        <i class="fas fa-tools text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-1">Maintenance en cours</h3>
                    <p class="text-sm">Cet équipement est indisponible pour le moment.</p>
                </div>

            <?php elseif (!$this->isLogged): ?>
                <div class="bg-gray-50 text-gray-600 p-8 rounded-lg text-center border border-gray-200">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400 shadow-sm">
                        <i class="fas fa-lock text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-2">Authentification requise</h3>
                    <a href="../login" class="inline-flex items-center bg-secondary text-white px-6 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
                    </a>
                </div>

            <?php else: ?>
                <form action="" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Début</label>
                            <div class="flex gap-2">
                                <input type="date" name="date_debut" required min="<?= date('Y-m-d') ?>" class="w-full pl-3 pr-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <input type="time" name="heure_debut" required class="w-32 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Fin</label>
                            <div class="flex gap-2">
                                <input type="date" name="date_fin" required min="<?= date('Y-m-d') ?>" class="w-full pl-3 pr-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <input type="time" name="heure_fin" required class="w-32 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end pt-4 border-t border-gray-50 mt-4">
                        <button type="submit" class="bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md transform active:scale-95">
                            <i class="fas fa-check-circle mr-2"></i> Confirmer la réservation
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
<?php
    }
}
