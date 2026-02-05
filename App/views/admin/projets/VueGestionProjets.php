<?php
require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/FilterBar.php';
require_once __DIR__ . '/../../components/TableAdmin.php';
require_once __DIR__ . '/../../components/ProjectStatCard.php';
require_once __DIR__ . '/../../components/ProjectAnalysisBox.php';


class VueGestionProjets extends VueGenerale
{
    private array $projets;
    private EntetePage $entete;
    private FilterBar $filterBar;
    private TableAdmin $table;
    private array $statCards = [];
    private array $analysisBoxes = [];
    private array $filters;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->projets = $this->data['projets'] ?? [];
        $this->filters = $this->data['filters'] ?? [];
        $stats = $this->data['stats'] ?? [];
        $themes = $this->data['themes'] ?? [];
        $responsables = $this->data['responsables'] ?? [];

        $this->entete = new EntetePage(
            "Gestion des Projets",
            "Administrez les projets de recherche, validez les soumissions et suivez leur avancement global via ce tableau de bord.",
            "Administration"
        );

        $nbTotal = count($this->projets);
        $nbEnCours = count(array_filter($this->projets, fn($p) => ($p['statut'] ?? '') === 'en_cours'));
        $nbEnAttente = count(array_filter($this->projets, fn($p) => ($p['statut'] ?? '') === 'en_attente'));
        $nbTermine = count(array_filter($this->projets, fn($p) => ($p['statut'] ?? '') === 'termine'));

        $this->statCards[] = new ProjectStatCard('Total', $nbTotal, 'fa-folder-open', 'blue');
        $this->statCards[] = new ProjectStatCard('En cours', $nbEnCours, 'fa-play-circle', 'green');
        $this->statCards[] = new ProjectStatCard('En attente', $nbEnAttente, 'fa-clock', 'orange');
        $this->statCards[] = new ProjectStatCard('Terminés', $nbTermine, 'fa-check-circle', 'gray');

        $this->analysisBoxes[] = new ProjectAnalysisBox('Top Thématiques', 'fa-tags', $stats['par_theme'] ?? [], 'theme');
        $this->analysisBoxes[] = new ProjectAnalysisBox('Projets par Année', 'fa-calendar-alt', $stats['par_annee'] ?? [], 'annee');
        $this->analysisBoxes[] = new ProjectAnalysisBox('Top Encadrants', 'fa-user-tie', $stats['par_responsable'] ?? [], 'responsable');

        // Générer les options d'années (5 dernières années)
        $anneeOptions = [];
        $currentYear = (int)date('Y');
        for ($y = $currentYear; $y >= $currentYear - 5; $y--) {
            $anneeOptions[$y] = (string)$y;
        }

        $filterFields = [
            ['name' => 'q', 'label' => 'Recherche', 'type' => 'text', 'value' => $this->filters['search'] ?? '', 'placeholder' => 'Titre, mot-clé...'],
            ['name' => 'theme', 'label' => 'Thématique', 'type' => 'select', 'value' => $this->filters['theme'] ?? '', 'options' => array_column($themes, 'theme', 'theme')],
            ['name' => 'responsable_id', 'label' => 'Responsable', 'type' => 'select', 'value' => $this->filters['responsable_id'] ?? '', 'options' => array_column($responsables, 'nom', 'id')],
            ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'value' => $this->filters['statut'] ?? '', 'options' => ['en_cours' => 'En cours', 'termine' => 'Terminé', 'en_attente' => 'En attente']],
            ['name' => 'annee', 'label' => 'Année', 'type' => 'select', 'value' => $this->filters['annee'] ?? '', 'options' => $anneeOptions]
        ];

        $sortConfig = [
            'value' => $this->filters['sort'] ?? 'date_desc',
            'options' => [
                'date_desc' => 'Date (Récent)',
                'date_asc' => 'Date (Ancien)',
                'titre_asc' => 'Titre (A-Z)',
                'titre_desc' => 'Titre (Z-A)'
            ]
        ];
        $this->filterBar = new FilterBar("/LabApp/admin/projets", $filterFields, $sortConfig, "/LabApp/admin/projets");

        $headers = [
            'Projet / Dates' => '',
            'Thématique' => '',
            'Responsable' => '',
            'Financement' => '',
            'Progression' => '',
            'Statut' => '',
            'Actions' => 'text-right'
        ];

        $footer = "Affichage de " . count($this->projets) . " projet(s)";
        if ($nbEnAttente > 0) {
            $footer .= " — <span class='text-orange-600 font-medium'><i class='fas fa-exclamation-circle mr-1'></i> $nbEnAttente projet(s) en attente</span>";
        }

        $this->table = new TableAdmin($headers, $this->projets, [$this, 'renderProjectRow'], $footer);
    }

    public function renderProjectRow(array $p): void
    {
        $avancement = $p['avancement'] ?? 0;
        $progressColor = $avancement >= 75 ? 'bg-green-500' : ($avancement >= 40 ? 'bg-secondary' : 'bg-orange-400');
?>
        <td class="px-6 py-4">
            <a href="/LabApp/projets/<?= $p['id'] ?>" class="font-bold text-gray-900 hover:text-secondary transition mb-1 block">
                <?= $this->e($p['titre']) ?>
            </a>
            <div class="text-xs text-gray-500 flex items-center gap-2">
                <i class="far fa-calendar-alt"></i>
                <span><?= $p['date_debut'] ? date('d/m/Y', strtotime($p['date_debut'])) : '?' ?></span>
                <i class="fas fa-arrow-right text-[10px]"></i>
                <span><?= $p['date_fin'] ? date('d/m/Y', strtotime($p['date_fin'])) : '...' ?></span>
            </div>
        </td>
        <td class="px-6 py-4">
            <?php if (!empty($p['theme'])): ?>
                <span class="inline-block bg-blue-100 text-blue-700 text-xs px-2.5 py-1 rounded-full font-medium"><?= $this->e($p['theme']) ?></span>
            <?php else: ?>
                <span class="text-xs text-gray-400 italic">-</span>
            <?php endif; ?>
        </td>
        <td class="px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-gray-600 text-xs font-bold shadow-sm">
                    <?= strtoupper(substr($p['responsable_prenom'] ?? '', 0, 1) . substr($p['responsable_nom'] ?? '', 0, 1)) ?>
                </div>
                <div class="text-sm font-medium text-gray-700"><?= $this->e(($p['responsable_prenom'] ?? '') . ' ' . ($p['responsable_nom'] ?? '')) ?></div>
            </div>
        </td>
        <td class="px-6 py-4">
            <?php if (!empty($p['type_financement'])): ?>
                <span class="inline-flex items-center gap-1.5 text-sm text-gray-700">
                    <i class="fas fa-coins text-yellow-500 text-xs"></i> <?= $this->e($p['type_financement']) ?>
                </span>
            <?php else: ?>
                <span class="text-xs text-gray-400 italic">-</span>
            <?php endif; ?>
        </td>
        <td class="px-6 py-4">
            <div class="w-28">
                <div class="flex justify-between text-xs mb-1.5">
                    <span class="font-bold text-gray-700"><?= $avancement ?>%</span>
                    <?php if ($avancement == 100): ?><i class="fas fa-check-circle text-green-500"></i><?php endif; ?>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="<?= $progressColor ?> h-2 rounded-full transition-all" style="width: <?= $avancement ?>%"></div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4"><?php $this->afficher_badge_statut($p['statut']); ?></td>
        <td class="px-6 py-4 text-right">
            <div class="flex items-center justify-end gap-1">
                <?php if ($p['statut'] === 'en_attente'): ?>
                    <form action="" method="POST" class="inline" onsubmit="return confirm('Valider ?');">
                        <input type="hidden" name="action" value="valider"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg"><i class="fas fa-check"></i></button>
                    </form>
                <?php endif; ?>
                <a href="/LabApp/projets/<?= $p['id'] ?>" class="p-2 text-gray-400 hover:text-secondary hover:bg-secondary/10 rounded-lg"><i class="fas fa-eye"></i></a>
                <a href="/LabApp/projets/<?= $p['id'] ?>/edit" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-pen"></i></a>
                <form action="" method="POST" class="inline" onsubmit="return confirm('Supprimer ?');">
                    <input type="hidden" name="action" value="supprimer"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </td>
    <?php
    }

    private function afficher_badge_statut($statut)
    {
        $styles = ['en_cours' => 'bg-green-100 text-green-800', 'termine' => 'bg-gray-100 text-gray-600', 'soumis' => 'bg-yellow-100 text-yellow-800', 'en_attente' => 'bg-orange-100 text-orange-800'];
        $labels = ['en_cours' => 'En cours', 'termine' => 'Terminé', 'soumis' => 'Soumis', 'en_attente' => 'En attente'];
        $class = $styles[$statut] ?? 'bg-gray-100 text-gray-600';
        $label = $labels[$statut] ?? ucfirst($statut);
        echo "<span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {$class}'>{$label}</span>";
    }

    protected function afficher_corps()
    {
    ?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-7xl">

                <div class="mb-10 text-center">
                    <span class="inline-block bg-blue-100 rounded-full px-3 py-1 text-xs font-semibold text-blue-800 mb-2">Administration</span>
                    <h1 class="font-serif text-4xl font-bold text-primary mb-3">Gestion des Projets</h1>
                    <p class="text-gray-600 max-w-2xl mx-auto text-sm mb-6">Administrez les projets de recherche, validez les soumissions et suivez leur avancement global via ce tableau de bord.</p>
                    <div class="flex justify-center gap-4">
                        <a href="/LabApp/admin" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 hover:bg-gray-100 rounded-lg transition"><i class="fas fa-arrow-left"></i> Tableau de bord</a>
                        <?php
                        $pdfQuery = http_build_query(array_filter([
                            'theme'          => $this->filters['theme'] ?? '',
                            'statut'         => $this->filters['statut'] ?? '',
                            'responsable_id' => $this->filters['responsable_id'] ?? '',
                            'annee'          => $this->filters['annee'] ?? '',
                            'q'              => $this->filters['search'] ?? ''
                        ], fn($v) => $v !== ''));
                        ?>
                        <a href="/LabApp/admin/projets/rapport<?= $pdfQuery ? '?' . $pdfQuery : '' ?>"
                            class="bg-red-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-red-700 transition shadow-sm flex items-center gap-2"
                            target="_blank">
                            <i class="fas fa-file-pdf"></i> Générer Rapport PDF
                        </a>
                        <a href="/LabApp/projets/create" class="bg-secondary text-white px-5 py-2 rounded-lg font-bold hover:bg-primary transition shadow-sm flex items-center gap-2"><i class="fas fa-plus"></i> Nouveau Projet</a>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <?php foreach ($this->statCards as $card) $card->render(); ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <?php foreach ($this->analysisBoxes as $box) $box->render(); ?>
                </div>

                <?php $this->filterBar->render(); ?>
                <?php $this->table->render(); ?>

            </div>
        </div>
<?php
    }
}
