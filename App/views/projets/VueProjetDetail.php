<?php

require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/PublicationCard.php';
require_once __DIR__ . '/../components/TeamSidebar.php';
require_once __DIR__ . '/../components/PartnerSidebar.php';

class VueProjetDetail extends VueGenerale
{
    protected function afficher_corps()
    {
        $p = $this->data['projet'];
        $membres = $this->data['membres'];
        $publications = $this->data['publications'];
        $partenaires = $this->data['partenaires'] ?? [];

        // Calcul avancement pour la barre de progression
        $avancement = $p['avancement'] ?? 0;
?>
        <div class="bg-white min-h-screen pb-12">

            <?php $this->afficher_en_tete_projet($p, $avancement); ?>

            <div class="container mx-auto px-4 py-12">
                <div class="flex flex-col lg:flex-row gap-12">

                    <div class="lg:w-2/3 space-y-12">

                        <section>
                            <h2 class="text-2xl font-bold text-gray-800 mb-4 font-serif border-b pb-2">Description du projet</h2>
                            <div class="prose text-gray-600 leading-relaxed text-justify">
                                <p><?= nl2br(htmlspecialchars($p['description'] ?? 'Aucune description disponible.')) ?></p>
                            </div>
                        </section>

                        <section>
                            <h2 class="text-2xl font-bold text-gray-800 mb-6 font-serif border-b pb-2 flex items-center gap-2">
                                <i class="fas fa-book-open text-secondary"></i> Publications associées
                            </h2>

                            <?php if (empty($publications)): ?>
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center text-gray-500 italic">
                                    Aucune publication n'est encore associée à ce projet.
                                </div>
                            <?php else: ?>
                                <div class="grid grid-cols-1 gap-4">
                                    <?php foreach ($publications as $pub): ?>
                                        <?php
                                        $card = new PublicationCard($pub, false);
                                        $card->render();
                                        ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>
                    </div>

                    <aside class="lg:w-1/3 space-y-8">
                        <?php
                        $team = new TeamSidebar($p, $membres);
                        $team->render();

                        $partners = new PartnerSidebar($partenaires);
                        $partners->render();
                        ?>
                    </aside>

                </div>
            </div>
        </div>
    <?php
    }

    private function afficher_en_tete_projet(array $p, int $avancement)
    {
    ?>
        <div class="bg-primary text-white py-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div>
            <div class="container mx-auto px-4 relative z-10">
                <a href="../projets" class="inline-flex items-center text-gray-300 hover:text-white mb-6 transition text-sm">
                    <i class="fas fa-arrow-left mr-2"></i> Retour au catalogue
                </a>

                <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                    <div>
                        <span class="bg-secondary/30 border-1 border-secondary px-4 rounded-full text-secondary text-sm font-medium mb-4">
                            <?= htmlspecialchars($p['theme'] ?? 'Projet') ?>
                        </span>
                        <h1 class="text-3xl md:text-5xl font-bold font-serif mb-4 leading-tight">
                            <?= htmlspecialchars($p['titre']) ?>
                        </h1>
                        <div class="flex items-center gap-6 text-gray-200 text-sm md:text-base">
                            <span>
                                <i class="far fa-calendar-alt text-secondary mr-1"></i>
                                <?= !empty($p['date_debut']) ? date('d/m/Y', strtotime($p['date_debut'])) : 'N/A' ?>
                                -
                                <?= !empty($p['date_fin']) ? date('d/m/Y', strtotime($p['date_fin'])) : 'En cours' ?>
                            </span>

                            <span><i class="fas fa-wallet text-secondary mr-2"></i> <?= htmlspecialchars($p['type_financement'] ?? 'Non spécifié') ?></span>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/20 w-full md:w-64">
                        <div class="flex justify-between text-sm mb-1">
                            <span>Avancement</span>
                            <span class="font-bold"><?= $avancement ?>%</span>
                        </div>
                        <div class="w-full bg-black/20 rounded-full h-2.5">
                            <div class="bg-secondary h-2.5 rounded-full transition-all duration-1000" style="width: <?= $avancement ?>%"></div>
                        </div>
                        <div class="mt-2 text-xs text-gray-300">
                            Statut: <span class="uppercase font-semibold text-white"><?= htmlspecialchars(str_replace('_', ' ', $p['statut'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
