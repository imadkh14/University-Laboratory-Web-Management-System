<?php

require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/ProjectStatCard.php';

class VueGestionEquipements extends VueGenerale
{
    private array $statCards = [];

    protected function afficher_corps()
    {
        $equipements = $this->data['equipements'] ?? [];
        $filters = $this->data['filters'] ?? [];
        $categories = $this->data['categories'] ?? [];
        $etats = ['libre', 'reserve', 'maintenance'];
        $stats = $this->data['stats'] ?? [];

        $reservations_attente = $this->data['reservations_attente'] ?? [];
        $historique = $this->data['historique'] ?? [];
        $nb_attente = count($reservations_attente);
        $showConflits = isset($_GET['tab']) && $_GET['tab'] === 'conflits';
        $showHistorique = isset($_GET['tab']) && $_GET['tab'] === 'historique';

        // Préparer les cartes de statistiques
        $this->statCards = [
            new ProjectStatCard('Total', $stats['total_equipements'] ?? 0, 'fa-desktop', 'blue'),
            new ProjectStatCard('Libres', $stats['nb_libre'] ?? 0, 'fa-check-circle', 'green'),
            new ProjectStatCard('Réservés', $stats['nb_reserve'] ?? 0, 'fa-calendar-check', 'orange'),
            new ProjectStatCard('Maintenance', $stats['nb_maintenance'] ?? 0, 'fa-tools', 'gray')
        ];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-7xl">

                <!-- En-tête -->
                <div class="text-center mb-10">
                    <span class="inline-block bg-blue-100 rounded-full px-3 py-1 text-xs font-semibold text-blue-800 mb-2">
                        Administration
                    </span>
                    <h1 class="text-4xl font-bold font-serif text-primary mb-3">Gestion des Équipements</h1>
                    <p class="text-gray-600 max-w-2xl mx-auto text-sm mb-6">
                        Gérez le parc matériel, les disponibilités et les maintenances.
                    </p>

                    <div class="flex justify-center gap-4">
                        <a href="/LabApp/admin" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 border border-transparent hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-arrow-left"></i> Tableau de bord
                        </a>
                        <?php
                        $pdfQuery = http_build_query(array_filter([
                            'categorie'    => $filters['categorie'] ?? '',
                            'date_debut'   => $_GET['date_debut'] ?? '',
                            'date_fin'     => $_GET['date_fin'] ?? ''
                        ], fn($v) => $v !== ''));
                        ?>
                        <a href="/LabApp/admin/equipements/rapport<?= $pdfQuery ? '?' . $pdfQuery : '' ?>"
                            class="bg-red-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-red-700 transition shadow-sm flex items-center gap-2"
                            target="_blank">
                            <i class="fas fa-file-pdf"></i> Rapport d'Utilisation
                        </a>
                        <a href="/LabApp/admin/equipements/create" class="bg-secondary text-white px-5 py-2 rounded-lg font-bold hover:bg-primary transition shadow-sm flex items-center gap-2">
                            <i class="fas fa-plus"></i> Ajouter un équipement
                        </a>
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <?php foreach ($this->statCards as $card) $card->render(); ?>
                </div>

                <!-- TABS NAVIGATION -->
                <div class="flex justify-center mb-8">
                    <div class="bg-white p-1 rounded-lg shadow-sm border border-gray-200 inline-flex">
                        <button onclick="switchTab('equipements')" id="btn-equipements" class="px-6 py-2 rounded-md text-sm font-bold transition <?= (!$showConflits && !$showHistorique) ? 'bg-gray-100 text-gray-800' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <i class="fas fa-list mr-2"></i> Liste des équipements
                        </button>
                        <button onclick="switchTab('conflits')" id="btn-conflits" class="px-6 py-2 rounded-md text-sm font-bold transition flex items-center gap-2 <?= $showConflits ? 'bg-red-50 text-red-700' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <i class="fas fa-exclamation-triangle"></i> Demandes & Conflits
                            <?php if ($nb_attente > 0): ?>
                                <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full"><?= $nb_attente ?></span>
                            <?php endif; ?>
                        </button>
                        <button onclick="switchTab('historique')" id="btn-historique" class="px-6 py-2 rounded-md text-sm font-bold transition flex items-center gap-2 <?= $showHistorique ? 'bg-blue-50 text-blue-700' : 'text-gray-500 hover:bg-gray-50' ?>">
                            <i class="fas fa-history"></i> Historique
                        </button>
                    </div>
                </div>

                <!-- CONTENU: LISTE ÉQUIPEMENTS -->
                <div id="tab-equipements" class="<?= ($showConflits || $showHistorique) ? 'hidden' : '' ?>">
                    <!-- Filtres -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8 z-30">
                        <form action="" method="GET" id="filterForm">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">

                                <!-- Recherche -->
                                <div class="lg:col-span-4">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Recherche</label>
                                    <div class="relative">
                                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                        <input type="text" name="q" value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                                            placeholder="Nom, emplacement..."
                                            class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-transparent transition"
                                            onchange="this.form.submit()">
                                    </div>
                                </div>

                                <!-- Catégorie -->
                                <div class="lg:col-span-3">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Catégorie</label>
                                    <select name="categorie" class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary cursor-pointer" onchange="this.form.submit()">
                                        <option value="">Toutes</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= htmlspecialchars($cat) ?>" <?= ($filters['categorie'] == $cat) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cat) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Statut -->
                                <div class="lg:col-span-3">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Statut</label>
                                    <select name="etat" class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary cursor-pointer" onchange="this.form.submit()">
                                        <option value="">Tous</option>
                                        <option value="libre" <?= ($filters['etat'] == 'libre') ? 'selected' : '' ?>>Libre</option>
                                        <option value="reserve" <?= ($filters['etat'] == 'reserve') ? 'selected' : '' ?>>Réservé</option>
                                        <option value="maintenance" <?= ($filters['etat'] == 'maintenance') ? 'selected' : '' ?>>Maintenance</option>
                                    </select>
                                </div>

                                <!-- Reset -->
                                <div class="lg:col-span-2 flex justify-end">
                                    <a href="/LabApp/admin/equipements" class="py-2 px-3 border border-gray-300 rounded-lg hover:bg-gray-100 text-gray-500 transition flex items-center justify-center w-full" title="Réinitialiser">
                                        <i class="fas fa-undo mr-2"></i> Reset
                                    </a>
                                </div>

                            </div>
                        </form>
                    </div>

                    <!-- Tableau -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-bold tracking-wider">
                                        <th class="px-6 py-4">Nom de l'équipement</th>
                                        <th class="px-6 py-4">Catégorie</th>
                                        <th class="px-6 py-4">Emplacement</th>
                                        <th class="px-6 py-4">Statut</th>
                                        <th class="px-6 py-4 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php if (empty($equipements)): ?>
                                        <tr>
                                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                                <i class="fas fa-box-open text-4xl mb-3 text-gray-300 block"></i>
                                                Aucun équipement trouvé.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($equipements as $eq): ?>
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-6 py-4">
                                                    <div class="font-bold text-gray-800"><?= htmlspecialchars($eq['nom']) ?></div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <?= htmlspecialchars($eq['categorie']) ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-600">
                                                    <i class="fas fa-map-marker-alt text-red-500 mr-1"></i>
                                                    <?= htmlspecialchars($eq['emplacement'] ?? 'Non spécifié') ?>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <?php
                                                    $statusClasses = [
                                                        'libre' => 'bg-green-100 text-green-800',
                                                        'reserve' => 'bg-yellow-100 text-yellow-800',
                                                        'maintenance' => 'bg-red-100 text-red-800'
                                                    ];
                                                    $statusLabels = [
                                                        'libre' => 'Libre',
                                                        'reserve' => 'Réservé',
                                                        'maintenance' => 'Maintenance'
                                                    ];
                                                    $cls = $statusClasses[$eq['etat']] ?? 'bg-gray-100 text-gray-800';
                                                    $lbl = $statusLabels[$eq['etat']] ?? ucfirst($eq['etat']);
                                                    ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $cls ?>">
                                                        <?= $lbl ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <!-- Edit -->
                                                        <a href="/LabApp/admin/equipements/<?= $eq['id'] ?>/edit" class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Modifier">
                                                            <i class="fas fa-pen"></i>
                                                        </a>

                                                        <!-- Maintenance Toggle -->
                                                        <form action="/LabApp/admin/equipements/<?= $eq['id'] ?>/maintenance" method="POST" class="inline">
                                                            <button type="submit" class="p-2 rounded-lg transition-colors <?= $eq['etat'] === 'maintenance' ? 'text-gray-400 hover:text-green-600 hover:bg-green-50' : 'text-gray-400 hover:text-orange-600 hover:bg-orange-50' ?>" title="<?= $eq['etat'] === 'maintenance' ? 'Sortir de maintenance' : 'Mettre en maintenance' ?>">
                                                                <i class="fas <?= $eq['etat'] === 'maintenance' ? 'fa-check-circle' : 'fa-tools' ?>"></i>
                                                            </button>
                                                        </form>

                                                        <!-- Delete -->
                                                        <form action="/LabApp/admin/equipements/<?= $eq['id'] ?>/delete" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet équipement ?');" class="inline">
                                                            <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Supprimer">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500 flex justify-between items-center">
                            <span>Affichage de <?= count($equipements) ?> équipement(s)</span>
                        </div>
                    </div>
                </div>

                <!-- CONTENU: CONFLITS & DEMANDES -->
                <div id="tab-conflits" class="<?= !$showConflits ? 'hidden' : '' ?>">
                    <div class="space-y-6">
                        <?php if (empty($reservations_attente)): ?>
                            <div class="bg-white p-12 rounded-xl shadow-sm text-center border border-dashed border-gray-300">
                                <div class="text-gray-300 mb-4 text-5xl"><i class="far fa-calendar-check"></i></div>
                                <h3 class="text-lg font-bold text-gray-700">Aucune demande en attente</h3>
                                <p class="text-gray-500">Toutes les réservations ont été traitées.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reservations_attente as $res): ?>
                                <?php $this->afficher_carte_conflit($res); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- CONTENU: HISTORIQUE -->
                <div id="tab-historique" class="<?= !$showHistorique ? 'hidden' : '' ?>">

                    <!-- Filtres Historique -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8">
                        <form action="" method="GET">
                            <input type="hidden" name="tab" value="historique">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">

                                <!-- Recherche -->
                                <div class="lg:col-span-4">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Recherche</label>
                                    <div class="relative">
                                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                        <input type="text" name="hist_search" value="<?= htmlspecialchars($this->data['histFilters']['search'] ?? '') ?>"
                                            placeholder="Matériel, utilisateur..."
                                            class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-transparent transition"
                                            onchange="this.form.submit()">
                                    </div>
                                </div>

                                <!-- Catégorie -->
                                <div class="lg:col-span-3">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Catégorie</label>
                                    <select name="hist_cat" class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary cursor-pointer" onchange="this.form.submit()">
                                        <option value="">Toutes</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= htmlspecialchars($cat) ?>" <?= (($this->data['histFilters']['categorie'] ?? '') == $cat) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cat) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Statut -->
                                <div class="lg:col-span-3">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Statut</label>
                                    <select name="hist_statut" class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary cursor-pointer" onchange="this.form.submit()">
                                        <option value="">Tous</option>
                                        <option value="confirme" <?= (($this->data['histFilters']['statut'] ?? '') == 'confirme') ? 'selected' : '' ?>>Confirmé</option>
                                        <option value="en_attente" <?= (($this->data['histFilters']['statut'] ?? '') == 'en_attente') ? 'selected' : '' ?>>En attente</option>
                                        <option value="annule" <?= (($this->data['histFilters']['statut'] ?? '') == 'annule') ? 'selected' : '' ?>>Annulé</option>
                                    </select>
                                </div>

                                <!-- Reset -->
                                <div class="lg:col-span-2 flex justify-end">
                                    <a href="/LabApp/admin/equipements?tab=historique" class="py-2 px-4 border border-gray-300 rounded-lg hover:bg-gray-100 text-gray-500 transition flex items-center gap-2 text-sm font-medium">
                                        <i class="fas fa-undo"></i> Reset
                                    </a>
                                </div>

                            </div>
                        </form>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-bold tracking-wider">
                                        <th class="px-6 py-4">Équipement</th>
                                        <th class="px-6 py-4">Catégorie</th>
                                        <th class="px-6 py-4">Utilisateur</th>
                                        <th class="px-6 py-4">Début</th>
                                        <th class="px-6 py-4">Fin</th>
                                        <th class="px-6 py-4">Statut</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php if (empty($historique)): ?>
                                        <tr>
                                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">
                                                Aucun historique disponible.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($historique as $h): ?>
                                            <tr class="hover:bg-gray-50 transition group">
                                                <td class="px-6 py-4 font-medium text-gray-900">
                                                    <?= htmlspecialchars($h['equipement_nom']) ?>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-500">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <?= htmlspecialchars($h['equipement_categorie']) ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 font-medium text-gray-900">
                                                    <?= htmlspecialchars($h['utilisateur_prenom'] . ' ' . $h['utilisateur_nom']) ?>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-600">
                                                    <?= date('d/m/Y H:i', strtotime($h['debut'])) ?>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-600">
                                                    <?= date('d/m/Y H:i', strtotime($h['fin'])) ?>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <?php
                                                    $statusClasses = [
                                                        'confirme' => 'bg-green-100 text-green-800',
                                                        'en_attente' => 'bg-yellow-100 text-yellow-800',
                                                        'annule' => 'bg-red-100 text-red-800'
                                                    ];
                                                    $statusLabels = [
                                                        'confirme' => 'Confirmé',
                                                        'en_attente' => 'En attente',
                                                        'annule' => 'Annulé'
                                                    ];
                                                    $cls = $statusClasses[$h['statut']] ?? 'bg-gray-100 text-gray-800';
                                                    $lbl = $statusLabels[$h['statut']] ?? ucfirst($h['statut']);
                                                    ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $cls ?>">
                                                        <?= $lbl ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <script>
            function switchTab(tabName) {
                // Hide all
                document.getElementById('tab-equipements').classList.add('hidden');
                document.getElementById('tab-conflits').classList.add('hidden');
                document.getElementById('tab-historique').classList.add('hidden');

                // Reset buttons
                document.getElementById('btn-equipements').className = "px-6 py-2 rounded-md text-sm font-bold transition text-gray-500 hover:bg-gray-50";
                document.getElementById('btn-conflits').className = "px-6 py-2 rounded-md text-sm font-bold transition flex items-center gap-2 text-gray-500 hover:bg-gray-50";
                document.getElementById('btn-historique').className = "px-6 py-2 rounded-md text-sm font-bold transition flex items-center gap-2 text-gray-500 hover:bg-gray-50";

                // Show selected
                document.getElementById('tab-' + tabName).classList.remove('hidden');

                // Active button style
                if (tabName === 'equipements') {
                    document.getElementById('btn-equipements').className = "px-6 py-2 rounded-md text-sm font-bold transition bg-gray-100 text-gray-800";
                } else if (tabName === 'conflits') {
                    document.getElementById('btn-conflits').className = "px-6 py-2 rounded-md text-sm font-bold transition flex items-center gap-2 bg-red-50 text-red-700";
                } else {
                    document.getElementById('btn-historique').className = "px-6 py-2 rounded-md text-sm font-bold transition flex items-center gap-2 bg-blue-50 text-blue-700";
                }
            }
        </script>
    <?php
    }

    private function afficher_carte_conflit($res)
    {
        $conflits = $res['conflits'] ?? [];
        $hasConflits = !empty($conflits);
        $borderClass = $hasConflits ? 'border-l-4 border-l-red-500' : 'border-l-4 border-l-blue-500';
    ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden <?= $borderClass ?>">
            <div class="p-6">
                <div class="flex flex-col md:flex-row justify-between items-start gap-6">

                    <!-- Infos Réservation -->
                    <div class="flex-grow">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded uppercase tracking-wide">
                                En attente
                            </span>
                            <span class="text-sm text-gray-500">
                                Demandé par <span class="font-bold text-gray-800"><?= htmlspecialchars($res['utilisateur_prenom'] . ' ' . $res['utilisateur_nom']) ?></span>
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            <?= htmlspecialchars($res['equipement_nom']) ?>
                            <span class="text-sm font-normal text-gray-500">(<?= htmlspecialchars($res['equipement_categorie']) ?>)</span>
                        </h3>

                        <div class="flex items-center gap-6 text-sm text-gray-600 mb-4">
                            <div class="flex items-center gap-2">
                                <i class="far fa-calendar-alt text-gray-400"></i>
                                Du <strong><?= date('d/m/Y H:i', strtotime($res['debut'])) ?></strong>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-arrow-right text-gray-300"></i>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="far fa-calendar-alt text-gray-400"></i>
                                Au <strong><?= date('d/m/Y H:i', strtotime($res['fin'])) ?></strong>
                            </div>
                        </div>

                        <!-- Section Conflits -->
                        <?php if ($hasConflits): ?>
                            <div class="bg-red-50 rounded-lg p-4 border border-red-100 mt-4">
                                <h4 class="text-red-800 font-bold text-sm mb-2 flex items-center gap-2">
                                    <i class="fas fa-exclamation-triangle"></i> Conflits détectés (<?= count($conflits) ?>)
                                </h4>
                                <ul class="space-y-2">
                                    <?php foreach ($conflits as $conf): ?>
                                        <?php
                                        $isConfirmed = $conf['statut'] === 'confirme';
                                        $statusLabel = $isConfirmed ? 'Confirmé' : 'En attente';
                                        $statusClass = $isConfirmed ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800';
                                        ?>
                                        <li class="text-sm text-red-700 flex items-center justify-between bg-white p-2 rounded border border-red-100">
                                            <span>
                                                <strong><?= htmlspecialchars($conf['utilisateur_prenom'] . ' ' . $conf['utilisateur_nom']) ?></strong> :
                                                <?= date('d/m H:i', strtotime($conf['debut'])) ?> - <?= date('d/m H:i', strtotime($conf['fin'])) ?>
                                            </span>
                                            <span class="text-xs <?= $statusClass ?> px-2 py-1 rounded font-bold"><?= $statusLabel ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <p class="text-xs text-red-600 mt-2 italic">
                                    <i class="fas fa-info-circle"></i> Confirmer cette demande annulera automatiquement les réservations en conflit ci-dessus.
                                </p>
                            </div>
                        <?php else: ?>
                            <div class="text-green-600 text-sm flex items-center gap-2 mt-2">
                                <i class="fas fa-check-circle"></i> Aucun conflit détecté.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-3 min-w-[150px]">
                        <form action="/LabApp/admin/reservations/<?= $res['id'] ?>/confirmer" method="POST">
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition flex items-center justify-center gap-2" onclick="return confirm('Confirmer cette réservation ? <?= $hasConflits ? '\nCela annulera les conflits existants.' : '' ?>')">
                                <i class="fas fa-check"></i> Valider
                            </button>
                        </form>

                        <form action="/LabApp/admin/reservations/<?= $res['id'] ?>/annuler" method="POST">
                            <button type="submit" class="w-full bg-white border border-red-200 text-red-600 hover:bg-red-50 font-bold py-2 px-4 rounded-lg transition flex items-center justify-center gap-2" onclick="return confirm('Refuser cette demande ?')">
                                <i class="fas fa-times"></i> Refuser
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
<?php
    }
}
