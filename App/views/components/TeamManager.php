<?php
class TeamManager extends Component
{
    private int $projetId;
    private int $chefId;
    private array $membres;
    private array $utilisateursDispos;

    public function __construct(int $projetId, int $chefId, array $membres, array $utilisateursDispos)
    {
        $this->projetId = $projetId;
        $this->chefId = $chefId;
        $this->membres = $membres;
        $this->utilisateursDispos = $utilisateursDispos;
    }

    public function render(): void
    {
?>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-xl font-bold text-gray-800 mb-6 font-serif border-b pb-4 flex items-center gap-2">
                <i class="fas fa-users text-secondary"></i> Équipe du projet
            </h3>

            <ul class="space-y-4 mb-6">
                <?php foreach ($this->membres as $m): ?>
                    <li class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-100">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-secondary font-bold shadow-sm">
                            <?= strtoupper(substr($m['prenom'], 0, 1) . substr($m['nom'], 0, 1)) ?>
                        </div>
                        <div class="flex-grow">
                            <p class="text-sm font-bold text-gray-800"><?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></p>
                            <p class="text-[10px] font-bold text-gray-400 uppercase"><?= $m['grade'] ?></p>
                        </div>
                        <?php if ($m['id'] != $this->chefId): ?>
                            <form action="" method="POST">
                                <input type="hidden" name="remove_member_id" value="<?= $m['id'] ?>">
                                <button type="submit" class="text-gray-400 hover:text-red-500"><i class="fas fa-times"></i></button>
                            </form>
                        <?php else: ?>
                            <span class="text-[10px] font-bold bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Chef</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <form action="" method="POST" class="flex gap-2 border-t pt-4">
                <input type="hidden" name="add_member" value="1">
                <select name="new_member_id" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                    <option value="">Ajouter un membre...</option>
                    <?php foreach ($this->utilisateursDispos as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="bg-green-600 text-white px-3 rounded-lg"><i class="fas fa-plus"></i></button>
            </form>
        </div>
<?php
    }
}
