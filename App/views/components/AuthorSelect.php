<?php
require_once __DIR__ . '/Component.php';

class AuthorSelect extends Component
{
    private array $users;
    private array $selectedIds;

    public function __construct(array $users, $selectedIds = [])
    {
        $this->users = $users;
        $this->selectedIds = is_array($selectedIds) ? $selectedIds : [$selectedIds];
    }

    public function render(): void
    {
?>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                Auteurs (Co-auteurs)
            </label>
            <div class="relative">
                <div class="absolute top-3 left-3 flex items-start text-gray-400">
                    <i class="fas fa-users"></i>
                </div>

                <select name="auteurs[]" multiple
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition h-48">

                    <?php foreach ($this->users as $u): ?>
                        <?php
                        $isSelected = in_array($u['id'], $this->selectedIds);
                        ?>
                        <option value="<?= $u['id'] ?>" <?= $isSelected ? 'selected' : '' ?>>
                            <?= $this->e($u['nom'] . ' ' . $u['prenom']) ?>
                            <?= $isSelected ? ' (Sélectionné)' : '' ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <p class="text-[10px] text-gray-400 mt-1 ml-1 flex items-center gap-1">
                    <i class="fas fa-info-circle"></i>
                    <span>Maintenez <strong>Ctrl</strong> (Win) ou <strong>Cmd</strong> (Mac) pour modifier la sélection.</span>
                </p>
            </div>
        </div>
<?php
    }
}
