<?php
require_once __DIR__ . '/Component.php';

class EquipeFormFields extends Component
{
    private array $equipe;
    private array $users;

    public function __construct(array $equipe = [], array $users = [])
    {
        $this->equipe = $equipe;
        $this->users = $users;
    }

    public function render(): void
    {
        // On définit une date par défaut pour la création
        $date_defaut = $this->equipe['date_creation'] ?? date('Y-m-d');
?>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                Nom de l'équipe <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-signature"></i>
                </div>
                <input type="text" name="nom" required
                    value="<?= $this->e($this->equipe['nom'] ?? '') ?>"
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition"
                    placeholder="Ex: Laboratoire d'Intelligence Artificielle">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Description</label>
            <div class="relative">
                <div class="absolute top-3 left-3 text-gray-400">
                    <i class="fas fa-align-left"></i>
                </div>
                <textarea name="description" rows="4"
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition"
                    placeholder="Décrivez les objectifs..."><?= $this->e($this->equipe['description'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-6 rounded-xl border border-gray-200">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Date de création</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <input type="date" name="date_creation" value="<?= $date_defaut ?>"
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Chef d'équipe</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <select name="chef_id" class="w-full pl-10 pr-8 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary appearance-none cursor-pointer">
                        <option value="">-- Sélectionner un chef --</option>
                        <?php foreach ($this->users as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= ($this->equipe['chef_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                <?= $this->e($u['nom'] . ' ' . $u['prenom']) ?>
                                <?= !empty($u['grade']) ? '(' . $this->e($u['grade']) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 mt-1 ml-1">Le chef aura les droits de gestion sur l'équipe.</p>
            </div>
        </div>
<?php
    }
}
