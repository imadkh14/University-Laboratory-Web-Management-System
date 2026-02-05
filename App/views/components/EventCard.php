<?php
require_once __DIR__ . '/Component.php';

class EventCard extends Component
{
    private array $evt;

    public function __construct(array $evt)
    {
        $this->evt = $evt;
    }

    public function render(): void
    {
        $evt = $this->evt;
        $typeConfig = $this->getTypeConfig($evt['type']);
        $dateEvt = strtotime($evt['date_evenement']);
        $estPasse = $dateEvt < time();
        $estProche = !$estPasse && $dateEvt < strtotime('+7 days');
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col h-full hover:shadow-lg transition-all duration-300 group overflow-hidden <?= $estPasse ? 'opacity-60' : '' ?>">

            <div class="relative p-5 border-b border-gray-100">
                <?php if ($estProche && !$estPasse): ?>
                    <span class="absolute top-4 right-4 bg-red-50 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                        <i class="fas fa-fire mr-1"></i> Bientôt
                    </span>
                <?php elseif ($estPasse): ?>
                    <span class="absolute top-4 right-4 bg-gray-100 text-gray-500 text-xs font-medium px-2.5 py-1 rounded-full">
                        Terminé
                    </span>
                <?php endif; ?>

                <div class="flex items-start gap-4">
                    <div class="bg-<?= $typeConfig['color'] ?>-50 rounded-xl p-3 text-center min-w-[65px]">
                        <div class="text-2xl font-bold text-<?= $typeConfig['color'] ?>-600"><?= date('d', $dateEvt) ?></div>
                        <div class="text-xs font-medium text-<?= $typeConfig['color'] ?>-600 uppercase"><?= $this->getMoisCourt($dateEvt) ?></div>
                    </div>

                    <div class="flex-1 pt-1">
                        <span class="inline-flex items-center gap-1.5 text-<?= $typeConfig['color'] ?>-600 text-xs font-semibold mb-1">
                            <i class="fas <?= $typeConfig['icon'] ?>"></i>
                            <?= $typeConfig['label'] ?>
                        </span>
                        <div class="text-sm text-gray-500">
                            <i class="far fa-clock mr-1"></i>
                            <?= date('H:i', $dateEvt) ?>
                            <span class="text-gray-300 mx-1">•</span>
                            <?= date('Y', $dateEvt) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-5 flex flex-col flex-grow">
                <h3 class="font-bold text-base mb-2 text-gray-900 leading-snug group-hover:text-<?= $typeConfig['color'] ?>-600 transition-colors line-clamp-2">
                    <?= htmlspecialchars($evt['titre']) ?>
                </h3>
                <p class="text-gray-500 text-sm mb-4 line-clamp-2 flex-grow">
                    <?= htmlspecialchars($evt['description'] ?? 'Aucune description disponible.') ?>
                </p>

                <div class="flex items-center gap-3 text-xs text-gray-400 mb-4">
                    <span class="flex items-center gap-1">
                        <i class="fas fa-users"></i>
                        <?= $evt['nb_inscrits'] ?? 0 ?> inscrit<?= ($evt['nb_inscrits'] ?? 0) > 1 ? 's' : '' ?>
                    </span>

                    <span class="text-gray-200">|</span>

                    <?php $estPublic = $evt['est_public'] ?? true; ?>
                    <span class="flex items-center gap-1 <?= $estPublic ? 'text-green-500' : 'text-amber-500' ?>">
                        <i class="fas <?= $estPublic ? 'fa-unlock' : 'fa-lock' ?> text-[10px]"></i>
                        <?= $estPublic ? 'Public' : 'Privé' ?>
                    </span>
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                    <a href="<?= Router::url('/evenements/' . $evt['id']) ?>" class="text-gray-600 text-sm font-medium hover:text-<?= $typeConfig['color'] ?>-600 transition flex items-center gap-1 group/link">
                        Détails <i class="fas fa-arrow-right transform group-hover/link:translate-x-1 transition-transform text-xs"></i>
                    </a>
                    <?php if (!$estPasse): ?>
                        <a href="<?= Router::url('/evenements/' . $evt['id']) ?>" class="bg-<?= $typeConfig['color'] ?>-600 hover:bg-<?= $typeConfig['color'] ?>-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">S'inscrire</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
<?php
    }

    private function getTypeConfig(string $type): array
    {
        $configs = [
            'conference' => ['label' => 'Conférence', 'icon' => 'fa-microphone', 'color' => 'blue'],
            'seminaire'  => ['label' => 'Séminaire', 'icon' => 'fa-chalkboard-teacher', 'color' => 'purple'],
            'atelier'    => ['label' => 'Atelier', 'icon' => 'fa-tools', 'color' => 'green'],
            'soutenance' => ['label' => 'Soutenance', 'icon' => 'fa-graduation-cap', 'color' => 'amber']
        ];
        return $configs[$type] ?? ['label' => ucfirst($type), 'icon' => 'fa-calendar', 'color' => 'gray'];
    }

    private function getMoisCourt(int $timestamp): string
    {
        $mois = [1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr', 5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Aoû', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc'];
        return $mois[(int)date('n', $timestamp)];
    }
}
