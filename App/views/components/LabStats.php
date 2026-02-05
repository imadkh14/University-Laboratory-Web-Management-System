<?php
require_once __DIR__ . '/Component.php';

class LabStats extends Component
{
    private array $params;

    public function __construct(array $params)
    {
        $this->params = $params;
    }

    public function render(): void
    {
?>
        <section class="py-12 px-6 md:p-20" style="background-color: #f2f5f6;">
            <div class="relative h-full flex flex-col md:flex-row items-center container mx-auto gap-10 md:gap-0">
                <div class="w-full md:w-1/2">
                    <h2 class="text-black text-3xl font-bold mb-8 font-serif">Notre Laboratoire</h2>
                    <p class="max-w-lg"><?= htmlspecialchars($this->params['presentation_labo'] ?? '') ?></p>
                    <a href="presentation/" class="inline-block bg-secondary text-white px-6 py-3 mt-8 rounded-lg font-bold hover:bg-gray-200 hover:border-1 hover:border-secondary transition hover:text-primary">
                        Découvrir le laboratoire <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="w-full md:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php
                    $stats = ['Chercheurs', 'Publications', 'Projets', 'Prix'];
                    foreach ($stats as $stat): ?>
                        <div class="bg-white rounded-lg shadow p-6 flex flex-col items-start hover:shadow-lg transition-shadow duration-300 h-full w-full">
                            <div class="text-3xl lg:text-4xl font-serif font-bold mb-1"><?= htmlspecialchars($this->params[$stat] ?? '0') ?> +</div>
                            <div class="text-sm"><?= $stat ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
<?php
    }
}
