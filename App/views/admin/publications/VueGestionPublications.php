<?php
require_once __DIR__ . '/../../VueGenerale.php';

class VueGestionPublications extends VueGenerale
{
    private $publications = [];
    private $filters = [];
    private $types = [];
    private $auteurs = [];
    private $projets = [];
    private $stats = [];

    // Compteurs
    private $nbTotal = 0;
    private $nbValide = 0;
    private $nbSoumis = 0;
    private $nbRejete = 0;

    // Données pour rapports
    private $anneesRapport = [];
    private $auteursRapport = [];

    protected function afficher_corps()
    {
        $this->initDonnees();

?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-7xl">

                <?php $this->afficher_entete(); ?>

                <?php $this->afficher_cartes_statut(); ?>

                <?php $this->afficher_section_stats(); ?>

                <?php $this->afficher_section_rapports(); ?>

                <?php $this->afficher_toggle_et_filtres(); ?>

                <?php $this->afficher_tableau(); ?>

            </div>
        </div>
    <?php
    }

    // =========================================================================
    // INITIALISATION
    // =========================================================================

    private function initDonnees()
    {
        $this->publications = $this->data['publications'] ?? [];
        $this->filters = $this->data['filters'] ?? [];
        $this->types = $this->data['types'] ?? [];
        $this->auteurs = $this->data['auteurs'] ?? [];
        $this->projets = $this->data['projets'] ?? [];
        $this->stats = $this->data['stats'] ?? [];

        // Données pour rapports
        $this->anneesRapport = $this->data['anneesRapport'] ?? [];
        $this->auteursRapport = $this->data['auteursRapport'] ?? [];

        // Calcul des compteurs
        $this->nbTotal = $this->stats['total'] ?? count($this->publications);
        $this->nbValide = $this->stats['valide'] ?? 0;
        $this->nbSoumis = $this->stats['soumis'] ?? 0;
        $this->nbRejete = $this->stats['rejete'] ?? 0;
    }

    // =========================================================================
    // COMPOSANTS D'AFFICHAGE
    // =========================================================================

    private function afficher_entete()
    {
    ?>
        <div class="mb-10 text-center">
            <span class="inline-block bg-purple-100 rounded-full px-3 py-1 text-xs font-semibold text-purple-800 mb-2">
                Administration
            </span>
            <h1 class="font-serif text-4xl font-bold text-primary mb-3">Gestion des Publications</h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm mb-6">
                Validez les publications soumises par les membres, gérez la base documentaire et suivez les statistiques de production scientifique.
            </p>

            <div class="flex justify-center gap-4">
                <a href="/LabApp/admin" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 border border-transparent hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-arrow-left"></i> Tableau de bord
                </a>
                <a href="/LabApp/publications/create" class="bg-secondary text-white px-5 py-2 rounded-lg font-bold hover:bg-primary transition shadow-sm flex items-center gap-2">
                    <i class="fas fa-plus"></i> Nouvelle Publication
                </a>
            </div>
        </div>
    <?php
    }

    private function afficher_cartes_statut()
    {
    ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <?php
            $this->render_stat_card('Total', $this->nbTotal, 'fa-file-alt', 'blue');
            $this->render_stat_card('Validées', $this->nbValide, 'fa-check-circle', 'green');
            $this->render_stat_card('En attente', $this->nbSoumis, 'fa-clock', 'red');
            $this->render_stat_card('Rejetées', $this->nbRejete, 'fa-times-circle', 'gray');
            ?>
        </div>
    <?php
    }

    private function render_stat_card($label, $value, $icon, $color)
    {
        $colors = [
            'blue' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600'],
            'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-600'],
            'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600'],
            'red' => ['bg' => 'bg-red-100', 'text' => 'text-red-600'],
            'gray' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600'],
        ];
        $c = $colors[$color] ?? $colors['gray'];
    ?>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl <?= $c['bg'] ?> flex items-center justify-center">
                <i class="fas <?= $icon ?> <?= $c['text'] ?> text-lg"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800"><?= $value ?></div>
                <div class="text-xs text-gray-500 uppercase font-medium"><?= $label ?></div>
            </div>
        </div>
    <?php
    }

    private function afficher_section_stats()
    {
    ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Par Type -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 flex items-center gap-2">
                    <i class="fas fa-folder text-secondary"></i> Par Type
                </h3>
                <div class="space-y-3">
                    <?php if (empty($this->stats['par_type'])): ?>
                        <p class="text-sm text-gray-400 italic">Aucune donnée</p>
                    <?php else: ?>
                        <?php
                        $typeLabels = [
                            'article' => 'Articles',
                            'these' => 'Thèses',
                            'rapport' => 'Rapports',
                            'communication' => 'Conférences',
                            'poster' => 'Posters'
                        ];
                        $typeIcons = [
                            'article' => 'fa-newspaper',
                            'these' => 'fa-graduation-cap',
                            'rapport' => 'fa-file-contract',
                            'communication' => 'fa-microphone',
                            'poster' => 'fa-image'
                        ];
                        $maxType = max(array_column($this->stats['par_type'], 'total'));
                        foreach (array_slice($this->stats['par_type'], 0, 5) as $t):
                            $percent = $maxType > 0 ? ($t['total'] / $maxType) * 100 : 0;
                            $label = $typeLabels[$t['type']] ?? ucfirst($t['type']);
                            $icon = $typeIcons[$t['type']] ?? 'fa-file';
                        ?>
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-gray-600 flex items-center gap-2">
                                        <i class="fas <?= $icon ?> text-gray-400"></i>
                                        <?= htmlspecialchars($label) ?>
                                    </span>
                                    <span class="font-bold text-gray-800"><?= $t['total'] ?></span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-secondary h-1.5 rounded-full" style="width: <?= $percent ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Par Année -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-secondary"></i> Publications par Année
                </h3>
                <?php
                $annees = $this->stats['par_annee'] ?? [];
                if (empty($annees)): ?>
                    <p class="text-sm text-gray-400 italic text-center py-8">Aucune donnée</p>
                <?php else: ?>
                    <div class="grid grid-cols-5 gap-2">
                        <?php foreach (array_slice($annees, 0, 5) as $a): ?>
                            <div class="bg-gray-50 rounded-lg p-2 text-center border border-gray-100">
                                <div class="text-lg font-bold text-primary"><?= $a['total'] ?></div>
                                <div class="text-[10px] text-gray-500"><?= $a['annee'] ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Top Auteurs -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 flex items-center gap-2">
                    <i class="fas fa-user-edit text-secondary"></i> Top Auteurs
                </h3>
                <div class="space-y-3">
                    <?php if (empty($this->stats['par_auteur'])): ?>
                        <p class="text-sm text-gray-400 italic">Aucune donnée</p>
                    <?php else: ?>
                        <?php foreach (array_slice($this->stats['par_auteur'], 0, 5) as $idx => $a): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xs font-bold">
                                        <?= $idx + 1 ?>
                                    </div>
                                    <span class="text-sm text-gray-700 font-medium">
                                        <?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?>
                                    </span>
                                </div>
                                <span class="text-xs font-bold text-secondary bg-secondary/10 px-2 py-1 rounded-full">
                                    <?= $a['total'] ?> pub<?= $a['total'] > 1 ? 's' : '' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php
    }

    private function afficher_section_rapports()
    {
    ?>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                    <i class="fas fa-file-pdf text-purple-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Rapports Bibliographiques</h3>
                    <p class="text-xs text-gray-500">Generez des rapports PDF par annee ou par auteur</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Rapport par Annee -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-5 rounded-xl border border-blue-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Rapport par Annee</h4>
                            <p class="text-xs text-gray-500">Publications d'une annee specifique</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <select id="selectAnneeRapport" class="flex-1 px-4 py-2.5 bg-white border border-blue-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Choisir une annee --</option>
                            <?php foreach ($this->anneesRapport as $annee): ?>
                                <option value="<?= $annee['annee'] ?>">
                                    <?= $annee['annee'] ?> (<?= $annee['nb_publications'] ?> publication<?= $annee['nb_publications'] > 1 ? 's' : '' ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" onclick="genererRapportAnnee()"
                            class="px-4 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2 shadow-sm">
                            <i class="fas fa-file-pdf"></i>
                            <span class="hidden sm:inline">PDF</span>
                        </button>
                    </div>
                </div>

                <!-- Rapport par Auteur -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-5 rounded-xl border border-green-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-green-500 flex items-center justify-center">
                            <i class="fas fa-user-graduate text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Rapport par Auteur</h4>
                            <p class="text-xs text-gray-500">Bibliographie complete d'un chercheur</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <select id="selectAuteurRapport" class="flex-1 px-4 py-2.5 bg-white border border-green-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">-- Choisir un auteur --</option>
                            <?php foreach ($this->auteursRapport as $auteur): ?>
                                <option value="<?= $auteur['id'] ?>">
                                    <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?> (<?= $auteur['nb_publications'] ?> pub<?= $auteur['nb_publications'] > 1 ? 's' : '' ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" onclick="genererRapportAuteur()"
                            class="px-4 py-2.5 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition flex items-center gap-2 shadow-sm">
                            <i class="fas fa-file-pdf"></i>
                            <span class="hidden sm:inline">PDF</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function genererRapportAnnee() {
                const select = document.getElementById('selectAnneeRapport');
                const annee = select.value;
                if (!annee) {
                    alert('Veuillez selectionner une annee');
                    return;
                }
                window.open('/LabApp/admin/publications/rapport/annee/' + annee, '_blank');
            }

            function genererRapportAuteur() {
                const select = document.getElementById('selectAuteurRapport');
                const auteurId = select.value;
                if (!auteurId) {
                    alert('Veuillez selectionner un auteur');
                    return;
                }
                window.open('/LabApp/admin/publications/rapport/auteur/' + auteurId, '_blank');
            }
        </script>
    <?php
    }

    private function afficher_toggle_et_filtres()
    {
        $showPending = ($this->filters['statut'] ?? '') === 'soumis';

        // Construire l'URL de base avec les filtres actuels
        $currentParams = $this->filters;
        unset($currentParams['statut']);
        $baseUrl = '/LabApp/admin/publications?' . http_build_query(array_filter($currentParams));
        $urlToutes = '/LabApp/admin/publications?' . http_build_query(array_filter($currentParams));
        $urlEnAttente = '/LabApp/admin/publications?' . http_build_query(array_filter(array_merge($currentParams, ['statut' => 'soumis'])));
    ?>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8">
            <form action="/LabApp/admin/publications" method="GET" id="filterForm">

                <!-- Toggle Toutes / En attente (JavaScript - sans rechargement) -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-gray-600">Afficher :</span>
                        <div class="inline-flex rounded-lg border border-gray-200 p-1 bg-gray-50">
                            <button type="button" id="toggleToutes" onclick="filterPublications('all')"
                                class="toggle-btn px-4 py-2 text-sm font-medium rounded-md transition bg-white shadow-sm text-primary">
                                <i class="fas fa-list mr-2"></i>Toutes
                            </button>
                            <button type="button" id="toggleEnAttente" onclick="filterPublications('soumis')"
                                class="toggle-btn px-4 py-2 text-sm font-medium rounded-md transition flex items-center gap-2 text-gray-500 hover:text-gray-700">
                                <i class="fas fa-clock mr-1"></i>En attente
                                <?php if ($this->nbSoumis > 0): ?>
                                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full" id="badgeEnAttente">
                                        <?= $this->nbSoumis ?>
                                    </span>
                                <?php endif; ?>
                            </button>
                        </div>
                    </div>

                    <div id="messageEnAttente" class="text-sm text-red-600 bg-red-50 px-4 py-2 rounded-lg border border-red-200 hidden">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <strong><?= $this->nbSoumis ?></strong> publication(s) en attente de validation
                    </div>
                </div>

                <!-- Filtres -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                    <!-- Recherche -->
                    <div class="lg:col-span-4">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Recherche</label>
                        <div class="relative">
                            <input type="text" name="search" value="<?= htmlspecialchars($this->filters['search'] ?? '') ?>"
                                placeholder="Titre, auteur, domaine..."
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Type -->
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Type</label>
                        <select name="type" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="">Tous les types</option>
                            <option value="article" <?= ($this->filters['type'] ?? '') === 'article' ? 'selected' : '' ?>>Articles</option>
                            <option value="these" <?= ($this->filters['type'] ?? '') === 'these' ? 'selected' : '' ?>>Thèses</option>
                            <option value="rapport" <?= ($this->filters['type'] ?? '') === 'rapport' ? 'selected' : '' ?>>Rapports</option>
                            <option value="communication" <?= ($this->filters['type'] ?? '') === 'communication' ? 'selected' : '' ?>>Conférences</option>
                            <option value="poster" <?= ($this->filters['type'] ?? '') === 'poster' ? 'selected' : '' ?>>Posters</option>
                        </select>
                    </div>

                    <!-- Auteur -->
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Auteur</label>
                        <select name="auteur_id" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="">Tous les auteurs</option>
                            <?php foreach ($this->auteurs as $a): ?>
                                <option value="<?= $a['id'] ?>" <?= ($this->filters['auteur_id'] ?? '') == $a['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Année -->
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Année</label>
                        <select name="annee" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="">Toutes années</option>
                            <?php
                            $annees = $this->stats['par_annee'] ?? [];
                            foreach ($annees as $a): ?>
                                <option value="<?= $a['annee'] ?>" <?= ($this->filters['annee'] ?? '') == $a['annee'] ? 'selected' : '' ?>>
                                    <?= $a['annee'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Bouton réinitialiser -->
                    <div class="lg:col-span-2">
                        <a href="/LabApp/admin/publications"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-100 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>

                <!-- Conserver le statut dans les autres filtres -->
                <?php if ($showPending): ?>
                    <input type="hidden" name="statut" value="soumis">
                <?php endif; ?>
            </form>
        </div>
    <?php
    }

    private function afficher_tableau()
    {
    ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-bold tracking-wider">
                            <th class="px-6 py-4">Titre</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Auteurs</th>
                            <th class="px-6 py-4">Projet</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($this->publications)): ?>
                            <?php $this->afficher_empty_state(); ?>
                        <?php else: ?>
                            <?php foreach ($this->publications as $pub): ?>
                                <?php $this->afficher_ligne_publication($pub); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500 flex justify-between items-center">
                <span id="countDisplay"><?= count($this->publications) ?> publication<?= count($this->publications) > 1 ? 's' : '' ?></span>
                <?php if ($this->nbSoumis > 0): ?>
                    <span class="text-red-600 font-medium">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <?= $this->nbSoumis ?> en attente de validation
                    </span>
                <?php endif; ?>
            </div>
        </div>
    <?php
    }

    private function afficher_empty_state()
    {
        $showPending = ($this->filters['statut'] ?? '') === 'soumis';
    ?>
        <tr>
            <td colspan="7" class="px-6 py-16 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                        <i class="fas <?= $showPending ? 'fa-check-double' : 'fa-file-alt' ?> text-gray-400 text-2xl"></i>
                    </div>
                    <?php if ($showPending): ?>
                        <p class="text-gray-500 font-medium mb-1">Aucune publication en attente</p>
                        <p class="text-gray-400 text-sm mb-4">Toutes les publications ont été traitées</p>
                    <?php else: ?>
                        <p class="text-gray-500 font-medium mb-1">Aucune publication trouvée</p>
                        <p class="text-gray-400 text-sm mb-4">Essayez de modifier vos filtres ou créez une nouvelle publication</p>
                    <?php endif; ?>
                    <a href="/LabApp/publications/create" class="text-secondary hover:text-primary font-medium text-sm flex items-center gap-2">
                        <i class="fas fa-plus"></i> Ajouter une publication
                    </a>
                </div>
            </td>
        </tr>
    <?php
    }

    private function afficher_ligne_publication($pub)
    {
        $typeLabels = [
            'article' => 'Article',
            'these' => 'Thèse',
            'rapport' => 'Rapport',
            'communication' => 'Conférence',
            'poster' => 'Poster'
        ];
        $typeIcons = [
            'article' => 'fa-newspaper',
            'these' => 'fa-graduation-cap',
            'rapport' => 'fa-file-contract',
            'communication' => 'fa-microphone',
            'poster' => 'fa-image'
        ];
        $typeColors = [
            'article' => 'bg-blue-100 text-blue-700',
            'these' => 'bg-purple-100 text-purple-700',
            'rapport' => 'bg-gray-100 text-gray-700',
            'communication' => 'bg-green-100 text-green-700',
            'poster' => 'bg-pink-100 text-pink-700'
        ];

        $type = $pub['type'] ?? 'article';
        $typeLabel = $typeLabels[$type] ?? ucfirst($type);
        $typeIcon = $typeIcons[$type] ?? 'fa-file';
        $typeColor = $typeColors[$type] ?? 'bg-gray-100 text-gray-700';

        $auteurs = $pub['auteurs'] ?? [];
        $projet = $pub['projet_titre'] ?? null;
    ?>
        <tr class="hover:bg-gray-50 transition group pub-row" data-statut="<?= htmlspecialchars($pub['statut']) ?>">
            <!-- Titre -->
            <td class="px-6 py-4">
                <div class="max-w-xs">
                    <a href="/LabApp/publications/<?= $pub['id'] ?>/edit" class="font-bold text-gray-900 hover:text-secondary transition block truncate" title="<?= htmlspecialchars($pub['titre']) ?>">
                        <?= htmlspecialchars(mb_strimwidth($pub['titre'], 0, 50, '...')) ?>
                    </a>
                    <?php if (!empty($pub['domaine'])): ?>
                        <span class="text-xs text-gray-500">
                            <i class="fas fa-tag mr-1"></i><?= htmlspecialchars($pub['domaine']) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </td>

            <!-- Type -->
            <td class="px-6 py-4">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium <?= $typeColor ?>">
                    <i class="fas <?= $typeIcon ?>"></i>
                    <?= $typeLabel ?>
                </span>
            </td>

            <!-- Auteurs -->
            <td class="px-6 py-4">
                <?php if (!empty($auteurs)): ?>
                    <div class="text-sm">
                        <span class="text-gray-800 font-medium">
                            <?= htmlspecialchars($auteurs[0]['prenom'][0] . '. ' . $auteurs[0]['nom']) ?>
                        </span>
                        <?php if (count($auteurs) > 1): ?>
                            <span class="text-gray-500 text-xs ml-1" title="<?= htmlspecialchars(implode(', ', array_map(fn($a) => $a['prenom'] . ' ' . $a['nom'], $auteurs))) ?>">
                                +<?= count($auteurs) - 1 ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <span class="text-xs text-gray-400 italic">-</span>
                <?php endif; ?>
            </td>

            <!-- Projet -->
            <td class="px-6 py-4">
                <?php if (!empty($projet)): ?>
                    <span class="text-xs text-gray-700 bg-gray-100 px-2 py-1 rounded" title="<?= htmlspecialchars($projet) ?>">
                        <i class="fas fa-project-diagram mr-1 text-gray-400"></i>
                        <?= htmlspecialchars(mb_strimwidth($projet, 0, 20, '...')) ?>
                    </span>
                <?php else: ?>
                    <span class="text-xs text-gray-400 italic">-</span>
                <?php endif; ?>
            </td>

            <!-- Statut -->
            <td class="px-6 py-4">
                <?php $this->afficher_badge_statut($pub['statut']); ?>
            </td>

            <!-- Date -->
            <td class="px-6 py-4">
                <span class="text-sm text-gray-600">
                    <?= $pub['date_publication'] ? date('d/m/Y', strtotime($pub['date_publication'])) : '-' ?>
                </span>
            </td>

            <!-- Actions -->
            <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-1">
                    <?php if ($pub['statut'] === 'soumis'): ?>
                        <!-- Valider -->
                        <form action="/LabApp/admin/publications/<?= $pub['id'] ?>/valider" method="POST" class="inline">
                            <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Valider">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        <!-- Rejeter -->
                        <form action="/LabApp/admin/publications/<?= $pub['id'] ?>/rejeter" method="POST" class="inline">
                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Rejeter">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    <?php endif; ?>

                    <!-- Voir -->
                    <?php if (!empty($pub['url_fichier'])): ?>
                        <a href="/LabApp/<?= $pub['url_fichier'] ?>" target="_blank"
                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Voir le fichier">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    <?php endif; ?>

                    <!-- Modifier -->
                    <a href="/LabApp/publications/<?= $pub['id'] ?>/edit"
                        class="p-2 text-gray-500 hover:bg-gray-100 rounded-lg transition" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </a>

                    <!-- Supprimer -->
                    <form action="/LabApp/publications/<?= $pub['id'] ?>/delete" method="POST" class="inline"
                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette publication ?');">
                        <button type="submit" class="p-2 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-lg transition" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    <?php
    }

    private function afficher_badge_statut($statut)
    {
        $styles = [
            'valide'   => 'bg-green-100 text-green-800',
            'soumis'   => 'bg-red-100 text-red-800',
            'rejete'   => 'bg-gray-100 text-gray-600',
            'brouillon' => 'bg-gray-100 text-gray-600',
        ];
        $labels = [
            'valide'   => 'Validée',
            'soumis'   => 'En attente',
            'rejete'   => 'Rejetée',
            'brouillon' => 'Brouillon',
        ];
        $icons = [
            'valide'   => 'fa-check-circle',
            'soumis'   => 'fa-clock',
            'rejete'   => 'fa-times-circle',
            'brouillon' => 'fa-pencil-alt',
        ];
        $class = $styles[$statut] ?? 'bg-gray-100 text-gray-600';
        $label = $labels[$statut] ?? ucfirst($statut);
        $icon = $icons[$statut] ?? 'fa-question';
    ?>
        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium <?= $class ?>">
            <i class="fas <?= $icon ?> text-[10px]"></i>
            <?= $label ?>
        </span>
<?php
    }
}
?>

<script>
    function filterPublications(filter) {
        const btnToutes = document.getElementById('toggleToutes');
        const btnEnAttente = document.getElementById('toggleEnAttente');
        const messageEnAttente = document.getElementById('messageEnAttente');
        const rows = document.querySelectorAll('.pub-row');
        const countDisplay = document.getElementById('countDisplay');

        let visibleCount = 0;

        // Mise à jour des styles des boutons
        if (filter === 'all') {
            btnToutes.className = 'px-4 py-2 text-sm font-medium rounded-lg bg-grey-600 shadow-sm';
            btnEnAttente.className = 'px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100';
            messageEnAttente.classList.add('hidden');
        } else {
            btnToutes.className = 'px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100';
            btnEnAttente.className = 'px-4 py-2 text-sm font-medium rounded-lg bg-grey-600 shadow-sm';
            messageEnAttente.classList.remove('hidden');
        }

        // Filtrage des lignes
        rows.forEach(row => {
            const statut = row.getAttribute('data-statut');
            if (filter === 'all' || statut === filter) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Mise à jour du compteur
        if (countDisplay) {
            const total = rows.length;
            if (filter === 'all') {
                countDisplay.textContent = total + ' publication' + (total > 1 ? 's' : '');
            } else {
                countDisplay.textContent = visibleCount + ' en attente sur ' + total;
            }
        }
    }

    // Initialisation au chargement (optionnel : garder le filtre actuel si paramètre URL)
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const statutParam = urlParams.get('statut');
        if (statutParam === 'soumis') {
            filterPublications('soumis');
        }
    });
</script>