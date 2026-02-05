<?php
require_once __DIR__ . '/Component.php';

class ActualiteCard extends Component
{
    private array $actu;
 
    public function __construct(array $actu)
    {
        $this->actu = $actu;
    }

    public function render(): void
    {
        $actualite = $this->actu; 
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col h-full hover:shadow-xl transition-all duration-300 group overflow-hidden">
            <div class="relative h-48 w-full overflow-hidden bg-gray-100">
                <?php if (!empty($actualite['url_image'])): ?>
                    <img src="<?= htmlspecialchars($this->asset($actualite['url_image'])) ?>"
                        alt="<?= htmlspecialchars($actualite['titre']) ?>"
                        class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary to-secondary">
                        <i class="fas fa-newspaper text-6xl text-white opacity-30 transform -rotate-12"></i>
                    </div>
                <?php endif; ?>

                <span class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-secondary text-xs font-bold px-3 py-1 rounded-full shadow-sm border border-gray-100">
                    <?= htmlspecialchars(ucfirst($actualite['type'] ?? 'Actualité')) ?>
                </span>
            </div>

            <div class="p-6 flex flex-col flex-grow">
                <h3 class="font-bold text-lg mb-3 font-serif text-gray-900 leading-tight group-hover:text-primary transition-colors">
                    <?= htmlspecialchars($actualite['titre']) ?>
                </h3>

                <p class="text-gray-600 text-sm mb-6 line-clamp-3 flex-grow">
                    <?= htmlspecialchars($actualite['description_courte'] ?? '') ?>
                </p>

                <div class="pt-4 border-t border-gray-50 flex justify-between items-center mt-auto">
                    <span class="text-xs text-gray-400 font-medium">
                        <i class="far fa-calendar-alt mr-1 text-secondary"></i>
                        <?= isset($actualite['date']) ? date('d/m/Y', strtotime($actualite['date'])) : 'Récent' ?>
                    </span>

                    <a href="<?= Router::url('/actualites/' . $actualite['id']) ?>"
                        class="text-secondary text-sm font-bold hover:text-primary transition flex items-center gap-1 group/link">
                        Lire l'article
                        <i class="fas fa-arrow-right transform group-hover/link:translate-x-1 transition-transform text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
<?php
    }
}
