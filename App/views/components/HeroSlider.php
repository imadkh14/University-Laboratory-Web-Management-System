<?php
require_once __DIR__ . '/Component.php';

class HeroSlider extends Component
{
    private array $slides;

    public function __construct(array $slides)
    {
        $this->slides = $slides;
    }

    public function render(): void
    {
        if (empty($this->slides)) return;
?>
        <div class="relative h-lvh">
            <?php foreach ($this->slides as $index => $actu): ?>
                <div class="diapo absolute inset-0 transition-opacity duration-1000 <?= $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' ?>"
                    data-index="<?= $index ?>">
                    <div class="absolute inset-0">
                        <img src="<?= htmlspecialchars($this->asset(!empty($actu['url_image']) ? $actu['url_image'] : 'imgs/hero.png')) ?>"
                            alt="<?= htmlspecialchars($actu['titre'] ?? 'Actualité') ?>"
                            class="w-full h-lvh object-cover">
                    </div>
                    <div class="absolute inset-0 bg-primary bg-blend-multiply opacity-70"></div>
                    <div class="relative h-full flex items-center px-8 container mx-auto text-white">
                        <div class="max-w-2xl">
                            <span class="inline-block bg-secondary/30 border-1 border-secondary px-4 rounded-full text-secondary text-sm font-medium mb-4">
                                <?= htmlspecialchars(ucfirst($actu['type'])) ?>
                            </span>
                            <h2 class="text-5xl font-serif font-bold mb-4"><?= htmlspecialchars($actu['titre']) ?></h2>
                            <p class="text-gray-200 mb-8"><?= htmlspecialchars($actu['description_courte'] ?? '') ?>...</p>
                            <a href="actualites/<?= $actu['id'] ?>" class="inline-block bg-secondary text-white px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition hover:text-primary">
                                Lire la suite <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <script>
            let diapoIndex = 0;
            const slides = document.querySelectorAll('.diapo');
            if (slides.length > 0) {
                setInterval(() => {
                    slides[diapoIndex].classList.remove('opacity-100', 'z-10');
                    slides[diapoIndex].classList.add('opacity-0', 'z-0', 'pointer-events-none');
                    diapoIndex = (diapoIndex + 1) % slides.length;
                    slides[diapoIndex].classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                    slides[diapoIndex].classList.add('opacity-100', 'z-10');
                }, 5000);
            }
        </script>
<?php
    }
}
