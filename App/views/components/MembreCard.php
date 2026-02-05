<?php
require_once __DIR__ . '/Component.php';

class MembreCard extends Component
{
    private $m;

    public function __construct($membre)
    {
        $this->m = $membre;
    }

    public function render(): void
    {
        $roles = [
            'enseignant' => 'bg-blue-100 text-blue-700',
            'chercheur'  => 'bg-purple-100 text-purple-700',
            'doctorant'  => 'bg-green-100 text-green-700',
            'etudiant'   => 'bg-gray-100 text-gray-700',
            'admin'      => 'bg-red-100 text-red-700'
        ];
        $roleClass = $roles[$this->m['role'] ?? ''] ?? 'bg-gray-100 text-gray-500';

        $nomComplet = ($this->m['prenom'] ?? '') . ' ' . ($this->m['nom'] ?? '');
        $photoUrl = $this->m['url_photo'] ?? null;
        $hasPhoto = !empty($photoUrl);

        if ($hasPhoto) {
            $photoUrl = $this->asset($photoUrl);
        }

        // Générer les initiales
        $initiales = strtoupper(
            mb_substr($this->m['prenom'] ?? '', 0, 1) .
                mb_substr($this->m['nom'] ?? '', 0, 1)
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
        <article class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 flex flex-col items-center p-6 text-center group h-full">
            <div class="w-24 h-24 rounded-full overflow-hidden mb-4 shadow-lg group-hover:scale-105 transition duration-300 ring-4 ring-white">
                <?php if ($hasPhoto): ?>
                    <img src="<?= $this->e($photoUrl) ?>" alt="<?= $this->e($nomComplet) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br <?= $gradient ?> flex items-center justify-center">
                        <span class="text-white text-2xl font-semibold tracking-wide" style="text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <?= $initiales ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>

            <h3 class="font-bold text-lg font-serif text-gray-900 mb-1 leading-snug">
                <a href="membres/<?= $this->m['id'] ?>" class="group-hover:text-secondary transition">
                    <?= $this->e($nomComplet) ?>
                </a>
            </h3>

            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide mb-3 <?= $roleClass ?>">
                <?= $this->e(ucfirst($this->m['role'] ?? 'Membre')) ?>
            </span>

            <?php if (!empty($this->m['domaine_recherche'])): ?>
                <p class="text-xs text-gray-500 line-clamp-2 mb-4">
                    <?= $this->e($this->m['domaine_recherche']) ?>
                </p>
            <?php endif; ?>

            <a href="membres/<?= $this->m['id'] ?>" class="mt-auto text-sm font-bold text-secondary hover:text-primary transition flex items-center gap-1">
                Voir le profil <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </article>
<?php
    }
}
