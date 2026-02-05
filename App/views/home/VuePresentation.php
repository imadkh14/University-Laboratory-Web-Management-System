<?php

require_once __DIR__ . '/../VueGenerale.php';

class VuePresentation extends VueGenerale
{
    protected function afficher_corps()
    {
        // Extraction des données du tableau $this->data
        $parametres = $this->data['parametres'] ?? [];
        $themes = $this->data['themes'] ?? [];
        $organigramme = $this->data['organigramme'] ?? [];
        $equipes = $this->data['equipes'] ?? [];
?>
        <?php $this->afficher_en_tete_page(); // Nouvelle méthode pour la bannière de titre 
        ?>

        <main class="flex-grow bg-gray-50">

            <?php $this->afficher_presentation_labo($parametres, $themes); ?>

            <?php $this->afficher_organigramme($organigramme); ?>

            <?php $this->afficher_section_equipes($equipes); ?>

            <?php $this->afficher_script_js_filtres(); // Nouvelle méthode pour le bloc JavaScript 
            ?>

        </main>
    <?php
    }

    /**
     * Affiche la bannière d'en-tête de la page.
     */
    private function afficher_en_tete_page()
    {
    ?>
        <div class="relative bg-primary text-white py-16 overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" fill="#00ffd5ff" />
                </svg>
            </div>
            <div class="container mx-auto px-4 relative z-10 text-center">
                <h1 class="text-4xl font-bold font-serif mb-2">Notre Laboratoire</h1>
                <p class="text-lg text-gray-200 max-w-2xl mx-auto">Structure, Hiérarchie et Équipes de Recherche</p>
            </div>
        </div>
    <?php
    }

    // -------------------------
    // 1. PRÉSENTATION ET THÈMES
    // -------------------------
    private function afficher_presentation_labo(array $parametres, array $themes)
    {
    ?>
        <section class="bg-white py-12">
            <div class="container mx-auto px-4">
                <div class="flex flex-col lg:flex-row gap-8 items-start">

                    <div class="lg:w-2/3">
                        <h2 class="text-2xl font-bold font-serif text-primary mb-4 border-l-4 border-secondary pl-4">
                            À propos du laboratoire
                        </h2>
                        <div class="prose text-gray-700 leading-relaxed text-justify text-sm">
                            <?= nl2br(htmlspecialchars($parametres['presentation_labo'] ?? 'Présentation du laboratoire...')) ?>
                        </div>
                    </div>

                    <div class="lg:w-1/3 bg-gray-50 p-5 rounded-xl shadow-inner w-full">
                        <h3 class="text-lg font-bold font-serif text-gray-800 mb-3 flex items-center gap-2">
                            <i class="fas fa-microscope text-secondary"></i> Thèmes de Recherche
                        </h3>
                        <?php if (!empty($themes)): ?>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($themes as $themeItem): ?>
                                    <span class="px-3 py-1 bg-white border border-gray-200 rounded-md shadow-sm text-xs text-gray-700 font-medium hover:border-secondary hover:text-secondary transition cursor-default">
                                        <?= htmlspecialchars($themeItem['theme'] ?? '') ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-gray-500 italic text-xs">Aucun thème défini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php
    }

    // -------------------------
    // 2. ORGANIGRAMME
    // -------------------------
    private function afficher_organigramme(array $membres)
    {
        if (empty($membres)) return;

        $hierarchie = [
            'Directeur'             => [],
            'Directeur adjoint'     => [],
            'Chef de département'   => [],
            'Membre'                => []
        ];

        foreach ($membres as $membre) {
            $poste = $membre['poste_organigramme'] ?? 'Membre';
            if (isset($hierarchie[$poste])) {
                $hierarchie[$poste][] = $membre;
            }
        }
    ?>
        <section class="py-8 bg-gray-100">
            <div class="container mx-auto px-4">

                <h2 class="text-2xl font-bold font-serif text-primary text-center mb-6">
                    Organigramme
                </h2>

                <div class="space-y-8">
                    <?php foreach ($hierarchie as $poste => $groupe): ?>
                        <?php if (empty($groupe)) continue; ?>
                        <div class="flex flex-col items-center space-y-2">
                            <h3 class="text-xs font-semibold text-white bg-secondary px-3 py-1 rounded-full shadow uppercase tracking-wide">
                                <?= htmlspecialchars($poste) ?>
                            </h3>
                            <div class="flex flex-wrap justify-center gap-4">
                                <?php foreach ($groupe as $m): ?>
                                    <?php $this->carte_membre_organigramme($m); ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php
    }

    private function carte_membre_organigramme($m)
    {
        $photoUrl = $m['url_photo'] ?? null;
        if (empty($photoUrl)) {
            $initiales = urlencode($m['prenom'] . ' ' . $m['nom']);
            $photoUrl = "https://ui-avatars.com/api/?name=$initiales&background=random&color=fff&size=128";
        } else {
            $photoUrl = $this->asset($photoUrl);
        }
    ?>
        <div class="bg-white w-48 text-center rounded-lg shadow p-3 hover:shadow-md transition">
            <div class="w-16 h-16 mx-auto mb-2">
                <img src="<?= htmlspecialchars($photoUrl) ?>"
                    class="w-full h-full rounded-full object-cover border-2 border-secondary bg-gray-100">
            </div>
            <h4 class="font-bold text-gray-900 text-sm leading-tight">
                <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?>
            </h4>
            <?php if (!empty($m['grade'])): ?>
                <p class="text-gray-600 text-[10px] leading-tight">
                    <?= htmlspecialchars($m['grade']) ?>
                </p>
            <?php endif; ?>
        </div>
    <?php
    }

    // -------------------------
    // 3. ÉQUIPES (Section principale)
    // -------------------------
    private function afficher_section_equipes(array $equipes)
    {
        if (empty($equipes)) return;

        // --- TRI PHP INITIAL (A-Z par défaut) ---
        usort($equipes, function ($a, $b) {
            return strcasecmp($a['nom'], $b['nom']);
        });
    ?>
        <section class="py-12 bg-white" id="equipes">
            <div class="container mx-auto px-4">

                <div class="flex flex-col md:flex-row justify-between items-end mb-8 border-b pb-4">
                    <div>
                        <h2 class="text-3xl font-bold font-serif text-primary">Nos Équipes</h2>
                        <p class="text-gray-500 text-sm mt-1">Découvrez les chercheurs qui font avancer la science.</p>
                    </div>
                </div>

                <?php $this->afficher_filtres_equipes($equipes); ?>

                <div id="container-equipes" class="space-y-8 mt-8">
                    <?php foreach ($equipes as $equipe): ?>
                        <?php $this->afficher_equipe_detail($equipe); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php
    }

    private function afficher_filtres_equipes(array $equipes)
    {
        $grades = [];
        foreach ($equipes as $equipe) {
            foreach ($equipe['membres'] as $membre) {
                if (!empty($membre['grade'])) $grades[$membre['grade']] = true;
            }
        }
        $grades = array_keys($grades);
        sort($grades);
    ?>
        <div class="bg-white/95 backdrop-blur-md border border-gray-200 p-3 rounded-lg shadow-md mb-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <div class="md:col-span-1 text-gray-500 font-semibold text-center md:text-left text-xs uppercase">
                    <i class="fas fa-filter mr-1"></i> Filtres
                </div>

                <div class="md:col-span-3">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-xs"></i>
                        <input type="text" id="search-membre" placeholder="Chercher un chercheur..."
                            class="w-full pl-8 pr-3 py-1.5 bg-gray-50 border border-gray-200 rounded text-sm focus:ring-1 focus:ring-secondary focus:border-secondary transition">
                    </div>
                </div>

                <div class="md:col-span-3">
                    <select id="filter-grade" class="w-full px-3 py-1.5 bg-gray-50 border border-gray-200 rounded text-sm cursor-pointer focus:ring-1 focus:ring-secondary">
                        <option value="">Tous les grades</option>
                        <?php foreach ($grades as $grade): ?>
                            <option value="<?= htmlspecialchars($grade) ?>"><?= htmlspecialchars($grade) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <select id="filter-equipe" class="w-full px-3 py-1.5 bg-gray-50 border border-gray-200 rounded text-sm cursor-pointer focus:ring-1 focus:ring-secondary">
                        <option value="">Toutes les équipes</option>
                        <?php foreach ($equipes as $eq): ?>
                            <option value="<?= htmlspecialchars($eq['nom']) ?>"><?= htmlspecialchars($eq['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <div class="relative">
                        <i class="fas fa-sort-alpha-down absolute left-3 top-2.5 text-gray-400 text-xs"></i>
                        <select id="sort-order" class="w-full pl-8 pr-3 py-1.5 bg-gray-50 border border-gray-200 rounded text-sm cursor-pointer focus:ring-1 focus:ring-secondary font-medium text-gray-700">
                            <option value="asc">Nom (A-Z)</option>
                            <option value="desc">Nom (Z-A)</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
    <?php
    }

    private function afficher_equipe_detail($equipe)
    {
    ?>
        <div class="equipe-section bg-gray-50 rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition duration-300"
            data-equipe-nom="<?= htmlspecialchars($equipe['nom']) ?>">

            <div class="bg-white p-5 border-b border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="bg-primary/10 text-primary text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Équipe</span>
                        <h3 class="text-xl font-bold font-serif text-gray-900"><?= htmlspecialchars($equipe['nom']) ?></h3>
                    </div>
                    <?php if (!empty($equipe['description'])): ?>
                        <p class="text-gray-600 text-sm leading-snug line-clamp-2"><?= nl2br(htmlspecialchars($equipe['description'])) ?></p>
                    <?php endif; ?>
                </div>
                <div class="flex-shrink-0">
                    <a href="../publications?equipe=<?= $equipe['id'] ?>" class="text-xs group flex items-center gap-1 text-secondary font-semibold hover:text-primary transition border border-secondary px-3 py-1 rounded-full hover:bg-secondary hover:text-white">
                        <span>Publications</span>
                        <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition text-[10px]"></i>
                    </a>
                </div>
            </div>

            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

                    <?php if (!empty($equipe['chef'])): ?>
                        <div class="col-span-1">
                            <?php $this->carte_membre($equipe['chef'], $equipe['nom'], true); ?>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($equipe['membres'] as $membre): ?>
                        <?php
                        if ($membre['id'] == ($equipe['chef']['id'] ?? null)) continue;
                        ?>
                        <div class="col-span-1">
                            <?php $this->carte_membre($membre, $equipe['nom'], false); ?>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    <?php
    }

    private function carte_membre($membre, $nom_equipe, $is_chef = false)
    {
        // Logique pour l'image : Si pas de photo, on génère une URL avec les initiales
        $photoUrl = $membre['url_photo'] ?? null;

        if (empty($photoUrl)) {
            // Utilisation de l'API ui-avatars.com (Gratuit, pas d'inscription)
            // background=random : couleur aléatoire
            // color=fff : texte blanc
            $initiales = urlencode($membre['prenom'] . ' ' . $membre['nom']);
            $photoUrl = "https://ui-avatars.com/api/?name=$initiales&background=random&color=fff&size=128";
        } else {
            // Si c'est une image locale
            $photoUrl = $this->asset($photoUrl);
        } 
    ?>
        <div class="membre-card h-full relative group bg-white rounded-xl p-3 
            border-[1.5px] 
            <?= $is_chef
                ? 'border-secondary shadow-md'
                : 'border-gray-200 hover:border-gray-400 shadow-sm hover:shadow-md'
            ?> 
            transition-all duration-300"

            data-nom="<?= htmlspecialchars(strtolower($membre['nom'] . ' ' . $membre['prenom'])) ?>"
            data-grade="<?= htmlspecialchars($membre['grade'] ?? '') ?>"
            data-equipe="<?= htmlspecialchars($nom_equipe) ?>">

            <?php if ($is_chef): ?>
                <div class="absolute -top-2 left-1/2 transform -translate-x-1/2 bg-secondary text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-widest shadow-sm z-10">
                    Chef
                </div>
            <?php endif; ?>

            <div class="flex flex-col items-center text-center pt-2">
                <div class="relative w-16 h-16 mb-2">
                    <div class="absolute inset-0 bg-secondary/20 rounded-full transform scale-0 group-hover:scale-110 transition duration-300"></div>

                    <img src="<?= htmlspecialchars($photoUrl) ?>"
                        alt="<?= htmlspecialchars($membre['prenom'] ?? '') ?>"
                        class="w-full h-full rounded-full object-cover border-2 <?= $is_chef ? 'border-secondary' : 'border-white shadow-sm' ?> relative z-10 bg-gray-100">

                </div>

                <h5 class="font-bold text-gray-800 text-sm leading-tight mb-0.5 truncate w-full">
                    <?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?>
                </h5>

                <?php
                $infos = [];
                if (!empty($membre['grade'])) $infos[] = $membre['grade'];
                if (!empty($membre['poste_organigramme'])) $infos[] = $membre['poste_organigramme'];

                if (!empty($infos)):
                ?>
                    <p class="text-[10px] text-gray-500 font-medium mb-2 truncate w-full"><?= htmlspecialchars(implode(' • ', $infos)) ?></p>
                <?php endif; ?>

                <div class="mt-auto pt-2 border-t border-gray-100 w-full flex justify-center gap-3 text-gray-400">
                    <a href="../membres/<?= $membre['id'] ?>" title="Voir le profil" class="hover:text-primary transition"><i class="fas fa-user-circle text-sm"></i></a>
                    <a href="mailto:<?= $membre['email'] ?? '' ?>" title="Email" class="hover:text-secondary transition"><i class="fas fa-envelope text-sm"></i></a>
                    <a href="../publications?auteur=<?= $membre['id'] ?>" title="Voir les publications" class="hover:text-primary transition"><i class="fas fa-book text-sm"></i></a>
                </div>
            </div>
        </div>
    <?php
    }

    /**
     * Contient le script JavaScript pour la gestion des filtres et du tri.
     */
    private function afficher_script_js_filtres()
    {
    ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // --- SÉLECTION DES ÉLÉMENTS DOM ---
                const searchInput = document.getElementById('search-membre');
                const gradeFilter = document.getElementById('filter-grade');
                const equipeFilter = document.getElementById('filter-equipe');
                const sortOrder = document.getElementById('sort-order'); // Le menu de tri
                const containerEquipes = document.getElementById('container-equipes'); // Le conteneur parent

                const membreCards = document.querySelectorAll('.membre-card');
                const equipeSections = document.querySelectorAll('.equipe-section'); // (Non utilisé directement dans votre fonction, mais maintenu pour référence)

                // --- 1. FONCTION DE TRI (Celle qui manquait) ---
                function sortEquipes() {
                    if (!sortOrder || !containerEquipes) return;

                    const order = sortOrder.value; // 'asc' ou 'desc'

                    // 1. On transforme la NodeList en Array pour pouvoir trier
                    const sectionsArray = Array.from(document.querySelectorAll('.equipe-section'));

                    // 2. On trie le tableau selon l'attribut data-equipe-nom
                    sectionsArray.sort((a, b) => {
                        const nomA = a.dataset.equipeNom.toLowerCase();
                        const nomB = b.dataset.equipeNom.toLowerCase();

                        if (nomA < nomB) return -1;
                        if (nomA > nomB) return 1;
                        return 0;
                    });

                    // 3. Si l'ordre demandé est descendant (Z-A), on inverse le tableau
                    if (order === 'desc') {
                        sectionsArray.reverse();
                    }

                    // 4. On réinjecte les éléments triés dans le DOM (ceci les déplace physiquement)
                    sectionsArray.forEach(section => {
                        containerEquipes.appendChild(section);
                    });
                }

                // --- 2. FONCTION DE FILTRAGE ---
                function filterGlobal() {
                    const searchTerm = searchInput?.value.toLowerCase().trim() || '';
                    const selectedGrade = gradeFilter?.value || '';
                    const selectedEquipe = equipeFilter?.value || '';

                    // A. Gestion de l'affichage des BLOCS ÉQUIPES entiers
                    const currentSections = document.querySelectorAll('.equipe-section');
                    currentSections.forEach(section => {
                        const nomEquipeSection = section.dataset.equipeNom || '';

                        // Si une équipe est sélectionnée dans le filtre et que ce n'est pas celle-ci
                        if (selectedEquipe && nomEquipeSection !== selectedEquipe) {
                            section.style.display = 'none';
                        } else {
                            section.style.display = '';
                        }
                    });

                    // B. Gestion des CARTES MEMBRES (Recherche & Grade)
                    membreCards.forEach(card => {
                        const nom = card.dataset.nom?.toLowerCase() || '';
                        const grade = card.dataset.grade || '';

                        const matchSearch = nom.includes(searchTerm);
                        const matchGrade = !selectedGrade || grade === selectedGrade;

                        // On vérifie si la section parente est visible
                        const sectionParente = card.closest('.equipe-section');
                        const sectionVisible = sectionParente && sectionParente.style.display !== 'none';

                        // Le parent de la carte est le div.col-span-1
                        const cardParent = card.parentElement;

                        if (matchSearch && matchGrade && sectionVisible) {
                            cardParent.style.display = '';
                            card.classList.remove('opacity-50', 'scale-95'); // Suppression des classes d'effet (non présentes dans l'original, mais souvent utilisées pour l'animation)
                        } else {
                            cardParent.style.display = 'none';
                        }
                    });
                }

                // --- ÉCOUTEURS D'ÉVÉNEMENTS ---
                searchInput?.addEventListener('input', filterGlobal);
                gradeFilter?.addEventListener('change', filterGlobal);

                // Quand on change l'équipe, on filtre
                equipeFilter?.addEventListener('change', filterGlobal);

                // Quand on change l'ordre de tri, on trie
                sortOrder?.addEventListener('change', () => {
                    sortEquipes();
                    filterGlobal(); // On filtre après le tri pour mettre à jour l'état visuel
                });

                // --- INITIALISATION ---
                // On lance un tri initial (pour être sûr que c'est A-Z)
                sortEquipes();
                filterGlobal(); // On applique les filtres initiaux
            });
        </script>
<?php
    }

    private function avatar_initiales($prenom, $nom)
    {
        $p = mb_substr($prenom, 0, 1);
        $n = mb_substr($nom, 0, 1);
        return strtoupper($p . $n);
    }
}
