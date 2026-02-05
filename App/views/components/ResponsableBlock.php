<?php
require_once __DIR__ . '/Component.php';

class ResponsableBlock extends Component
{
    private bool $isAdmin;
    private array $listeResponsables;

    public function __construct(bool $isAdmin, array $listeResponsables = [])
    {
        $this->isAdmin = $isAdmin;
        $this->listeResponsables = $listeResponsables;
    }

    public function render(): void
    {
        if ($this->isAdmin): ?>
            <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                <label class="block text-xs font-bold text-blue-800 uppercase mb-3">
                    <i class="fas fa-user-tie mr-1"></i> Affecter un Responsable Scientifique
                </label>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-blue-400">
                        <i class="fas fa-search"></i>
                    </div>
                    <select name="responsable_id" class="w-full pl-10 pr-8 py-3 bg-white border border-blue-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 appearance-none">
                        <?php foreach ($this->listeResponsables as $resp): ?>
                            <option value="<?= $resp['id'] ?>">
                                <?= $this->e($resp['nom'] . ' ' . $resp['prenom']) ?>
                                (<?= $this->e($resp['grade'] ?? 'N/A') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-blue-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>

                <p class="text-xs text-blue-600 mt-3 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>En tant qu'administrateur, ce projet sera créé avec le statut <strong class="uppercase">En cours</strong> (validé d'office).</span>
                </p>
            </div>

        <?php else: ?>
            <div class="bg-green-100 p-5 rounded-xl border border-green-200 flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-green-200 flex items-center justify-center text-green-600 flex-shrink-0">
                    <i class="fas fa-info text-lg"></i>
                </div>
                <div class="text-sm text-green-800 leading-relaxed pt-1">
                    <p class="font-bold mb-1">Information importante</p>
                    <p>Vous serez désigné comme <strong>Responsable Scientifique</strong> de ce projet.</p>
                    <p class="mt-1">Le statut initial sera <span class="bg-green-200 text-red-900 px-1.5 py-0.5 rounded text-xs font-bold uppercase tracking-wide">En attente</span> de validation par l'administration.</p>
                </div>
            </div>
<?php endif;
    }
}
