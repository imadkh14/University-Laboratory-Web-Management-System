<?php
require_once __DIR__ . '/Component.php';

class ActualiteDetailBody extends Component {
    private array $actu;

    public function __construct(array $actu) {
        $this->actu = $actu;
    }

    public function render(): void {
        $actu = $this->actu;
        ?>
        <div class="container mx-auto px-4 -mt-8 relative z-10">
            <div class="bg-white rounded-xl shadow-xl p-8 md:p-12 max-w-4xl mx-auto border border-gray-100">

                <a href="../actualites" class="inline-flex items-center text-gray-500 hover:text-primary transition mb-8 text-sm font-semibold group">
                    <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition"></i>
                    Retour aux actualités
                </a>

                <?php if (!empty($actu['description'])): ?>
                    <div class="text-xl font-serif text-gray-600 leading-relaxed mb-8 border-l-4 border-secondary pl-6 italic">
                        <?= nl2br(htmlspecialchars($actu['description'])) ?>
                    </div>
                <?php endif; ?>

                <div class="prose prose-lg prose-indigo max-w-none text-gray-800 leading-loose">
                    <?= nl2br(htmlspecialchars($actu['contenu'] ?? '')) ?>
                </div>

                <div class="text-sm text-gray-400 mt-10">
                    Dernière modification : <?= date('d/m/Y', strtotime($actu['modifie_le'])) ?>
                </div>
            </div>
        </div>
        <?php
    }
}