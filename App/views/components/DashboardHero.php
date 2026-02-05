<?php
require_once __DIR__ . '/Component.php';

class DashboardHero extends Component
{
    private $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function render(): void
    {
        $u = $this->user;
        $photoUrl = $u['url_photo'] ?? null;
        $nomComplet = ($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '');
        $hasPhoto = !empty($photoUrl);

        if ($hasPhoto) {
            $photoUrl = $this->asset($photoUrl);
        }

        // Générer les initiales
        $initiales = strtoupper(
            mb_substr($u['prenom'] ?? '', 0, 1) .
                mb_substr($u['nom'] ?? '', 0, 1)
        );
?>
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 mb-10 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-10 opacity-5 pointer-events-none">
                <i class="fas fa-atom text-9xl"></i>
            </div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-6">
                    <div class="relative group">
                        <?php if ($hasPhoto): ?>
                            <img src="<?= htmlspecialchars($photoUrl) ?>"
                                alt="Avatar"
                                class="w-24 h-24 rounded-full object-cover shadow-lg ring-4 ring-white transition duration-300">
                        <?php else: ?>
                            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-teal-500 to-emerald-600 flex items-center justify-center shadow-lg ring-4 ring-white">
                                <span class="text-white text-3xl font-semibold tracking-wide" style="text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <?= $initiales ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        <div class="absolute bottom-1 right-1 w-5 h-5 bg-green-500 border-2 border-white rounded-full"></div>
                    </div>

                    <div class="text-center md:text-left">
                        <h1 class="text-3xl font-bold text-slate-900 mb-1 font-serif">
                            Bonjour, <span class="text-secondary"><?= htmlspecialchars($u['prenom'] ?? 'Chercheur') ?></span> !
                        </h1>
                        <div class="flex flex-wrap justify-center md:justify-start items-center gap-2 text-sm text-slate-500">
                            <span class="bg-slate-100 px-3 py-1 rounded-full text-slate-600 font-semibold uppercase text-xs tracking-wide">
                                <?= htmlspecialchars($u['role'] ?? 'Membre') ?>
                            </span>
                            <span>•</span>
                            <span><i class="fas fa-flask mr-1 text-slate-400"></i> <?= htmlspecialchars($u['domaine_recherche'] ?? 'Recherche') ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <?php if (($u['role'] ?? '') === 'admin'): ?>
                        <a href="/LabApp/admin" class="px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-bold hover:bg-secondary transition shadow-sm active:scale-95">
                            <i class="fas fa-shield-alt mr-2"></i> Admin
                        </a>
                    <?php endif; ?>

                    <a href="profil/edit" class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:text-secondary transition shadow-sm active:scale-95">
                        <i class="fas fa-cog mr-2"></i> Paramètres
                    </a>

                    <a href="logout" class="px-5 py-2.5 bg-red-50 text-red-600 border border-transparent rounded-xl text-sm font-bold hover:bg-red-100 transition active:scale-95">
                        <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
<?php
    }
}
