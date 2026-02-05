<?php

require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/FilterBar.php';
require_once __DIR__ . '/../../components/TableAdmin.php';
require_once __DIR__ . '/../../components/ProjectStatCard.php';

class VueGestionEvenements extends VueGenerale
{
    private EntetePage $entete;
    private FilterBar $filterBar;
    private TableAdmin $table;
    private array $evenements;
    private array $statCards = [];

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->evenements = $this->data['evenements'] ?? [];
        $filters = $this->data['filters'] ?? [];
        $stats = $this->data['stats'] ?? [];
        $types = ['conference' => 'Conférence', 'atelier' => 'Atelier', 'soutenance' => 'Soutenance', 'seminaire' => 'Séminaire'];

        // Préparer les cartes de statistiques
        $this->statCards = [
            new ProjectStatCard('Total', $stats['total_evenements'] ?? 0, 'fa-calendar-alt', 'blue'),
            new ProjectStatCard('À venir', $stats['nb_a_venir'] ?? 0, 'fa-hourglass-half', 'green'),
            new ProjectStatCard('Ouverts', $stats['nb_ouverts'] ?? 0, 'fa-door-open', 'orange'),
            new ProjectStatCard('Inscriptions', $stats['total_inscriptions'] ?? 0, 'fa-user-check', 'gray')
        ];

        $this->entete = new EntetePage(
            "Gestion des Événements",
            "Gérez les conférences, ateliers, soutenances et séminaires du laboratoire.",
            "Administration"
        );

        $filterFields = [
            ['name' => 'q', 'label' => 'Recherche', 'type' => 'text', 'value' => $filters['search'] ?? '', 'placeholder' => 'Titre, description...'],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'value' => $filters['type'] ?? '', 'options' => $types],
            ['name' => 'est_public', 'label' => 'Visibilité', 'type' => 'select', 'value' => $filters['est_public'] ?? '', 'options' => ['1' => 'Public', '0' => 'Privé']]
        ];

        $this->filterBar = new FilterBar("/LabApp/admin/evenements", $filterFields, [], "/LabApp/admin/evenements");

        $headers = [
            'Titre' => '',
            'Type' => '',
            'Date Événement' => '',
            'Inscrits' => '',
            'Visibilité' => '',
            'État' => '',
            'Actions' => 'text-right'
        ];

        $this->table = new TableAdmin(
            $headers,
            $this->evenements,
            [$this, 'renderEventRow'],
            "Affichage de " . count($this->evenements) . " événement(s)"
        );
    }

    /**
     * Rendu d'une ligne d'événement (conserve ton UI exacte)
     */
    public function renderEventRow(array $ev): void
    {
        $isClosed = !$ev['est_ouvert'] || strtotime($ev['date_evenement']) < time();
        $isPast = strtotime($ev['date_evenement']) < time();
?>
        <td class="px-6 py-4 font-medium text-gray-900">
            <?= $this->e($ev['titre']) ?>
        </td>
        <td class="px-6 py-4">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                <?= ucfirst($this->e($ev['type'])) ?>
            </span>
        </td>
        <td class="px-6 py-4 text-sm text-gray-600">
            <div class="flex items-center gap-2">
                <i class="far fa-calendar-alt text-gray-400"></i>
                <?= date('d/m/Y H:i', strtotime($ev['date_evenement'])) ?>
            </div>
        </td>
        <td class="px-6 py-4">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-50 text-purple-700">
                <i class="fas fa-users mr-1"></i> <?= $ev['nb_inscrits'] ?? 0 ?>
            </span>
        </td>
        <td class="px-6 py-4">
            <?php if ($ev['est_public']): ?>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <i class="fas fa-globe mr-1"></i> Public
                </span>
            <?php else: ?>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    <i class="fas fa-lock mr-1"></i> Privé
                </span>
            <?php endif; ?>
        </td>
        <td class="px-6 py-4">
            <?php if ($isClosed): ?>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    <i class="fas fa-door-closed mr-1"></i> Clôturé
                </span>
            <?php else: ?>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <i class="fas fa-door-open mr-1"></i> Ouvert
                </span>
            <?php endif; ?>
        </td>
        <td class="px-6 py-4 text-right">
            <div class="flex items-center justify-end gap-2">
                <a href="/LabApp/evenements/<?= $ev['id'] ?>" class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-50 transition-colors" title="Voir le détail">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="/LabApp/admin/evenements/<?= $ev['id'] ?>/inscriptions" class="p-2 rounded-lg text-gray-400 hover:text-purple-600 hover:bg-purple-50 transition-colors" title="Gérer les inscriptions">
                    <i class="fas fa-users"></i>
                </a>

                <form action="/LabApp/admin/evenements/<?= $ev['id'] ?>/toggle-ouverture" method="POST" class="inline">
                    <?php if ($isPast): ?>
                        <button type="button" disabled class="p-2 rounded-lg text-gray-300 cursor-not-allowed" title="Événement passé">
                            <i class="fas fa-lock"></i>
                        </button>
                    <?php else: ?>
                        <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-orange-600 hover:bg-orange-50 transition-colors" title="<?= $ev['est_ouvert'] ? 'Clôturer' : 'Ouvrir' ?>">
                            <i class="fas <?= $ev['est_ouvert'] ? 'fa-lock' : 'fa-lock-open' ?>"></i>
                        </button>
                    <?php endif; ?>
                </form>

                <a href="/LabApp/admin/evenements/<?= $ev['id'] ?>/edit" class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Modifier">
                    <i class="fas fa-pen"></i>
                </a>
                <form action="/LabApp/admin/evenements/<?= $ev['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer cet événement ?');" class="inline">
                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Supprimer">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </td>
    <?php
    }

    protected function afficher_corps()
    {
    ?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-7xl">

                <?php $this->entete->render(); ?>

                <div class="flex justify-center gap-4 mb-10 -mt-6">
                    <a href="/LabApp/admin" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-arrow-left"></i> Tableau de bord
                    </a>
                    <a href="/LabApp/admin/evenements/create" class="bg-secondary text-white px-5 py-2 rounded-lg font-bold hover:bg-primary transition shadow-sm flex items-center gap-2">
                        <i class="fas fa-plus"></i> Créer un événement
                    </a>
                </div>

                <!-- Statistiques -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <?php foreach ($this->statCards as $card) $card->render(); ?>
                </div>

                <?php $this->filterBar->render(); ?>

                <?php $this->table->render(); ?>

            </div>
        </div>
<?php
    }
}
