<?php
require_once __DIR__ . '/Component.php';

class EquipementHeader extends Component
{
    private array $eq;
    private array $etat;
    private string $iconCat;

    public function __construct(array $eq)
    {
        $this->eq = $eq;

        // Logique de configuration extraite de la vue
        $etats = [
            'libre'       => ['class' => 'bg-green-100 text-green-700 border-green-200', 'icon' => 'fa-check-circle', 'label' => 'Disponible'],
            'reserve'     => ['class' => 'bg-orange-100 text-orange-700 border-orange-200', 'icon' => 'fa-clock', 'label' => 'Réservé en ce moment'],
            'maintenance' => ['class' => 'bg-red-100 text-red-700 border-red-200', 'icon' => 'fa-tools', 'label' => 'En Maintenance']
        ];
        $this->etat = $etats[$eq['etat']] ?? $etats['libre'];

        $cats = ['PC' => 'fa-desktop', 'Serveur' => 'fa-server', 'Robot' => 'fa-robot', 'Imprimante' => 'fa-print', 'Salle' => 'fa-door-open', 'Capteur' => 'fa-microchip'];
        $this->iconCat = $cats[$eq['categorie']] ?? 'fa-box';
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
                <i class="fas <?= $this->iconCat ?> text-9xl"></i>
            </div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <a href="../equipements" class="inline-flex items-center text-gray-500 hover:text-primary transition mb-4 text-sm font-semibold group">
                        <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition"></i> Retour à la liste
                    </a>

                    <div class="flex items-center gap-3 mb-2">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border border-gray-200">
                            <i class="fas <?= $this->iconCat ?> mr-1"></i> <?= $this->e($this->eq['categorie']) ?>
                        </span>
                        <?php if (!empty($this->eq['emplacement'])): ?>
                            <span class="text-gray-500 text-sm flex items-center gap-1">
                                <i class="fas fa-map-marker-alt text-secondary"></i> <?= $this->e($this->eq['emplacement']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-bold font-serif text-gray-900 leading-tight">
                        <?= $this->e($this->eq['nom']) ?>
                    </h1>
                </div>

                <div class="text-right">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold border <?= $this->etat['class'] ?>">
                        <i class="fas <?= $this->etat['icon'] ?>"></i>
                        <?= $this->etat['label'] ?>
                    </span>
                    <div class="text-xs text-gray-400 mt-2 font-mono">Réf. #<?= $this->eq['id'] ?></div>
                </div>
            </div>
        </div>
<?php
    }
}
