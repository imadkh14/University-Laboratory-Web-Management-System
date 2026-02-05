<?php
require_once __DIR__ . '/../VueGenerale.php';

class VuePublicationDetail extends VueGenerale
{
    protected function afficher_corps()
    {
        $pub = $this->data['publication'];
        $auteurs = $this->data['auteurs'];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-4xl">

                <div class="mb-6">
                    <a href="/LabApp/publications" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition w-fit">
                        <i class="fas fa-arrow-left"></i> Retour aux publications
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Header -->
                    <div class="p-8 border-b border-gray-100 bg-gradient-to-r from-white to-gray-50">
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 uppercase tracking-wide">
                                <?= htmlspecialchars($pub['type']) ?>
                            </span>
                            <?php if (!empty($pub['domaine'])): ?>
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 uppercase tracking-wide">
                                    <?= htmlspecialchars($pub['domaine']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h1 class="text-3xl font-bold text-gray-900 font-serif mb-4 leading-tight">
                            <?= htmlspecialchars($pub['titre']) ?>
                        </h1>

                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <i class="far fa-calendar-alt"></i>
                                <?= date('d/m/Y', strtotime($pub['date_publication'])) ?>
                            </span>
                            <?php if (!empty($pub['doi'])): ?>
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-link"></i>
                                    DOI: <?= htmlspecialchars($pub['doi']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="md:col-span-2 space-y-8">
                            <section>
                                <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-2">
                                    <i class="fas fa-align-left text-secondary"></i> Résumé
                                </h3>
                                <div class="prose text-gray-600 leading-relaxed text-justify">
                                    <?= nl2br(htmlspecialchars($pub['resume'] ?? 'Aucun résumé disponible.')) ?>
                                </div>
                            </section>

                            <?php if (!empty($pub['url_fichier'])): ?>
                                <section>
                                    <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-2">
                                        <i class="fas fa-file-pdf text-red-500"></i> Document joint
                                    </h3>
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded bg-red-100 flex items-center justify-center text-red-600">
                                                <i class="fas fa-file-pdf text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800 text-sm">Fichier complet</p>
                                                <p class="text-xs text-gray-500">Format PDF</p>
                                            </div>
                                        </div>
                                        <a href="/LabApp/public/<?= $pub['url_fichier'] ?>" target="_blank" class="px-4 py-2 bg-white border border-gray-300 rounded text-sm font-bold text-gray-700 hover:bg-gray-50 hover:text-primary transition">
                                            Télécharger
                                        </a>
                                    </div>
                                </section>
                            <?php endif; ?>
                        </div>

                        <aside class="space-y-6">
                            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">
                                    Auteurs
                                </h3>
                                <ul class="space-y-3">
                                    <?php foreach ($auteurs as $auteur): ?>
                                        <li class="flex items-center gap-3">
                                            <?php if (!empty($auteur['url_photo'])): ?>
                                                <img src="/LabApp/public/<?= $auteur['url_photo'] ?>" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                                            <?php else: ?>
                                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs font-bold">
                                                    <?= strtoupper(substr($auteur['prenom'], 0, 1) . substr($auteur['nom'], 0, 1)) ?>
                                                </div>
                                            <?php endif; ?>
                                            <span class="text-sm font-medium text-gray-700">
                                                <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <?php if (isset($_SESSION['user_id']) && ($_SESSION['user_role'] === 'admin' || in_array($_SESSION['user_id'], array_column($auteurs, 'id')))): ?>
                                <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                                    <h3 class="text-sm font-bold text-blue-900 uppercase tracking-wider mb-4">
                                        Administration
                                    </h3>
                                    <div class="flex flex-col gap-2">
                                        <a href="/LabApp/publications/<?= $pub['id'] ?>/edit" class="w-full text-center px-4 py-2 bg-white border border-blue-200 rounded text-sm font-bold text-blue-700 hover:bg-blue-50 transition">
                                            <i class="fas fa-edit mr-1"></i> Modifier
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
