<?php

require_once __DIR__ . '/../../VueGenerale.php';

class VueGestionParametres extends VueGenerale
{
    private $parametres;
    private $groupes;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->parametres = $data['parametres'] ?? [];
        $this->groupes = $this->grouperParametres();
    }

    /**
     * Groupe les paramètres par catégorie
     */
    private function grouperParametres()
    {
        return [
            'identite' => [
                'titre' => 'Identité du Laboratoire',
                'icon' => 'fa-building',
                'color' => 'blue',
                'params' => ['nom_laboratoire', 'titre', 'presentation_labo', 'logo_laboratoire']
            ],
            'universite' => [
                'titre' => 'Université / Institution',
                'icon' => 'fa-university',
                'color' => 'purple',
                'params' => ['nom_universite', 'url_site_universite', 'logo_universite', 'lieu_univ']
            ],
            'contact' => [
                'titre' => 'Informations de Contact',
                'icon' => 'fa-address-card',
                'color' => 'green',
                'params' => ['email_contact', 'num_phone', 'map']
            ],
            'reseaux' => [
                'titre' => 'Réseaux Sociaux',
                'icon' => 'fa-share-alt',
                'color' => 'pink',
                'params' => ['facebook', 'linkdin']
            ],
            'stats' => [
                'titre' => 'Statistiques Affichées',
                'icon' => 'fa-chart-bar',
                'color' => 'amber',
                'params' => ['Chercheurs', 'Publications', 'Projets', 'Prix']
            ]
        ];
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-8">
            <div class="container mx-auto px-4 max-w-6xl">

                <?php $this->afficher_header(); ?>

                <?php $this->afficher_flash_message(); ?>

                <!-- Onglets -->
                <div class="mb-6">
                    <nav class="flex space-x-4 border-b border-gray-200">
                        <button onclick="showTab('parametres')" id="tab-parametres"
                            class="tab-btn px-4 py-3 text-sm font-medium border-b-2 border-blue-500 text-blue-600">
                            <i class="fas fa-cog mr-2"></i>Paramètres
                        </button>
                        <button onclick="showTab('apparence')" id="tab-apparence"
                            class="tab-btn px-4 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-palette mr-2"></i>Apparence
                        </button>
                        <button onclick="showTab('actualites')" id="tab-actualites"
                            class="tab-btn px-4 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-newspaper mr-2"></i>Actualités
                        </button>
                        <button onclick="showTab('sauvegarde')" id="tab-sauvegarde"
                            class="tab-btn px-4 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-database mr-2"></i>Sauvegarde
                        </button>
                    </nav>
                </div>

                <!-- Contenu Paramètres -->
                <div id="content-parametres" class="tab-content">
                    <form action="/LabApp/admin/parametres" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="update_params">

                        <?php foreach ($this->groupes as $key => $groupe): ?>
                            <?php $this->afficher_groupe($key, $groupe); ?>
                        <?php endforeach; ?>

                        <div class="flex justify-end mt-6">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Contenu Apparence -->
                <div id="content-apparence" class="tab-content hidden">
                    <?php $this->afficher_section_apparence(); ?>
                </div>

                <!-- Contenu Actualités -->
                <div id="content-actualites" class="tab-content hidden">
                    <?php $this->afficher_section_actualites(); ?>
                </div>

                <!-- Contenu Sauvegarde -->
                <div id="content-sauvegarde" class="tab-content hidden">
                    <?php $this->afficher_section_sauvegarde(); ?>
                </div>

            </div>
        </div>

        <?php $this->afficher_scripts(); ?>
    <?php
    }

    private function afficher_header()
    {
    ?>
        <div class="mb-10 text-center">
            <span class="inline-block bg-gray-100 rounded-full px-3 py-1 text-xs font-semibold text-gray-800 mb-2">
                Administration
            </span>
            <h1 class="font-serif text-4xl font-bold text-primary mb-3">Paramètres Généraux</h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm mb-6">
                Configurez l'identité du site, personnalisez l'apparence et gérez les sauvegardes de la base de données.
            </p>

            <div class="flex justify-center gap-4">
                <a href="/LabApp/admin" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 border border-transparent hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-arrow-left"></i> Tableau de bord
                </a>
            </div>
        </div>
        <?php
    }

    private function afficher_flash_message()
    {
        if (isset($_SESSION['flash_message'])):
            $type = $_SESSION['flash_type'] ?? 'success';
            $bgColor = $type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
            $icon = $type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        ?>
            <div class="<?= $bgColor ?> border px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas <?= $icon ?> mr-3"></i>
                <?= htmlspecialchars($_SESSION['flash_message']) ?>
            </div>
        <?php
            unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        endif;
    }

    private function afficher_groupe($key, $groupe)
    {
        $colorClasses = [
            'blue' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'icon' => 'text-blue-600', 'title' => 'text-blue-800'],
            'purple' => ['bg' => 'bg-purple-50', 'border' => 'border-purple-200', 'icon' => 'text-purple-600', 'title' => 'text-purple-800'],
            'green' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'icon' => 'text-green-600', 'title' => 'text-green-800'],
            'pink' => ['bg' => 'bg-pink-50', 'border' => 'border-pink-200', 'icon' => 'text-pink-600', 'title' => 'text-pink-800'],
            'amber' => ['bg' => 'bg-amber-50', 'border' => 'border-amber-200', 'icon' => 'text-amber-600', 'title' => 'text-amber-800'],
        ];
        $colors = $colorClasses[$groupe['color']] ?? $colorClasses['blue'];
        ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <div class="<?= $colors['bg'] ?> <?= $colors['border'] ?> border-b px-6 py-4">
                <h2 class="text-lg font-semibold <?= $colors['title'] ?> flex items-center gap-2">
                    <i class="fas <?= $groupe['icon'] ?> <?= $colors['icon'] ?>"></i>
                    <?= $groupe['titre'] ?>
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($groupe['params'] as $paramKey): ?>
                        <?php $this->afficher_champ($paramKey); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    }

    private function afficher_champ($key)
    {
        $value = $this->parametres[$key] ?? '';
        $labels = [
            'nom_laboratoire' => 'Nom du laboratoire',
            'titre' => 'Titre du site',
            'presentation_labo' => 'Présentation',
            'logo_laboratoire' => 'Logo du laboratoire',
            'nom_universite' => 'Nom de l\'université',
            'url_site_universite' => 'URL du site université',
            'logo_universite' => 'Logo de l\'université',
            'lieu_univ' => 'Adresse',
            'email_contact' => 'Email de contact',
            'num_phone' => 'Téléphone',
            'map' => 'URL Google Maps (embed)',
            'facebook' => 'Page Facebook',
            'linkdin' => 'Page LinkedIn',
            'Chercheurs' => 'Nombre de chercheurs',
            'Publications' => 'Nombre de publications',
            'Projets' => 'Nombre de projets',
            'Prix' => 'Nombre de prix'
        ];
        $label = $labels[$key] ?? $key;

        // Détecter le type de champ
        $isTextarea = in_array($key, ['presentation_labo', 'map']);
        $isFile = in_array($key, ['logo_laboratoire', 'logo_universite']);
        $isNumber = in_array($key, ['Chercheurs', 'Publications', 'Projets', 'Prix']);
        $isUrl = in_array($key, ['url_site_universite', 'facebook', 'linkdin']);

        if ($isFile):
        ?>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2"><?= $label ?></label>
                <div class="flex items-center gap-4">
                    <?php if (!empty($value)): ?>
                        <img src="/LabApp/public/<?= htmlspecialchars($value) ?>"
                            alt="<?= $label ?>"
                            class="h-16 w-auto object-contain bg-gray-100 rounded-lg p-2">
                    <?php endif; ?>
                    <div class="flex-1">
                        <input type="file" name="file_<?= $key ?>" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <input type="hidden" name="<?= $key ?>" value="<?= htmlspecialchars($value) ?>">
                        <p class="text-xs text-gray-500 mt-1">Formats acceptés: JPG, PNG, GIF. Max 2MB.</p>
                    </div>
                </div>
            </div>
        <?php
        elseif ($isTextarea):
        ?>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2"><?= $label ?></label>
                <textarea name="<?= $key ?>" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="<?= $label ?>"><?= htmlspecialchars($value) ?></textarea>
            </div>
        <?php
        elseif ($isNumber):
        ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2"><?= $label ?></label>
                <input type="number" name="<?= $key ?>" value="<?= htmlspecialchars($value) ?>" min="0"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        <?php
        else:
        ?>
            <div <?= $isUrl ? 'class="md:col-span-2"' : '' ?>>
                <label class="block text-sm font-medium text-gray-700 mb-2"><?= $label ?></label>
                <input type="<?= $isUrl ? 'url' : 'text' ?>" name="<?= $key ?>" value="<?= htmlspecialchars($value) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="<?= $label ?>">
            </div>
        <?php
        endif;
    }

    private function afficher_section_apparence()
    {
        ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-purple-50 border-b border-purple-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-purple-800 flex items-center gap-2">
                    <i class="fas fa-palette text-purple-600"></i>
                    Personnalisation de l'Apparence
                </h2>
            </div>
            <div class="p-6">
                <form action="/LabApp/admin/parametres" method="POST">
                    <input type="hidden" name="action" value="update_theme">

                    <!-- Couleur Principale -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-palette mr-2"></i>Couleur Principale (Header, Footer, Boutons)
                        </label>
                        <div class="grid grid-cols-5 gap-4">
                            <?php
                            $primaryColors = [
                                '#193366' => 'Bleu Original',
                                '#1e3a5f' => 'Bleu Marine',
                                '#334155' => 'Ardoise',
                                '#374151' => 'Anthracite',
                                '#312e81' => 'Indigo',
                                '#065f46' => 'Émeraude',
                                '#134e4a' => 'Sarcelle',
                                '#7f1d1d' => 'Bordeaux',
                                '#581c87' => 'Violet',
                                '#1f2937' => 'Graphite'
                            ];
                            $currentPrimary = $this->parametres['theme_primary'] ?? '#193366';
                            foreach ($primaryColors as $hex => $label):
                            ?>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="theme_primary" value="<?= $hex ?>"
                                        class="sr-only peer" <?= $currentPrimary === $hex ? 'checked' : '' ?>>
                                    <div class="flex flex-col items-center p-3 rounded-lg border-2 border-transparent peer-checked:border-gray-800 peer-checked:bg-gray-50 hover:bg-gray-50 transition-all">
                                        <div class="w-12 h-12 rounded-full shadow-md mb-2"
                                            style="background-color: <?= $hex ?>"></div>
                                        <span class="text-xs text-gray-600 font-medium text-center"><?= $label ?></span>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Couleur Secondaire -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-fill-drip mr-2"></i>Couleur Secondaire (Liens, Accents, Hover)
                        </label>
                        <div class="grid grid-cols-5 gap-4">
                            <?php
                            $secondaryColors = [
                                '#24a89d' => 'Turquoise Original',
                                '#2d5a87' => 'Bleu Acier',
                                '#047857' => 'Vert Forêt',
                                '#0f766e' => 'Teal',
                                '#4338ca' => 'Indigo Vif',
                                '#7c3aed' => 'Violet Vif',
                                '#dc2626' => 'Rouge Vif',
                                '#ea580c' => 'Orange',
                                '#ca8a04' => 'Or',
                                '#475569' => 'Gris Bleuté'
                            ];
                            $currentSecondary = $this->parametres['theme_secondary'] ?? '#24a89d';
                            foreach ($secondaryColors as $hex => $label):
                            ?>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="theme_secondary" value="<?= $hex ?>"
                                        class="sr-only peer" <?= $currentSecondary === $hex ? 'checked' : '' ?>>
                                    <div class="flex flex-col items-center p-3 rounded-lg border-2 border-transparent peer-checked:border-gray-800 peer-checked:bg-gray-50 hover:bg-gray-50 transition-all">
                                        <div class="w-12 h-12 rounded-full shadow-md mb-2"
                                            style="background-color: <?= $hex ?>"></div>
                                        <span class="text-xs text-gray-600 font-medium text-center"><?= $label ?></span>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Mode sombre -->
                    <div class="mb-6">
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <span class="text-sm font-medium text-gray-700">Mode sombre</span>
                                <p class="text-xs text-gray-500">Activer le thème sombre pour l'interface</p>
                            </div>
                            <div class="relative">
                                <input type="checkbox" name="dark_mode" id="dark_mode" class="sr-only peer"
                                    <?= ($this->parametres['dark_mode'] ?? '0') === '1' ? 'checked' : '' ?>>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </div>
                        </label>
                    </div>

                    <!-- Police pour le Texte (Sans-serif) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-font mr-2"></i>Police pour le Texte (Corps, paragraphes)
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <?php
                            $fontsSans = [
                                'Source Sans 3' => 'Source Sans 3 (Défaut)',
                                'Inter' => 'Inter',
                                'Roboto' => 'Roboto',
                                'Open Sans' => 'Open Sans',
                                'Lato' => 'Lato',
                                'Poppins' => 'Poppins'
                            ];
                            $currentFontSans = $this->parametres['font_sans'] ?? 'Source Sans 3';
                            foreach ($fontsSans as $font => $label):
                            ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="font_sans" value="<?= $font ?>"
                                        class="sr-only peer" <?= $currentFontSans === $font ? 'checked' : '' ?>>
                                    <div class="p-4 rounded-lg border-2 border-transparent peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:bg-gray-50 transition-all text-center">
                                        <span class="text-lg" style="font-family: '<?= $font ?>', sans-serif;"><?= $label ?></span>
                                        <p class="text-xs text-gray-500 mt-1" style="font-family: '<?= $font ?>', sans-serif;">Exemple de texte</p>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Police pour les Titres (Serif) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-heading mr-2"></i>Police pour les Titres
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <?php
                            $fontsSerif = [
                                'Playfair Display' => 'Playfair Display (Défaut)',
                                'Merriweather' => 'Merriweather',
                                'Lora' => 'Lora',
                                'Crimson Text' => 'Crimson Text',
                                'Libre Baskerville' => 'Libre Baskerville',
                                'Source Serif Pro' => 'Source Serif Pro'
                            ];
                            $currentFontSerif = $this->parametres['font_serif'] ?? 'Playfair Display';
                            foreach ($fontsSerif as $font => $label):
                            ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="font_serif" value="<?= $font ?>"
                                        class="sr-only peer" <?= $currentFontSerif === $font ? 'checked' : '' ?>>
                                    <div class="p-4 rounded-lg border-2 border-transparent peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:bg-gray-50 transition-all text-center">
                                        <span class="text-lg font-semibold" style="font-family: '<?= $font ?>', serif;"><?= $label ?></span>
                                        <p class="text-xs text-gray-500 mt-1" style="font-family: '<?= $font ?>', serif;">Titre Exemple</p>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition flex items-center gap-2">
                            <i class="fas fa-save"></i>
                            Enregistrer le thème
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php
    }

    private function afficher_section_actualites()
    {
        $actualites = $this->data['actualites'] ?? [];
    ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-blue-50 border-b border-blue-200 px-6 py-4 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-blue-800 flex items-center gap-2">
                    <i class="fas fa-newspaper text-blue-600"></i>
                    Gestion des Actualités
                </h2>
                <a href="/LabApp/admin/actualites/create" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> Ajouter
                </a>
            </div>
            <div class="p-6">
                <?php if (empty($actualites)): ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-newspaper text-4xl mb-3"></i>
                        <p>Aucune actualité enregistrée.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-xs font-bold text-gray-500 uppercase border-b border-gray-200">
                                    <th class="py-3 px-4">Titre</th>
                                    <th class="py-3 px-4">Type</th>
                                    <th class="py-3 px-4 text-center">Diaporama</th>
                                    <th class="py-3 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                <?php foreach ($actualites as $actu): ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-3 px-4 font-medium text-gray-800">
                                            <?= htmlspecialchars($actu['titre']) ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-1 rounded-full text-xs font-bold 
                                                <?= $actu['type'] === 'publication' ? 'bg-purple-100 text-purple-700' : ($actu['type'] === 'evenement' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700') ?>">
                                                <?= ucfirst($actu['type']) ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <form action="/LabApp/admin/actualites/<?= $actu['id'] ?>/toggle-diaporama" method="POST">
                                                <button type="submit" class="text-lg transition transform hover:scale-110 focus:outline-none 
                                                    <?= $actu['diaporama'] ? 'text-yellow-400 hover:text-yellow-500' : 'text-gray-300 hover:text-yellow-400' ?>"
                                                    title="<?= $actu['diaporama'] ? 'Retirer du diaporama' : 'Ajouter au diaporama' ?>">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="/LabApp/actualites/<?= $actu['id'] ?>" target="_blank" class="text-gray-400 hover:text-blue-600 transition" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="/LabApp/admin/actualites/<?= $actu['id'] ?>/edit" class="text-gray-400 hover:text-green-600 transition" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="/LabApp/admin/actualites/<?= $actu['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer cette actualité ?');" class="inline">
                                                    <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Supprimer">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php
    }

    private function afficher_section_sauvegarde()
    {
    ?>
        <div class="space-y-6">
            <!-- Sauvegarde -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-green-50 border-b border-green-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-green-800 flex items-center gap-2">
                        <i class="fas fa-download text-green-600"></i>
                        Sauvegarde de la Base de Données
                    </h2>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4">
                        Téléchargez une copie complète de la base de données du laboratoire.
                        Ce fichier SQL peut être utilisé pour restaurer les données en cas de problème.
                    </p>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center text-green-700">
                            <i class="fas fa-info-circle mr-2"></i>
                            <span class="text-sm">La sauvegarde inclut : utilisateurs, publications, projets, équipes, équipements, événements et paramètres.</span>
                        </div>
                    </div>
                    <form action="/LabApp/admin/parametres/backup" method="POST">
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition flex items-center gap-2">
                            <i class="fas fa-download"></i>
                            Télécharger la sauvegarde
                        </button>
                    </form>
                </div>
            </div>

            <!-- Restauration -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-amber-50 border-b border-amber-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-amber-800 flex items-center gap-2">
                        <i class="fas fa-upload text-amber-600"></i>
                        Restauration de la Base de Données
                    </h2>
                </div>
                <div class="p-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <div class="flex items-start text-red-700">
                            <i class="fas fa-exclamation-triangle mr-2 mt-0.5"></i>
                            <div class="text-sm">
                                <strong>Attention !</strong> La restauration remplacera toutes les données actuelles.
                                Cette action est irréversible. Assurez-vous d'avoir une sauvegarde récente avant de procéder.
                            </div>
                        </div>
                    </div>
                    <form action="/LabApp/admin/parametres/restore" method="POST" enctype="multipart/form-data"
                        onsubmit="return confirm('Êtes-vous sûr de vouloir restaurer la base de données ? Toutes les données actuelles seront remplacées.');">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fichier de sauvegarde (.sql)</label>
                            <input type="file" name="backup_file" accept=".sql" required
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                        </div>
                        <button type="submit"
                            class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-6 rounded-lg transition flex items-center gap-2">
                            <i class="fas fa-upload"></i>
                            Restaurer la base de données
                        </button>
                    </form>
                </div>
            </div>

            <!-- Historique des sauvegardes -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-history text-gray-600"></i>
                        Historique des Sauvegardes
                    </h2>
                </div>
                <div class="p-6">
                    <?php
                    $backups = $this->data['backups'] ?? [];
                    if (empty($backups)):
                    ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-folder-open text-4xl mb-3"></i>
                            <p>Aucune sauvegarde enregistrée</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-2">
                            <?php foreach ($backups as $backup): ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-file-archive text-gray-400"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-700"><?= htmlspecialchars($backup['name']) ?></p>
                                            <p class="text-xs text-gray-500"><?= $backup['date'] ?> - <?= $backup['size'] ?></p>
                                        </div>
                                    </div>
                                    <a href="/LabApp/admin/parametres/download/<?= urlencode($backup['name']) ?>"
                                        class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php
    }

    private function afficher_scripts()
    {
    ?>
        <script>
            function showTab(tabName) {
                // Cacher tous les contenus
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.add('hidden');
                });

                // Désactiver tous les boutons
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.classList.remove('border-blue-500', 'text-blue-600');
                    btn.classList.add('border-transparent', 'text-gray-500');
                });

                // Afficher le contenu sélectionné
                document.getElementById('content-' + tabName).classList.remove('hidden');

                // Activer le bouton sélectionné
                const activeBtn = document.getElementById('tab-' + tabName);
                activeBtn.classList.remove('border-transparent', 'text-gray-500');
                activeBtn.classList.add('border-blue-500', 'text-blue-600');
            }
        </script>
<?php
    }
}
