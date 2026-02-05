<?php
require_once __DIR__ . '/Component.php';

class MemberHeader extends Component
{
    private array $m;
    private array $stats;

    public function __construct(array $membre, array $stats)
    {
        $this->m = $membre;
        $this->stats = $stats;
    }

    public function render(): void
    {
        $m = $this->m;
        $stats = $this->stats;

        // 1. Calcul des rôles (Ton code original)
        $roles = [
            'enseignant' => 'bg-blue-100 text-blue-700 border-blue-200',
            'chercheur'  => 'bg-purple-100 text-purple-700 border-purple-200',
            'doctorant'  => 'bg-green-100 text-green-700 border-green-200',
            'etudiant'   => 'bg-gray-100 text-gray-700 border-gray-200',
            'admin'      => 'bg-red-100 text-red-700 border-red-200'
        ];
        $roleClass = $roles[$m['role']] ?? 'bg-gray-100 text-gray-500 border-gray-200';

        // 2. Logique d'image
        $photoUrl = $m['url_photo'] ?? null;
        $nomComplet = ($m['prenom'] ?? '') . ' ' . ($m['nom'] ?? '');
        $hasPhoto = !empty($photoUrl);

        if ($hasPhoto) {
            $photoUrl = $this->asset($photoUrl);
        }

        // Générer les initiales
        $initiales = strtoupper(
            mb_substr($m['prenom'] ?? '', 0, 1) .
                mb_substr($m['nom'] ?? '', 0, 1)
        );

        // Dégradés modernes pour les avatars
        $gradients = [
            'from-blue-500 to-blue-600',
            'from-purple-500 to-indigo-600',
            'from-emerald-500 to-teal-600',
            'from-orange-400 to-pink-500',
            'from-pink-500 to-rose-600',
            'from-cyan-500 to-blue-600',
            'from-violet-500 to-purple-600',
            'from-amber-500 to-orange-600'
        ];
        $colorIndex = abs(crc32($nomComplet)) % count($gradients);
        $gradient = $gradients[$colorIndex];
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-8">
            <a href="../membres" class="inline-flex items-center text-gray-500 hover:text-primary transition mb-6 text-sm font-semibold">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8">

                <div class="flex-shrink-0">
                    <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden shadow-xl ring-4 ring-gray-100">
                        <?php if ($hasPhoto): ?>
                            <img src="<?= htmlspecialchars($photoUrl) ?>"
                                alt="<?= htmlspecialchars($nomComplet) ?>"
                                class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full bg-gradient-to-br <?= $gradient ?> flex items-center justify-center">
                                <span class="text-white text-5xl font-semibold tracking-wide" style="text-shadow: 0 3px 6px rgba(0,0,0,0.15);">
                                    <?= $initiales ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex-grow text-center md:text-left">
                    <div class="flex flex-col md:flex-row md:items-center gap-3 mb-2 justify-center md:justify-start">
                        <h1 class="text-3xl md:text-4xl font-bold font-serif text-gray-900">
                            <?= htmlspecialchars(($m['prenom'] ?? '') . ' ' . ($m['nom'] ?? '')) ?>
                        </h1>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border <?= $roleClass ?>">
                            <?= htmlspecialchars(ucfirst($m['role'] ?? 'Membre')) ?>
                        </span>
                    </div>

                    <p class="text-gray-500 font-medium mb-4">
                        <?= htmlspecialchars($m['grade'] ?? '') ?>
                        <?= !empty($m['poste_organigramme']) ? ' • ' . htmlspecialchars($m['poste_organigramme']) : '' ?>
                    </p>

                    <div class="flex flex-wrap gap-4 justify-center md:justify-start text-sm text-gray-600 mb-6">
                        <?php if (!empty($m['email'])): ?>
                            <a href="mailto:<?= htmlspecialchars($m['email']) ?>" class="flex items-center gap-2 hover:text-secondary transition">
                                <i class="fas fa-envelope text-gray-400"></i> <?= htmlspecialchars($m['email']) ?>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($m['domaine_recherche'])): ?>
                            <span class="flex items-center gap-2">
                                <i class="fas fa-flask text-gray-400"></i> <?= htmlspecialchars($m['domaine_recherche']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-3 gap-4 max-w-md mx-auto md:mx-0 border-t border-gray-100 pt-6">
                        <div class="text-center">
                            <div class="text-xl font-bold text-gray-800"><?= $stats['nb_publications'] ?? 0 ?></div>
                            <div class="text-[10px] uppercase text-gray-400 font-bold">Publications</div>
                        </div>
                        <div class="text-center border-l border-gray-100">
                            <div class="text-xl font-bold text-gray-800"><?= $stats['nb_projets'] ?? 0 ?></div>
                            <div class="text-[10px] uppercase text-gray-400 font-bold">Projets</div>
                        </div>
                        <div class="text-center border-l border-gray-100">
                            <div class="text-xl font-bold text-gray-800"><?= $stats['nb_reservations'] ?? 0 ?></div>
                            <div class="text-[10px] uppercase text-gray-400 font-bold">Réservations</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
