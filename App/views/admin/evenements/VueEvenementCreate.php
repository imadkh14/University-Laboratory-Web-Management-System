<?php
require_once __DIR__ . '/../../VueGenerale.php';

class VueEvenementCreate extends VueGenerale
{
    protected function afficher_corps()
    {
        $types = ['conference', 'atelier', 'soutenance', 'seminaire'];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">

                <!-- En-tête -->
                <div class="text-center mb-10">
                    <span class="inline-block bg-blue-100 rounded-full px-3 py-1 text-xs font-semibold text-blue-800 mb-2">
                        Administration
                    </span>
                    <h1 class="text-4xl font-bold font-serif text-primary mb-3">Nouvel Événement</h1>
                    <p class="text-gray-600 max-w-2xl mx-auto text-sm mb-6">
                        Planifiez un nouvel événement pour le laboratoire.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-center mb-6 border-b pb-4">
                        <h3 class="text-xl font-bold text-gray-800 font-serif flex items-center gap-2">
                            <i class="far fa-calendar-plus text-secondary"></i> Informations
                        </h3>
                        <a href="/LabApp/admin/evenements" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>

                    <form action="/LabApp/admin/evenements/store" method="POST" class="space-y-6">

                        <!-- Titre -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Titre de l'événement <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-heading"></i>
                                </div>
                                <input type="text" name="titre" required
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition"
                                    placeholder="Ex: Conférence sur l'IA">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Type -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Type <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <select name="type" required
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none cursor-pointer">
                                        <?php foreach ($types as $type): ?>
                                            <option value="<?= htmlspecialchars($type) ?>"><?= ucfirst(htmlspecialchars($type)) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Date -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Date et Heure <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="far fa-clock"></i>
                                    </div>
                                    <input type="datetime-local" name="date_evenement" required
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition">
                                </div>
                            </div>
                        </div>

                        <!-- Visibilité -->
                        <div>
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="checkbox" name="est_public" value="1" checked
                                    class="form-checkbox h-5 w-5 text-secondary rounded border-gray-300 focus:ring-secondary transition">
                                <span class="text-sm font-medium text-gray-700">Événement public (visible par tous)</span>
                            </label>
                        </div>

                        <!-- Description courte -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Description courte</label>
                            <textarea name="description" rows="3"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition"
                                placeholder="Résumé de l'événement..."></textarea>
                        </div>

                        <!-- Contenu détaillé -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Contenu détaillé</label>
                            <textarea name="contenu" rows="6"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition"
                                placeholder="Détails complets, programme, intervenants..."></textarea>
                        </div>

                        <div class="text-right pt-4 border-t border-gray-100">
                            <button type="submit" class="inline-flex items-center bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md transform hover:-translate-y-0.5">
                                <i class="fas fa-save mr-2"></i>
                                <span>Créer l'événement</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
