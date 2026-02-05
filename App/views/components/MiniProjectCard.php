<?php
require_once __DIR__ . '/Component.php';

class MiniProjectCard extends Component
{
    private array $p;
    private int $currentUserId;

    public function __construct(array $projet, int $currentUserId)
    {
        $this->p = $projet;
        $this->currentUserId = $currentUserId;
    }

    public function render(): void
    {
        $badgeClass = match ($this->p['statut']) {
            'termine'  => 'bg-green-100 text-green-700 border-green-200',
            'en_cours' => 'bg-blue-100 text-blue-700 border-blue-200',
            'soumis'   => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            default    => 'bg-gray-100 text-gray-700 border-gray-200'
        };
?>
        <div class="group relative bg-white border border-slate-200 rounded-xl p-5 hover:shadow-lg hover:border-secondary/30 transition-all duration-300 flex flex-col h-full">
            <div class="flex justify-between items-start mb-3">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50 px-2 py-1 rounded">
                    <?= $this->e($this->p['type_financement'] ?? 'Interne') ?>
                </span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border <?= $badgeClass ?>">
                    <?= $this->e(ucfirst($this->p['statut'])) ?>
                </span>
            </div>

            <a href="projets/<?= $this->p['id'] ?>" class="block flex-grow">
                <h3 class="font-bold text-lg text-slate-800 group-hover:text-secondary transition leading-tight mb-2">
                    <?= $this->e($this->p['titre']) ?>
                </h3>
                <p class="text-sm text-slate-500 line-clamp-2">Consulter les détails du projet...</p>
            </a>

            <?php if ($this->p['responsable_id'] == $this->currentUserId): ?>
                <div class="mt-4 pt-4 border-t border-slate-100 flex justify-end">
                    <a href="projets/<?= $this->p['id'] ?>/edit" class="text-xs font-bold text-slate-400 hover:text-blue-600 flex items-center gap-1 transition">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                </div>
            <?php endif; ?>
        </div>
<?php
    }
}
