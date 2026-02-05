<?php

require_once __DIR__ . '/Component.php';

/**
 * NotificationCard - Carte de notification pour la page liste
 */
class NotificationCard extends Component
{
    private array $notification;

    private array $colorMap = [
        'green'  => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'border' => 'border-green-200'],
        'red'    => ['bg' => 'bg-red-100',   'text' => 'text-red-600',   'border' => 'border-red-200'],
        'blue'   => ['bg' => 'bg-blue-100',  'text' => 'text-blue-600',  'border' => 'border-blue-200'],
        'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'border' => 'border-orange-200'],
        'gray'   => ['bg' => 'bg-gray-100',  'text' => 'text-gray-600',  'border' => 'border-gray-200'],
    ];

    public function __construct(array $notification)
    {
        $this->notification = $notification;
    }

    public function render(): void
    {
        $notif = $this->notification;
        $colors = $this->colorMap[$notif['color']] ?? $this->colorMap['gray'];
        $isNonLue = !$notif['lu'];
?>
        <div class="bg-white rounded-xl border <?= $isNonLue ? 'border-blue-200 ring-2 ring-blue-100' : 'border-gray-200' ?> p-4 hover:shadow-md transition group">
            <div class="flex gap-4">
                <!-- Icône -->
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-xl <?= $colors['bg'] ?> flex items-center justify-center">
                        <i class="fas <?= $this->e($notif['icon']) ?> <?= $colors['text'] ?> text-lg"></i>
                    </div>
                </div>

                <!-- Contenu -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="font-bold text-gray-800 <?= $isNonLue ? '' : 'text-gray-600' ?>">
                                <?= $this->e($notif['titre']) ?>
                                <?php if ($isNonLue): ?>
                                    <span class="inline-block w-2 h-2 bg-blue-500 rounded-full ml-2"></span>
                                <?php endif; ?>
                            </h3>
                            <span class="text-xs px-2 py-0.5 rounded-full <?= $colors['bg'] ?> <?= $colors['text'] ?> font-medium">
                                <?= $this->e($notif['label']) ?>
                            </span>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">
                            <i class="far fa-clock mr-1"></i><?= $this->e($notif['temps_relatif']) ?>
                        </span>
                    </div>

                    <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                        <?= $this->e($notif['message']) ?>
                    </p>

                    <!-- Actions -->
                    <div class="flex items-center gap-3 mt-3">
                        <?php if ($notif['lien']): ?>
                            <a href="/LabApp/notifications/lire/<?= $notif['id'] ?>?redirect=<?= urlencode($notif['lien']) ?>"
                                class="text-xs font-bold text-primary hover:underline">
                                <i class="fas fa-external-link-alt mr-1"></i>Voir le détail
                            </a>
                        <?php endif; ?>

                        <?php if ($isNonLue): ?>
                            <form action="/LabApp/notifications/lire/<?= $notif['id'] ?>" method="POST" class="inline">
                                <button type="submit" class="text-xs text-gray-500 hover:text-primary transition">
                                    <i class="fas fa-check mr-1"></i>Marquer lu
                                </button>
                            </form>
                        <?php endif; ?>

                        <form action="/LabApp/notifications/<?= $notif['id'] ?>/supprimer" method="POST" class="inline"
                            onsubmit="return confirm('Supprimer cette notification ?')">
                            <button type="submit" class="text-xs text-gray-400 hover:text-red-500 transition opacity-0 group-hover:opacity-100">
                                <i class="fas fa-trash-alt mr-1"></i>Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
