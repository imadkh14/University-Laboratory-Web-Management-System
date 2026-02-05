<?php
require_once __DIR__ . '/Component.php';

class TeamSidebar extends Component {
    private $p;
    private $membres;

    public function __construct(array $p, array $membres) {
        $this->p = $p;
        $this->membres = $membres;
    }

    public function render(): void {
        ?>
        <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 shadow-sm">
            <h3 class="text-xl font-bold text-gray-800 mb-6 font-serif">L'Équipe du projet</h3>

            <div class="mb-8">
                <p class="text-xs font-bold text-gray-400 uppercase mb-2 tracking-wider">Responsable</p>
                <div class="flex items-center gap-4 bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                    <img src="<?= $this->asset('imgs/avatar_defaut.png') ?>" class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <div class="font-bold text-gray-900">
                            <?= htmlspecialchars(($this->p['responsable_prenom'] ?? '') . ' ' . ($this->p['responsable_nom'] ?? '')) ?>
                        </div>
                        <div class="text-xs text-secondary font-medium">Chef de projet</div>
                        <a href="mailto:<?= htmlspecialchars($this->p['responsable_email'] ?? '') ?>" class="text-xs text-gray-500 hover:text-primary block mt-1">
                            <?= htmlspecialchars($this->p['responsable_email'] ?? '') ?>
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold text-gray-400 uppercase mb-3 tracking-wider">
                    Membres (<?= count($this->membres) ?>)
                </p>
                <ul class="space-y-3">
                    <?php foreach ($this->membres as $m): ?>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                <?= strtoupper(substr($m['prenom'], 0, 1) . substr($m['nom'], 0, 1)) ?>
                            </div>
                            <a href="../membres/<?= $m['id'] ?>" class="text-sm font-medium text-gray-700 hover:text-primary transition">
                                <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?>
                            </a>
                            <span class="text-xs text-gray-400 ml-auto"><?= htmlspecialchars($m['grade'] ?? '') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php
    }
}