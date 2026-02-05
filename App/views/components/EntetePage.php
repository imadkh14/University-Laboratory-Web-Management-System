<?php
require_once __DIR__ . '/Component.php';

class EntetePage extends Component {
    private $badge;
    private $titre;
    private $description;

    public function __construct($titre, $description = "", $badge = "Recherche & Innovation") {
        $this->titre = $titre;
        $this->description = $description;
        $this->badge = $badge;
    }

    public function render(): void {
        ?>
        <div class="text-center mb-10">
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-xs font-semibold text-gray-700 mb-2">
                <?= $this->e($this->badge) ?>
            </span>
            <h1 class="text-4xl font-bold font-serif text-primary mb-3"><?= $this->e($this->titre) ?></h1>
            <?php if ($this->description): ?>
                <p class="text-gray-600 max-w-2xl mx-auto text-sm">
                    <?= $this->e($this->description) ?>
                </p>
            <?php endif; ?>
        </div>
        <?php
    }
}