<?php
require_once __DIR__ . '/Component.php';

class EquipementCard extends Component {
    private array $eq;

    public function __construct(array $eq) {
        $this->eq = $eq;
    }

    public function render(): void {
        // Configuration des États
        $etats = [
            'libre'       => ['class' => 'bg-green-100 text-green-700 border-green-200', 'icon' => 'fa-check-circle', 'label' => 'Disponible'],
            'reserve'     => ['class' => 'bg-orange-100 text-orange-700 border-orange-200', 'icon' => 'fa-clock', 'label' => 'Réservé'],
            'maintenance' => ['class' => 'bg-red-100 text-red-700 border-red-200', 'icon' => 'fa-tools', 'label' => 'Maintenance']
        ];
        $etat = $etats[$this->eq['etat']] ?? $etats['libre'];

        // Configuration des Catégories
        $cats = [
            'PC'         => ['icon' => 'fa-desktop', 'class' => 'text-blue-600 bg-blue-50 border-blue-100'],
            'Serveur'    => ['icon' => 'fa-server',  'class' => 'text-indigo-600 bg-indigo-50 border-indigo-100'],
            'Robot'      => ['icon' => 'fa-robot',   'class' => 'text-purple-600 bg-purple-50 border-purple-100'],
            'Imprimante' => ['icon' => 'fa-print',   'class' => 'text-gray-600 bg-gray-50 border-gray-200'],
            'Salle'      => ['icon' => 'fa-door-open', 'class' => 'text-teal-600 bg-teal-50 border-teal-100'],
            'Capteur'    => ['icon' => 'fa-microchip', 'class' => 'text-orange-600 bg-orange-50 border-orange-100']
        ];
        $catStyle = $cats[$this->eq['categorie']] ?? ['icon' => 'fa-box', 'class' => 'text-gray-500 bg-gray-50 border-gray-200'];
        ?>
        <article class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 flex flex-col h-full group">
            <div class="p-6 flex-grow">
                <div class="flex justify-between items-start mb-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide flex items-center gap-2 border border-gray-100 <?= $catStyle['class'] ?>">
                        <i class="fas <?= $catStyle['icon'] ?>"></i>
                        <?= $this->e($this->eq['categorie']) ?>
                    </span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide flex items-center gap-1.5 border <?= $etat['class'] ?>">
                        <i class="fas <?= $etat['icon'] ?>"></i>
                        <?= $this->e($etat['label']) ?>
                    </span>
                </div>

                <h3 class="font-bold text-lg font-serif text-gray-900 mb-2 group-hover:text-secondary transition-colors">
                    <a href="equipements/<?= $this->eq['id'] ?>"> <?= $this->e($this->eq['nom']) ?></a>
                </h3>

                <?php if (!empty($this->eq['emplacement'])): ?>
                    <div class="text-sm text-gray-500 flex items-center gap-2 mb-4">
                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                        <?= $this->e($this->eq['emplacement']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-gray-50/50 px-6 py-3 border-t border-gray-100 rounded-b-xl flex justify-end items-center">
                <?php if ($this->eq['etat'] == 'maintenance'): ?>
                    <a href="equipements/<?= $this->eq['id'] ?>" class="text-xs font-bold text-gray-400 hover:text-gray-600 transition flex items-center gap-1">
                        <i class="fas fa-info-circle"></i> Détails
                    </a>
                <?php elseif ($this->eq['etat'] == 'libre'): ?>
                    <a href="equipements/<?= $this->eq['id'] ?>" class="text-xs font-bold text-white bg-secondary hover:bg-primary transition px-4 py-2 rounded-lg shadow-sm flex items-center gap-2">
                        <i class="far fa-calendar-check"></i> Réserver
                    </a>
                <?php else: ?>
                    <a href="equipements/<?= $this->eq['id'] ?>" class="text-xs font-bold text-secondary bg-white border border-secondary hover:bg-secondary hover:text-white transition px-4 py-2 rounded-lg shadow-sm flex items-center gap-2">
                        <i class="far fa-calendar-alt"></i> Planning
                    </a>
                <?php endif; ?>
            </div>
        </article>
        <?php
    }
}