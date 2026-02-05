<?php
require_once __DIR__ . '/Component.php';

class ProjectPartnersSelect extends Component
{
    private array $partenaires;

    public function __construct(array $partenaires = [])
    {
        $this->partenaires = $partenaires;
    }

    public function render(): void
    {
?>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                Partenaires
            </label>
            <div class="relative">
                <div class="absolute top-3 left-3 flex items-start pointer-events-none text-gray-400">
                    <i class="fas fa-handshake"></i>
                </div>
                <select name="partenaires[]" multiple
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition h-32">
                    <?php foreach ($this->partenaires as $part): ?>
                        <option value="<?= $part['id'] ?>">
                            <?= $this->e($part['nom']) ?> (<?= $this->e($part['type']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-500 mt-1">Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs partenaires.</p>

                <div class="mt-4 pt-4 border-t border-gray-200">
                    <details class="group">
                        <summary class="text-xs font-bold text-secondary hover:text-primary cursor-pointer flex items-center gap-1 mb-2 list-none">
                            <i class="fas fa-plus-circle"></i> Ou ajouter un nouveau partenaire
                        </summary>

                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 space-y-3 mt-2">
                            <p class="text-xs text-gray-500 mb-2">Ce partenaire sera créé et ajouté automatiquement au projet.</p>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div class="md:col-span-2 relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <input type="text" name="new_part_nom" placeholder="Nom du partenaire"
                                        class="w-full pl-10 pr-3 py-3 bg-white border border-gray-200 rounded text-sm focus:ring-1 focus:ring-secondary">
                                </div>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <select name="new_part_type" class="w-full pl-10 pr-8 py-3 bg-white border border-gray-200 rounded text-sm focus:ring-1 focus:ring-secondary appearance-none">
                                        <option value="universite">Université</option>
                                        <option value="entreprise">Entreprise</option>
                                        <option value="organisme">Organisme</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    <input type="file" name="new_part_logo" accept="image/*"
                                        class="w-full pl-10 pr-3 py-3 bg-white border border-gray-200 rounded text-sm focus:ring-1 focus:ring-secondary file:mr-4 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20">
                                </div>
                                <p class="text-[10px] text-gray-400 mt-1 ml-1">Logo du partenaire (optionnel)</p>
                            </div>
                        </div>
                    </details>
                </div>
            </div>
        </div>
<?php
    }
}
