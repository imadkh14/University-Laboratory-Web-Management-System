<?php
require_once __DIR__ . '/Component.php';

class ActualiteFormFields extends Component
{
    private array $actu;

    public function __construct(array $actu = [])
    {
        $this->actu = $actu;
    }

    public function render(): void
    {
?>
        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                Titre <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-heading"></i>
                </div>
                <input type="text" name="titre" required
                    value="<?= $this->e($this->actu['titre'] ?? '') ?>"
                    placeholder="Titre de l'actualité..."
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                Type <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-tag"></i>
                </div>
                <select name="type" required
                    class="w-full pl-10 pr-8 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 appearance-none">
                    <?php
                    $types = [
                        'publication' => 'Publication',
                        'evenement'   => 'Événement',
                        'projet'      => 'Projet'
                    ];
                    foreach ($types as $val => $label): ?>
                        <option value="<?= $val ?>" <?= ($this->actu['type'] ?? '') == $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Description courte</label>
            <textarea name="description" rows="2"
                placeholder="Un court résumé pour les listes..."
                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"><?= $this->e($this->actu['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Contenu détaillé</label>
            <textarea name="contenu" rows="6"
                placeholder="Développez votre article ici..."
                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"><?= $this->e($this->actu['contenu'] ?? '') ?></textarea>
        </div>

        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Image d'illustration</label>
            <?php if (!empty($this->actu['url_image'])): ?>
                <div class="mb-3">
                    <img src="<?= $this->asset($this->actu['url_image']) ?>" class="h-24 w-auto rounded border p-1 bg-white">
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*"
                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        </div>

        <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg border border-gray-200 mb-6">
            <input type="checkbox" name="diaporama" id="diaporama" value="1"
                <?= ($this->actu['diaporama'] ?? false) ? 'checked' : '' ?>
                class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
            <label for="diaporama" class="text-sm font-medium text-gray-700 cursor-pointer">
                Afficher dans le diaporama (Page d'accueil)
            </label>
        </div>
<?php
    }
}
