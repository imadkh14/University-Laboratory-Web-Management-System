<?php

require_once __DIR__ . '/Component.php';

/**
 * NotificationDropdown - Dropdown de notifications dans le header
 * 
 * Affiche une cloche avec badge et un dropdown des dernières notifications.
 * Compatible Alpine.js + fallback JS vanilla.
 */
class NotificationDropdown extends Component
{
    private array $notifications;
    private int $countNonLues;
    private bool $isLoggedIn;
    private string $dropdownId;

    public function __construct(array $notifications = [], int $countNonLues = 0, bool $isLoggedIn = false)
    {
        $this->notifications = $notifications;
        $this->countNonLues = $countNonLues;
        $this->isLoggedIn = $isLoggedIn;
        $this->dropdownId = 'notif-dropdown-' . uniqid();
    }

    public function render(): void
    {
        if (!$this->isLoggedIn) {
            return; // Ne rien afficher si non connecté
        }

        $colorMap = [
            'green'  => ['bg' => 'bg-green-100', 'text' => 'text-green-600'],
            'red'    => ['bg' => 'bg-red-100',   'text' => 'text-red-600'],
            'blue'   => ['bg' => 'bg-blue-100',  'text' => 'text-blue-600'],
            'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600'],
            'gray'   => ['bg' => 'bg-gray-100',  'text' => 'text-gray-600'],
        ];

        // Debug: afficher dans la console le nombre de notifications
        $debugCount = count($this->notifications);
        $debugNonLues = $this->countNonLues;
?>
        <div class="relative" id="<?= $this->dropdownId ?>">
            <!-- Bouton cloche -->
            <button type="button"
                onclick="toggleNotifDropdown('<?= $this->dropdownId ?>')"
                class="relative p-2 text-gray-600 hover:text-primary transition focus:outline-none cursor-pointer"
                aria-label="Notifications"
                aria-expanded="false">
                <i class="fas fa-bell text-xl"></i>
                <?php if ($this->countNonLues > 0): ?>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center animate-pulse">
                        <?= $this->countNonLues > 99 ? '99+' : $this->countNonLues ?>
                    </span>
                <?php endif; ?>
            </button>

            <!-- Dropdown (caché par défaut) -->
            <div id="<?= $this->dropdownId ?>-menu"
                class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden">

                <!-- Header du dropdown -->
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-sm">
                        <i class="fas fa-bell mr-2 text-primary"></i>Notifications
                        <?php if ($this->countNonLues > 0): ?>
                            <span class="ml-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?= $this->countNonLues ?></span>
                        <?php endif; ?>
                    </h3>
                    <?php if ($this->countNonLues > 0): ?>
                        <form action="/LabApp/notifications/lire-tout" method="POST" class="inline">
                            <button type="submit" class="text-xs text-primary hover:underline font-medium">
                                Tout marquer lu
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Liste des notifications -->
                <div class="max-h-80 overflow-y-auto">
                    <?php if (empty($this->notifications)): ?>
                        <div class="px-4 py-8 text-center">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-bell-slash text-gray-400 text-xl"></i>
                            </div>
                            <p class="text-gray-500 text-sm">Aucune notification</p>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($this->notifications, 0, 5) as $notif):
                            $colors = $colorMap[$notif['color'] ?? 'gray'] ?? $colorMap['gray'];
                        ?>
                            <a href="/LabApp/notifications/lire/<?= $notif['id'] ?>?redirect=<?= urlencode($notif['lien'] ?? '/LabApp/notifications') ?>"
                                class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50 <?= empty($notif['lu']) ? 'bg-blue-50/50' : '' ?>">
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-9 h-9 rounded-full <?= $colors['bg'] ?> flex items-center justify-center">
                                            <i class="fas <?= $this->e($notif['icon'] ?? 'fa-bell') ?> <?= $colors['text'] ?> text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            <?= $this->e($notif['titre'] ?? 'Notification') ?>
                                        </p>
                                        <p class="text-xs text-gray-500 truncate">
                                            <?= $this->e(mb_substr($notif['message'] ?? '', 0, 50)) ?>...
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            <i class="far fa-clock mr-1"></i><?= $this->e($notif['temps_relatif'] ?? '') ?>
                                        </p>
                                    </div>
                                    <?php if (empty($notif['lu'])): ?>
                                        <div class="flex-shrink-0">
                                            <span class="w-2 h-2 bg-blue-500 rounded-full inline-block"></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Footer du dropdown -->
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 text-center">
                    <a href="/LabApp/notifications" class="text-sm text-primary hover:underline font-medium">
                        Voir toutes les notifications <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Script pour toggle le dropdown (JS vanilla) -->
        <script>
            // Debug info
            console.log('Notifications loaded:', <?= $debugCount ?>, 'Non lues:', <?= $debugNonLues ?>, 'User ID:', '<?= $_SESSION['user_id'] ?? 'none' ?>');

            function toggleNotifDropdown(id) {
                const menu = document.getElementById(id + '-menu');
                const btn = document.querySelector('#' + id + ' button');

                if (menu.classList.contains('hidden')) {
                    menu.classList.remove('hidden');
                    btn.setAttribute('aria-expanded', 'true');
                } else {
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                }
            }

            // Fermer le dropdown quand on clique ailleurs
            document.addEventListener('click', function(e) {
                const dropdowns = document.querySelectorAll('[id^="notif-dropdown-"]');
                dropdowns.forEach(function(dropdown) {
                    if (!dropdown.contains(e.target)) {
                        const menu = dropdown.querySelector('[id$="-menu"]');
                        const btn = dropdown.querySelector('button');
                        if (menu && !menu.classList.contains('hidden')) {
                            menu.classList.add('hidden');
                            if (btn) btn.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
            });
        </script>
<?php
    }
}
