<?php
require_once __DIR__ . '/Component.php';

class EquipeMemberManagement extends Component
{
    private array $equipe;
    private array $membres;
    private array $usersSansEquipe;

    public function __construct(array $equipe, array $membres, array $usersSansEquipe)
    {
        $this->equipe = $equipe;
        $this->membres = $membres;
        $this->usersSansEquipe = $usersSansEquipe;
    }

    public function render(): void
    {
        // On ne gère les membres que si l'équipe existe (mode Edit)
        if (empty($this->equipe['id'])) return;
?>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 h-full flex flex-col">
            <h3 class="text-xl font-bold text-gray-800 mb-6 font-serif border-b pb-4 flex items-center gap-2">
                <i class="fas fa-user-friends text-secondary"></i> Membres
            </h3>

            <?php if (empty($this->membres)): ?>
                <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 mb-6">
                    <i class="fas fa-users text-gray-300 text-3xl mb-2"></i>
                    <p class="text-gray-500 text-sm">Aucun membre dans cette équipe.</p>
                </div>
            <?php else: ?>
                <ul class="space-y-3 mb-6 flex-grow max-h-80 overflow-y-auto">
                    <?php foreach ($this->membres as $m): ?>
                        <li class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 bg-gray-50 hover:bg-white hover:shadow-sm transition group">
                            <div class="w-10 h-10 flex-shrink-0 rounded-full bg-white border border-gray-200 flex items-center justify-center overflow-hidden text-secondary font-bold text-sm">
                                <?php if (!empty($m['url_photo'])): ?>
                                    <img src="/LabApp/public/<?= htmlspecialchars($m['url_photo']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <?= strtoupper(substr($m['prenom'] ?? '', 0, 1) . substr($m['nom'] ?? '', 0, 1)) ?>
                                <?php endif; ?>
                            </div>

                            <div class="flex-grow min-w-0">
                                <p class="font-medium text-gray-800 text-sm truncate"><?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></p>
                                <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($m['grade'] ?? 'Membre') ?></p>
                            </div>

                            <?php if (($this->equipe['chef_id'] ?? 0) == $m['id']): ?>
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-[10px] font-bold uppercase rounded border border-yellow-200">Chef</span>
                            <?php else: ?>
                                <form action="" method="POST" onsubmit="return confirm('Retirer ce membre ?');" class="m-0">
                                    <input type="hidden" name="action_membre" value="remove">
                                    <input type="hidden" name="membre_id" value="<?= $m['id'] ?>">
                                    <button type="submit" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-red-500 transition p-1">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="pt-6 border-t border-gray-100 mt-auto">
                <form action="" method="POST">
                    <input type="hidden" name="action_membre" value="add">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Ajouter un membre</label>
                    <div class="flex gap-2">
                        <select name="membre_id" class="w-full py-2.5 pl-3 pr-8 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary appearance-none">
                            <option value="">-- Choisir --</option>
                            <?php foreach ($this->usersSansEquipe as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="bg-green-600 text-white w-10 flex-shrink-0 rounded-lg hover:bg-green-700 transition flex items-center justify-center shadow-sm">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
<?php
    }
}
