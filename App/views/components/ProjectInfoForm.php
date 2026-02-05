<?php
class ProjectInfoForm extends Component
{
    private array $projet;
    private array $responsables;
    private bool $isAdmin;

    public function __construct(array $projet, array $responsables, bool $isAdmin)
    {
        $this->projet = $projet;
        $this->responsables = $responsables;
        $this->isAdmin = $isAdmin;
    }

    public function render(): void
    {
        $p = $this->projet;
?>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-xl font-bold text-gray-800 mb-6 font-serif border-b pb-4 flex items-center gap-2">
                <i class="fas fa-edit text-secondary"></i> Informations Générales
            </h3>
            <form action="" method="POST" class="space-y-6">
                <input type="hidden" name="update_info" value="1">

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Titre du projet</label>
                    <input type="text" name="titre" value="<?= htmlspecialchars($p['titre']) ?>" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Thématique</label>
                        <input type="text" name="theme" value="<?= htmlspecialchars($p['theme'] ?? '') ?>"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Date de fin</label>
                        <input type="date" name="date_fin" value="<?= $p['date_fin'] ?>"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Description</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
                </div>

                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2 flex justify-between">
                        <span>Avancement</span>
                        <span class="text-secondary"><?= $p['avancement'] ?>%</span>
                    </label>
                    <input type="range" name="avancement" min="0" max="100" value="<?= $p['avancement'] ?>"
                        class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-secondary">
                </div>

                <div class="text-right">
                    <button type="submit" class="bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md">
                        Enregistrer <i class="fas fa-save ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
<?php
    }
}
