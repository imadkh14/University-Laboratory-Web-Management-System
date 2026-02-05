<?php
require_once __DIR__ . '/Component.php';

class ProjetCard extends Component {
    private $p;
    private $statusLabel;
    private $statusClass;
    private $dateFormatee;

    public function __construct($projet) {
        $this->p = $projet;

        // Logique de statut déportée dans le constructeur
        $statusMap = [
            'en_cours' => ['label' => 'En cours', 'class' => 'bg-green-50 text-green-700 border-green-200'],
            'termine'  => ['label' => 'Terminé',  'class' => 'bg-gray-50 text-gray-600 border-gray-200'],
            'soumis'   => ['label' => 'Soumis',   'class' => 'bg-yellow-50 text-yellow-700 border-yellow-200'],
        ];

        $s = $statusMap[$this->p['statut']] ?? $statusMap['en_cours'];
        $this->statusLabel = $s['label'];
        $this->statusClass = $s['class'];
        
        $this->dateFormatee = !empty($this->p['date_debut']) 
            ? date('d/m/Y', strtotime($this->p['date_debut'])) 
            : "Non définie";
    }

    public function render(): void {
        $p = $this->p;
        ?>
        <article class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 flex flex-col group h-full">
            <div class="p-6 flex-grow">
                <div class="flex justify-between items-start mb-4">
                    <span class="bg-primary/5 text-primary text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider border border-primary/10">
                        <?= $this->e($p['theme'] ?? "Général") ?>
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border <?= $this->statusClass ?> uppercase tracking-wide">
                        <?= $this->statusLabel ?>
                    </span>
                </div>

                <h3 class="text-lg font-bold font-serif text-gray-900 mb-3 leading-snug group-hover:text-secondary transition-colors line-clamp-2">
                    <a href="projets/<?= $p['id'] ?>"><?= $this->e($p['titre']) ?></a>
                </h3>

                <div class="flex items-center gap-3 mb-4 p-2.5 bg-gray-50 rounded-lg border border-gray-100">
                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-secondary shadow-sm border border-gray-100">
                        <i class="fas fa-user-tie text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[9px] text-gray-400 uppercase font-bold tracking-wider mb-0.5">Responsable</p>
                        <p class="text-xs font-bold text-gray-700 truncate">
                            <?= $this->e(($p['responsable_prenom'] ?? '') . " " . ($p['responsable_nom'] ?? '')) ?>
                        </p>
                    </div>
                </div>

                <div class="space-y-2 mb-4 pt-1">
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="fas fa-coins w-5 text-center text-gray-400"></i>
                        <span class="font-medium mr-1 text-gray-600">Financement:</span>
                        <span class="truncate"><?= !empty($p['type_financement']) ? $this->e($p['type_financement']) : "Sur fonds propres" ?></span>
                    </div>
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="far fa-calendar w-5 text-center text-gray-400"></i>
                        <span class="font-medium mr-1 text-gray-600">Début:</span>
                        <?= $this->dateFormatee ?>
                    </div>
                </div>

                <?php if (!empty($p['membres_preview'])): ?>
                    <div class="border-t border-gray-100 pt-3 mt-auto">
                        <p class="text-[10px] text-gray-400 uppercase font-bold mb-2 tracking-wide">Membres associés</p>
                        <div class="flex flex-wrap gap-1.5">
                            <?php foreach ($p['membres_preview'] as $m): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded border border-gray-200 text-[10px] font-medium text-gray-600 bg-gray-50">
                                    <?= $this->e($m['prenom'] . ' ' . $m['nom']) ?>
                                </span>
                            <?php endforeach; ?>
                            <?php if (($p['nb_membres'] ?? 0) > count($p['membres_preview'])): ?>
                                <span class="inline-flex items-center px-1.5 text-[10px] text-gray-400 italic">
                                    +<?= ($p['nb_membres'] - count($p['membres_preview'])) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-gray-50/50 px-6 py-3 border-t border-gray-100 rounded-b-xl">
                <a href="projets/<?= $p['id'] ?>" class="text-xs font-bold text-secondary hover:text-primary transition flex items-center justify-between group-hover:translate-x-1 duration-200">
                    <span>Fiche détaillée</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </article>
        <?php
    }
}