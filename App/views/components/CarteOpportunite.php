<?php
require_once __DIR__ . '/Component.php';

class CarteOpportunite extends Component
{
    private array $opportunite;

    public function __construct(array $opportunite)
    {
        $this->opportunite = $opportunite;
    }

    public function render(): void
    {
        $opp = $this->opportunite;

        // Configuration des types
        $typeConfig = [
            'stage'         => ['icon' => 'fa-user-graduate', 'color' => 'blue',   'label' => 'Stage'],
            'these'         => ['icon' => 'fa-graduation-cap', 'color' => 'purple', 'label' => 'Thèse'],
            'bourse'        => ['icon' => 'fa-award',         'color' => 'green',  'label' => 'Bourse'],
            'collaboration' => ['icon' => 'fa-handshake',     'color' => 'orange', 'label' => 'Collaboration']
        ];

        $type = $opp['type'] ?? 'stage';
        $config = $typeConfig[$type] ?? $typeConfig['stage'];

        // Vérifier si l'opportunité est expirée
        $estExpiree = !empty($opp['date_limite']) && strtotime($opp['date_limite']) < time();

        // Calculer les jours restants
        $joursRestants = null;
        if (!empty($opp['date_limite']) && !$estExpiree) {
            $joursRestants = ceil((strtotime($opp['date_limite']) - time()) / 86400);
        }
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col h-full hover:shadow-xl transition-all duration-300 group overflow-hidden <?= $estExpiree ? 'opacity-60' : '' ?>">

            <!-- Header avec icône et type -->
            <div class="relative p-6 bg-gradient-to-br from-<?= $config['color'] ?>-50 to-<?= $config['color'] ?>-100 border-b border-gray-100">
                <div class="flex items-start justify-between">
                    <div class="w-14 h-14 rounded-xl bg-<?= $config['color'] ?>-500 flex items-center justify-center shadow-lg">
                        <i class="fas <?= $config['icon'] ?> text-2xl text-white"></i>
                    </div>
                    <span class="bg-white/90 backdrop-blur-sm text-<?= $config['color'] ?>-600 text-xs font-bold px-3 py-1 rounded-full shadow-sm border border-<?= $config['color'] ?>-200">
                        <?= htmlspecialchars($config['label']) ?>
                    </span>
                </div>

                <?php if ($estExpiree): ?>
                    <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                        Expirée
                    </div>
                <?php elseif ($joursRestants !== null && $joursRestants <= 7): ?>
                    <div class="absolute top-3 left-3 bg-orange-500 text-white text-xs font-bold px-2 py-1 rounded animate-pulse">
                        <?= $joursRestants ?> jour<?= $joursRestants > 1 ? 's' : '' ?> restant<?= $joursRestants > 1 ? 's' : '' ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Contenu -->
            <div class="p-6 flex flex-col flex-grow">
                <h3 class="font-bold text-lg mb-3 font-serif text-gray-900 leading-tight group-hover:text-<?= $config['color'] ?>-600 transition-colors line-clamp-2">
                    <?= htmlspecialchars($opp['titre']) ?>
                </h3>

                <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-grow">
                    <?= htmlspecialchars($opp['description'] ?? 'Aucune description disponible.') ?>
                </p>

                <!-- Métadonnées -->
                <div class="space-y-2 mb-4">
                    <?php if (!empty($opp['date_limite'])): ?>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-clock mr-2 text-<?= $estExpiree ? 'red' : $config['color'] ?>-500"></i>
                            <span>Date limite : <strong class="<?= $estExpiree ? 'text-red-600' : '' ?>"><?= date('d/m/Y', strtotime($opp['date_limite'])) ?></strong></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($opp['email_contact'])): ?>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-envelope mr-2 text-<?= $config['color'] ?>-500"></i>
                            <a href="mailto:<?= htmlspecialchars($opp['email_contact']) ?>" class="hover:text-<?= $config['color'] ?>-600 transition truncate">
                                <?= htmlspecialchars($opp['email_contact']) ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Footer -->
                <div class="pt-4 border-t border-gray-100 flex justify-between items-center mt-auto">
                    <span class="text-xs text-gray-400 font-medium">
                        <i class="far fa-calendar-alt mr-1 text-<?= $config['color'] ?>-400"></i>
                        <?= isset($opp['date_publication']) ? date('d/m/Y', strtotime($opp['date_publication'])) : 'Récent' ?>
                    </span>

                    <div class="flex items-center gap-2">
                        <?php if (!empty($opp['url_fichier'])): ?>
                            <a href="<?= htmlspecialchars($opp['url_fichier']) ?>" target="_blank"
                                class="text-<?= $config['color'] ?>-500 hover:text-<?= $config['color'] ?>-700 transition" title="Télécharger">
                                <i class="fas fa-download"></i>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($opp['email_contact']) && !$estExpiree): ?>
                            <a href="mailto:<?= htmlspecialchars($opp['email_contact']) ?>?subject=Candidature : <?= htmlspecialchars($opp['titre']) ?>"
                                class="bg-<?= $config['color'] ?>-500 text-white text-sm font-bold px-4 py-2 rounded-lg hover:bg-<?= $config['color'] ?>-600 transition flex items-center gap-2">
                                Postuler
                                <i class="fas fa-paper-plane text-xs"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
