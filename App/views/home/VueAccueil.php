<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/HeroSlider.php';
require_once __DIR__ . '/../components/ActualiteCard.php';
require_once __DIR__ . '/../components/EventCard.php';
require_once __DIR__ . '/../components/LabStats.php';
require_once __DIR__ . '/../components/PartnerCard.php';

class VueAccueil extends VueGenerale
{
    private HeroSlider $hero;
    private array $newsCards = [];
    private array $eventCards = [];
    private LabStats $stats;
    private array $partnerCards = [];

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->hero = new HeroSlider($this->data['actualites_diaporama'] ?? []);

        foreach ($this->data['actualites_recentes'] ?? [] as $actu) {
            $this->newsCards[] = new ActualiteCard($actu);
        }

        $this->stats = new LabStats($this->data['parametres'] ?? []);

        foreach ($this->data['evenements_avenir'] ?? [] as $evt) {
            $this->eventCards[] = new EventCard($evt);
        }

        foreach ($this->data['partenaires'] ?? [] as $part) {
            $this->partnerCards[] = new PartnerCard($part);
        }
    }

    protected function afficher_corps()
    {
?>
        <main class="flex-grow">
            <?php $this->hero->render(); ?>

            <section class="p-20">
                <div class="flex justify-between items-center mb-7">
                    <div>
                        <h2 class="text-3xl font-bold mb-3 font-serif">Actualités récentes</h2>
                        <p class="max-w-xl">Découvrez nos dernières avancées et publications.</p>
                    </div>
                    <a href="actualites/" class="text-sm border border-primary rounded-xl px-4 py-2 hover:bg-primary/10 transition">
                        Toutes les actualités <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php foreach ($this->newsCards as $card) $card->render(); ?>
                </div>
            </section>

            <?php $this->stats->render(); ?>

            <?php if (!empty($this->eventCards)): ?>
                <section class="p-20">
                    <div class="flex justify-between items-center mb-7">
                        <h2 class="text-3xl font-bold font-serif">Événements à venir</h2>
                        <a href="evenements" class="text-sm border border-primary rounded-xl px-4 py-2 hover:bg-primary/10 transition">
                            Tous les événements <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <?php foreach ($this->eventCards as $card) $card->render(); ?>
                    </div>
                </section>
            <?php endif; ?>

            <section class="p-20" style="background-color: #f2f5f6;">
                <h2 class="text-3xl font-bold mb-7 font-serif">Nos Partenaires</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php foreach ($this->partnerCards as $card) $card->render(); ?>
                </div>
            </section>
        </main>
<?php
    }
}
