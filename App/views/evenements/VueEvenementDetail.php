<?php

require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/FlashMessage.php';
require_once __DIR__ . '/../components/EventHeader.php';
require_once __DIR__ . '/../components/ParticipantsSection.php';
require_once __DIR__ . '/../components/EventInfos.php';
require_once __DIR__ . '/../components/MiniEventCard.php';

class VueEvenementDetail extends VueGenerale
{
    private array $evt;
    private int $dateEvt;
    private array $typeConfig;
    private bool $estPasse;
    private int $nbInscrits;

    public function __construct(array $data)
    {
        parent::__construct($data); 

        $this->evt = $this->data['evenement'];
        $this->dateEvt = strtotime($this->evt['date_evenement']);
        $this->typeConfig = $this->getTypeConfig($this->evt['type']);
        $this->estPasse = $this->dateEvt < time();
        $this->nbInscrits = $this->data['nb_inscrits'] ?? 0;
    }

    protected function afficher_corps()
    {
        $header = new EventHeader(
            $this->evt,
            $this->typeConfig,
            $this->dateEvt,
            $this->estPasse,
            $this->nbInscrits,
            $this->getMoisComplet($this->dateEvt),
            $this->formatDateComplete($this->dateEvt)
        );
?>
        <div class="bg-gray-50 min-h-screen">

            <?php $header->render(); ?>

            <div class="container mx-auto px-4 py-10">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-8">

                        <?php

                        (new FlashMessage($this->data['message'] ?? '', $this->data['messageType'] ?? ''))->render();
                        ?>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                                <i class="fas fa-info-circle text-secondary"></i>
                                À propos de cet événement
                            </h2>
                            <div class="prose prose-gray max-w-none">
                                <?php if (!empty($this->evt['contenu'])): ?>
                                    <?= nl2br(htmlspecialchars($this->evt['contenu'])) ?>
                                <?php else: ?>
                                    <p class="text-gray-500 italic">Aucune description détaillée disponible.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php

                        $participants = new ParticipantsSection($this->data['inscrits'] ?? [], $this->nbInscrits);
                        $participants->render();
                        ?>
                    </div>

                    <div class="space-y-6">
                        <?php
                        $infos = new EventInfos(
                            $this->evt,
                            $this->dateEvt,
                            $this->formatDateComplete($this->dateEvt),
                            $this->nbInscrits,
                            $this->estPasse,
                            $this->data['user_connecte'] ?? null,
                            $this->data['est_inscrit'] ?? false
                        );
                        $infos->render();
                        ?>
                    </div>
                </div>

                <?php if (!empty($this->data['evenements_similaires'])): ?>
                    <div class="mt-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 font-serif">Événements similaires</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <?php foreach ($this->data['evenements_similaires'] as $sim):
                                $dateSim = strtotime($sim['date_evenement']);
                                (new MiniEventCard(
                                    $sim,
                                    $this->getTypeConfig($sim['type']),
                                    $dateSim,
                                    $this->getMoisCourt($dateSim)
                                ))->render();
                            endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
<?php
    }

    /* --- Méthodes utilitaires --- */

    private function getTypeConfig(string $type): array
    {
        $configs = [
            'conference' => ['label' => 'Conférence', 'icon' => 'fa-microphone', 'gradient' => 'from-blue-600 to-blue-800'],
            'seminaire'  => ['label' => 'Séminaire', 'icon' => 'fa-chalkboard-teacher', 'gradient' => 'from-purple-600 to-purple-800'],
            'atelier'    => ['label' => 'Atelier', 'icon' => 'fa-tools', 'gradient' => 'from-green-600 to-green-800'],
            'soutenance' => ['label' => 'Soutenance', 'icon' => 'fa-graduation-cap', 'gradient' => 'from-amber-600 to-amber-800']
        ];
        return $configs[$type] ?? ['label' => ucfirst($type), 'icon' => 'fa-calendar', 'gradient' => 'from-gray-600 to-gray-800'];
    }

    private function formatDateComplete(int $ts): string
    {
        $jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $mois = [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        return $jours[date('w', $ts)] . ' ' . date('d', $ts) . ' ' . $mois[(int)date('n', $ts)] . ' ' . date('Y', $ts);
    }

    private function getMoisComplet(int $ts): string
    {
        $mois = [1 => 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
        return $mois[(int)date('n', $ts)];
    }

    private function getMoisCourt(int $ts): string
    {
        $mois = [1 => 'Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
        return $mois[(int)date('n', $ts)];
    }
}
