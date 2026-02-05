<?php
require_once __DIR__ . '/Component.php';

class EquipementFormFields extends Component
{
    private array $eq;
    private array $categories = ['PC', 'Serveur', 'Robot', 'Imprimante', 'Salle', 'Capteur'];
    private array $etats = ['libre', 'reserve', 'maintenance'];

    public function __construct(array $eq = [])
    {
        $this->eq = $eq;
    }

    public function render(): void
    {
?>
        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                Nom de l'équipement <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-tag"></i>
                </div>
                <input type="text" name="nom" required
                    value="<?= $this->e($this->eq['nom'] ?? '') ?>"
                    placeholder="Ex: Robot Nao V6"
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2"> Catégorie <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <select name="categorie" required
                        class="w-full pl-10 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary appearance-none cursor-pointer">
                        <?php foreach ($this->categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= ($this->eq['categorie'] ?? '') === $cat ? 'selected' : '' ?>>
                                <?= $cat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Emplacement</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <input type="text" name="emplacement"
                        value="<?= $this->e($this->eq['emplacement'] ?? '') ?>"
                        placeholder="Ex: Salle B204"
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition">
                </div>
            </div>
        </div>

        <?php if (!empty($this->eq)): ?>
            <div class="mb-6">
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">État actuel</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <select name="etat"
                        class="w-full pl-10 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary appearance-none cursor-pointer">
                        <?php foreach ($this->etats as $etat): ?>
                            <option value="<?= $etat ?>" <?= ($this->eq['etat'] ?? '') === $etat ? 'selected' : '' ?>>
                                <?= ucfirst($etat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>
        <?php endif; ?>
<?php
    }
}
