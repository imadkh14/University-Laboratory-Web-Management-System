<?php
require_once __DIR__ . '/Component.php';

class ProfileFormFields extends Component
{
    private array $user;

    public function __construct(array $user)
    {
        $this->user = $user;
    }

    public function render(): void
    {
        $u = $this->user;
?>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2 border-b border-gray-400 pb-4">
                <i class="far fa-id-card text-secondary"></i> Informations Personnelles
            </h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Adresse Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                        <input type="email" name="email" value="<?= htmlspecialchars($u['email'] ?? '') ?>"
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Domaine de recherche</label>
                    <div class="relative">
                        <i class="fas fa-flask absolute left-3 top-3 text-gray-400"></i>
                        <input type="text" name="domaine" value="<?= htmlspecialchars($u['domaine_recherche'] ?? '') ?>"
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Biographie</label>
                    <div class="relative">
                        <i class="fas fa-pen absolute left-3 top-3 text-gray-400"></i>
                        <textarea name="biographie" rows="6"
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary text-sm leading-relaxed"><?= htmlspecialchars($u['biographie'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100">
                    <label class="block text-sm font-bold text-gray-700 mb-4">Ajouter un document</label>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <input type="text" name="titre_doc" placeholder="Titre (ex: CV 2024)" class="px-3 py-2 border border-gray-300 rounded text-sm">
                            <select name="type_doc" class="px-3 py-2 border border-gray-300 rounded text-sm">
                                <option value="cv">CV</option>
                                <option value="diplome">Diplôme</option>
                                <option value="certificat">Certificat</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="relative">
                            <input type="file" name="document" id="doc_upload" class="hidden" onchange="updateFileName(this)">
                            <label for="doc_upload" id="upload-label" class="flex items-center justify-center w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-white transition group bg-gray-50">
                                <i id="upload-icon" class="fas fa-cloud-upload-alt text-gray-400 mr-2 group-hover:text-secondary text-xl"></i>
                                <span class="text-sm text-gray-500 group-hover:text-secondary font-medium" id="file-name">Choisir un fichier</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end gap-4">
                    <a href="../dashboard" class="px-6 py-2 border border-gray-300 rounded-lg text-sm font-bold text-gray-600 hover:bg-gray-50 transition">Annuler</a>
                    <button type="submit" class="bg-secondary text-white px-8 py-2 rounded-lg text-sm font-bold hover:bg-primary transition shadow-md flex items-center gap-2">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </div>
        </div>
<?php
    }
}
