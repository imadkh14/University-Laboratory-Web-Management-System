<?php
require_once __DIR__ . '/../../VueGenerale.php';

class VueMaintenanceCreate extends VueGenerale
{
    protected function afficher_corps()
    {
        $eq = $this->data['equipement'];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-2xl">

                <!-- En-tête -->
                <div class="text-center mb-10">
                    <span class="inline-block bg-orange-100 rounded-full px-3 py-1 text-xs font-semibold text-orange-800 mb-2">
                        Maintenance
                    </span>
                    <h1 class="text-3xl font-bold font-serif text-gray-800 mb-3">Planifier une Maintenance</h1>
                    <p class="text-gray-600 max-w-xl mx-auto text-sm mb-6">
                        Programmez une période d'indisponibilité pour l'équipement <strong><?= htmlspecialchars($eq['nom']) ?></strong>.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-center mb-6 border-b pb-4">
                        <h3 class="text-lg font-bold text-gray-800 font-serif flex items-center gap-2">
                            <i class="fas fa-tools text-orange-500"></i> Détails de l'intervention
                        </h3>
                        <a href="/LabApp/admin/equipements" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>

                    <form action="/LabApp/admin/equipements/<?= $eq['id'] ?>/maintenance/store" method="POST" class="space-y-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Date Début -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Début <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                    <input type="datetime-local" name="debut" required
                                        value="<?= date('Y-m-d\TH:i') ?>"
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:bg-white transition">
                                </div>
                            </div>

                            <!-- Date Fin -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Fin estimée <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <input type="datetime-local" name="fin" required
                                        value="<?= date('Y-m-d\TH:i', strtotime('+1 hour')) ?>"
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:bg-white transition">
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Description / Motif</label>
                            <div class="relative">
                                <div class="absolute top-3 left-3 flex items-start pointer-events-none text-gray-400">
                                    <i class="fas fa-align-left"></i>
                                </div>
                                <textarea name="description" rows="4"
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:bg-white transition resize-none"
                                    placeholder="Ex: Remplacement disque dur, Nettoyage capteurs..."></textarea>
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-xs text-blue-800 flex gap-3">
                            <i class="fas fa-info-circle text-lg"></i>
                            <p>L'équipement passera automatiquement en statut <strong>Maintenance</strong> durant cette période et ne pourra pas être réservé.</p>
                        </div>

                        <div class="text-right pt-4 border-t border-gray-100">
                            <button type="submit" class="inline-flex items-center bg-orange-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-orange-700 transition shadow-md transform hover:-translate-y-0.5">
                                <i class="fas fa-check mr-2"></i>
                                <span>Planifier la maintenance</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
