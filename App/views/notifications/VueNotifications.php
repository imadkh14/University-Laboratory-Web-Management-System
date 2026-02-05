<?php

require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/NotificationCard.php';

/**
 * VueNotifications - Page liste des notifications utilisateur
 */
class VueNotifications extends VueGenerale
{
    private array $notifications;
    private int $countNonLues;
    private string $filtre;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->notifications = $data['notifications'] ?? [];
        $this->countNonLues = $data['count_non_lues'] ?? 0;
        $this->filtre = $data['filtre'] ?? 'toutes';
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-4xl">

                <?php
                (new EntetePage(
                    "Mes Notifications",
                    "Retrouvez ici toutes vos notifications concernant vos publications et réservations.",
                    "Centre de notifications"
                ))->render();
                ?>

                <!-- Stats & Filtres -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <!-- Compteur -->
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2 text-sm">
                                <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center font-bold">
                                    <?= $this->countNonLues ?>
                                </span>
                                <span class="text-gray-600">non lue<?= $this->countNonLues > 1 ? 's' : '' ?></span>
                            </div>
                            <div class="text-gray-300">|</div>
                            <div class="text-sm text-gray-500">
                                <?= count($this->notifications) ?> notification<?= count($this->notifications) > 1 ? 's' : '' ?> au total
                            </div>
                        </div>

                        <!-- Filtres & Actions -->
                        <div class="flex items-center gap-3">
                            <!-- Filtres -->
                            <div class="flex rounded-lg border border-gray-200 overflow-hidden text-sm">
                                <a href="/LabApp/notifications"
                                    class="px-3 py-1.5 <?= $this->filtre === 'toutes' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50' ?> transition">
                                    Toutes
                                </a>
                                <a href="/LabApp/notifications?filtre=non_lues"
                                    class="px-3 py-1.5 border-l border-gray-200 <?= $this->filtre === 'non_lues' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50' ?> transition">
                                    Non lues
                                </a>
                                <a href="/LabApp/notifications?filtre=lues"
                                    class="px-3 py-1.5 border-l border-gray-200 <?= $this->filtre === 'lues' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50' ?> transition">
                                    Lues
                                </a>
                            </div>

                            <?php if ($this->countNonLues > 0): ?>
                                <form action="/LabApp/notifications/lire-tout" method="POST">
                                    <button type="submit"
                                        class="px-4 py-1.5 text-sm font-medium text-primary border border-primary rounded-lg hover:bg-primary hover:text-white transition">
                                        <i class="fas fa-check-double mr-1"></i>Tout marquer lu
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Liste des notifications -->
                <?php if (empty($this->notifications)): ?>
                    <div class="bg-white rounded-xl border border-dashed border-gray-300 p-12 text-center">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-bell-slash text-4xl text-gray-300"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-700 mb-2">
                            <?php if ($this->filtre === 'non_lues'): ?>
                                Aucune notification non lue
                            <?php elseif ($this->filtre === 'lues'): ?>
                                Aucune notification lue
                            <?php else: ?>
                                Aucune notification
                            <?php endif; ?>
                        </h3>
                        <p class="text-gray-500 text-sm">
                            Vous recevrez des notifications lorsque vos publications seront validées ou que vos réservations seront traitées.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($this->notifications as $notif): ?>
                            <?php (new NotificationCard($notif))->render(); ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Retour dashboard -->
                <div class="mt-8 text-center">
                    <a href="/LabApp/dashboard" class="text-sm text-gray-500 hover:text-primary transition">
                        <i class="fas fa-arrow-left mr-2"></i>Retour au tableau de bord
                    </a>
                </div>
            </div>
        </div>
<?php
    }
}
