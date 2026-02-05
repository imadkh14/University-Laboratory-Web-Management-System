<?php
require_once __DIR__ . '/Component.php';

class MemberBio extends Component
{
    private ?string $bio;

    public function __construct(?string $bio)
    {
        $this->bio = $bio;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
                <i class="fas fa-user text-secondary"></i> Biographie
            </h3>
            <div class="prose prose-sm text-gray-600 text-justify">
                <?php if (!empty($this->bio)): ?>
                    <?= nl2br(htmlspecialchars($this->bio)) ?>
                <?php else: ?>
                    <p class="italic text-gray-400">Aucune biographie disponible.</p>
                <?php endif; ?>
            </div>
        </div>
<?php
    }
}
