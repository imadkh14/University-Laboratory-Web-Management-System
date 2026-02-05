<?php
require_once __DIR__ . '/Component.php';
require_once __DIR__ . '/DocumentCard.php';

class ProfileSidebar extends Component
{
    private array $user;
    private array $documents;

    public function __construct(array $user, array $documents)
    {
        $this->user = $user;
        $this->documents = $documents;
    }

    public function render(): void
    {
        $u = $this->user;
        // Logique Avatar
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
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 text-center">
            <div class="relative w-32 h-32 mx-auto mb-4 group">
                <?php if ($hasPhoto): ?>
                    <img id="preview-photo" src="<?= htmlspecialchars($photoUrl) ?>" alt="Photo de profil"
                        class="w-full h-full rounded-full object-cover shadow-lg ring-4 ring-gray-100 transition-opacity duration-300">
                <?php else: ?>
                    <div id="preview-photo" class="w-full h-full rounded-full bg-gradient-to-br from-teal-500 to-emerald-600 flex items-center justify-center shadow-lg ring-4 ring-gray-100">
                        <span class="text-white text-4xl font-semibold tracking-wide" style="text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <?= $initiales ?>
                        </span>
                    </div>
                <?php endif; ?>
                <label for="photo_upload" class="absolute inset-0 bg-black/50 rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition cursor-pointer">
                    <i class="fas fa-camera text-2xl"></i>
                </label>
            </div>

            <h2 class="text-xl font-bold text-gray-900"><?= htmlspecialchars(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?></h2>
            <p class="text-sm text-gray-500 mb-4"><?= htmlspecialchars(ucfirst($u['role'] ?? 'Membre')) ?></p>

            <input type="file" name="photo" id="photo_upload" class="hidden" accept="image/*">

            <label for="photo_upload" class="text-xs font-bold text-secondary hover:text-primary cursor-pointer border border-secondary/30 px-3 py-1 rounded-full hover:bg-secondary/5 transition">
                Changer la photo
            </label>

            <div class="mt-6 text-left space-y-3 pt-6 border-t border-gray-100">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nom d'utilisateur</label>
                    <div class="bg-gray-100 px-3 py-2 rounded text-gray-500 text-sm flex justify-between items-center cursor-not-allowed">
                        <?= htmlspecialchars($u['username']) ?> <i class="fas fa-lock text-gray-400 text-xs"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Grade</label>
                    <div class="bg-gray-100 px-3 py-2 rounded text-gray-500 text-sm flex justify-between items-center cursor-not-allowed">
                        <?= htmlspecialchars($u['grade'] ?? 'Non défini') ?> <i class="fas fa-lock text-gray-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
