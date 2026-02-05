<?php
require_once __DIR__ . '/Component.php';
require_once __DIR__ . '/PublicationCard.php';

class PublicationManager extends Component
{
    private int $projetId;
    private array $projetPubs;
    private array $publicationsDisponibles;

    public function __construct(int $projetId, array $projetPubs, array $publicationsDisponibles)
    {
        $this->projetId = $projetId;
        $this->projetPubs = $projetPubs;
        $this->publicationsDisponibles = $publicationsDisponibles;
    }

    public function render(): void
    {
?>
        <div id="pub-section" class="mt-8 bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center gap-4 mb-8 border-b pb-6">
                <div class="w-12 h-12 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 text-xl">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 font-serif">Publications associées</h2>
                    <p class="text-gray-500 text-sm">Liez les productions scientifiques à ce projet.</p>
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mb-8">
                <form action="" method="POST" class="flex flex-col md:flex-row gap-4 items-end">
                    <div class="w-full">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Associer une publication de la base</label>
                        <select name="lier_publication_id" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                            <option value="">-- Sélectionner une publication --</option>
                            <?php foreach ($this->publicationsDisponibles as $pubDispo): ?>
                                <option value="<?= $pubDispo['id'] ?>">
                                    [<?= strtoupper($pubDispo['type']) ?>] <?= htmlspecialchars(substr($pubDispo['titre'], 0, 100)) ?>...
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-lg font-bold hover:bg-black transition shadow-md whitespace-nowrap">
                        <i class="fas fa-link mr-2"></i> Lier
                    </button>
                </form>
            </div>

            <?php if (empty($this->projetPubs)): ?>
                <div class="text-center py-12 border-2 border-dashed border-gray-200 rounded-xl">
                    <i class="fas fa-file-invoice text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-400 italic">Aucune publication liée pour le moment.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($this->projetPubs as $pub):
                        // Utilisation de votre composant PublicationCard
                        $card = new PublicationCard($pub, true, $this->projetId);
                        $card->render();
                    endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
<?php
    }
}
