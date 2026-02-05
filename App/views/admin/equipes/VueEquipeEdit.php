<?php
require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/FlashMessage.php';
require_once __DIR__ . '/../../components/EquipeMemberManagement.php';
require_once __DIR__ . '/../../components/PublicationCard.php';
require_once __DIR__ . '/../../components/EquipeFormFields.php';

class VueEquipeEdit extends VueGenerale
{
    // Attributs de la classe
    private bool $isEdit;
    private array $equipe;
    private array $membres;
    private array $usersSansEquipe;
    private array $allUsers;
    private array $pubsLiees;
    private array $reservations;

    // Attributs pour le message Flash
    private ?string $flashMsg;
    private string $flashType;

    public function __construct(array $data = [])
    {
        parent::__construct($data);

        // Initialisation de toutes les données dès la construction
        $this->equipe          = $this->data['equipe'] ?? [];
        $this->membres         = $this->data['membres'] ?? [];
        $this->usersSansEquipe = $this->data['users_sans_equipe'] ?? [];
        $this->allUsers        = $this->data['users_dispo'] ?? [];
        $this->pubsLiees       = $this->data['pubs_liees'] ?? [];
        $this->reservations    = $this->data['reservations'] ?? [];

        // Gestion des messages Flash (Session ou Data)
        $this->flashMsg  = $this->data['msg'] ?? $_SESSION['msg'] ?? null;
        $this->flashType = $this->data['msg_type'] ?? $_SESSION['msg_type'] ?? 'error';

        $this->isEdit = !empty($this->equipe['id']);
    }

    protected function afficher_corps(): void
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-6xl">

                <?php $this->afficher_en_tete(); ?>

                <?php $this->afficher_actions(); ?>

                <?php
                if ($this->flashMsg) {
                    (new FlashMessage($this->flashMsg, $this->flashType))->render();
                }
                ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-6">
                        <?php $this->afficher_formulaire_infos(); ?>
                    </div>

                    <div class="lg:col-span-1 space-y-6">
                        <?php
                        if ($this->isEdit) {
                            (new EquipeMemberManagement($this->equipe, $this->membres, $this->usersSansEquipe))->render();
                        } else {
                            $this->afficher_placeholder_sidebar();
                        }
                        ?>
                    </div>
                </div>

                <?php $this->afficher_publications(); ?>
                <?php $this->afficher_reservations(); ?>

            </div>
        </div>
    <?php
    }

    private function afficher_en_tete(): void
    {
    ?>
        <div class="text-center mb-12">
            <span class="inline-block bg-blue-100 rounded-full px-3 py-1 text-xs font-semibold text-blue-800 mb-2">
                <i class="fas fa-users mr-1"></i> <?= $this->isEdit ? 'Modification' : 'Création' ?>
            </span>
            <h1 class="text-4xl font-bold font-serif text-primary mb-3">
                <?= $this->isEdit ? htmlspecialchars($this->equipe['nom']) : 'Nouvelle Équipe' ?>
            </h1>

            <?php if ($this->isEdit): ?>
                <div class="flex justify-center gap-6 text-sm">
                    <span class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-user-friends text-secondary"></i>
                        <strong><?= count($this->membres) ?></strong> membre<?= count($this->membres) > 1 ? 's' : '' ?>
                    </span>
                    <span class="text-gray-300">|</span>
                    <span class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-book text-purple-600"></i>
                        <strong><?= count($this->pubsLiees) ?></strong> publication<?= count($this->pubsLiees) > 1 ? 's' : '' ?>
                    </span>
                    <span class="text-gray-300">|</span>
                    <span class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar-check text-green-600"></i>
                        <strong><?= count($this->reservations) ?></strong> réservation<?= count($this->reservations) > 1 ? 's' : '' ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
    <?php
    }

    private function afficher_actions(): void
    {
    ?>
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <a href="/LabApp/admin/equipes" class="text-gray-500 hover:text-primary text-sm flex items-center gap-2 transition font-medium">
                <i class="fas fa-arrow-left"></i> Retour à la liste des équipes
            </a>

            <?php if ($this->isEdit): ?>
                <form action="/LabApp/admin/equipes/<?= $this->equipe['id'] ?>/delete" method="POST" onsubmit="return confirm('Supprimer cette équipe ?');">
                    <button type="submit" class="bg-red-50 border border-red-200 text-red-600 px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-red-100 transition flex items-center gap-2">
                        <i class="fas fa-trash-alt"></i> Supprimer l'équipe
                    </button>
                </form>
            <?php endif; ?>
        </div>
    <?php
    }

    private function afficher_formulaire_infos(): void
    {
        $action = $this->isEdit ? "/LabApp/admin/equipes/{$this->equipe['id']}/update" : "/LabApp/admin/equipes/store";
    ?>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 h-full">
            <h3 class="text-xl font-bold text-gray-800 mb-6 font-serif border-b pb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-secondary"></i> Informations Générales
            </h3>

            <form action="<?= $action ?>" method="POST" class="space-y-6">
                <?php (new EquipeFormFields($this->equipe, $this->allUsers))->render(); ?>

                <?php if ($this->isEdit && !empty($this->equipe['chef_nom'])): ?>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600">
                                <i class="fas fa-crown"></i>
                            </div>
                            <div>
                                <p class="text-xs text-yellow-600 font-bold uppercase">Chef actuel</p>
                                <p class="text-yellow-800 font-medium"><?= htmlspecialchars($this->equipe['chef_prenom'] . ' ' . $this->equipe['chef_nom']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="text-right pt-4 border-t border-gray-100">
                    <button type="submit" class="inline-flex items-center bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-save mr-2"></i>
                        <span><?= $this->isEdit ? 'Enregistrer les modifications' : 'Créer l\'équipe' ?></span>
                    </button>
                </div>
            </form>
        </div>
    <?php
    }

    private function afficher_publications(): void
    {
        if (!$this->isEdit || empty($this->pubsLiees)) return;
    ?>
        <div class="mt-8 bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <div class="flex justify-between items-center mb-8 border-b border-gray-100 pb-6">
                <h2 class="text-xl font-bold text-gray-800 font-serif flex items-center gap-3">
                    <i class="fas fa-book-open text-purple-600"></i> Publications de l'équipe
                </h2>
                <span class="bg-purple-100 text-purple-700 px-4 py-1 rounded-full text-xs font-bold">
                    <?= count($this->pubsLiees) ?> total
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($this->pubsLiees as $pub): ?>
                    <?php (new PublicationCard($pub))->render(); ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php
    }

    private function afficher_reservations(): void
    {
        if (!$this->isEdit || empty($this->reservations)) return;
    ?>
        <div class="mt-8 bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <h2 class="text-xl font-bold text-gray-800 font-serif mb-8 border-b border-gray-100 pb-6 flex items-center gap-3">
                <i class="fas fa-calendar-check text-green-600"></i> Ressources allouées
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($this->reservations as $res): ?>
                    <div class="p-4 border border-gray-200 rounded-lg bg-white hover:shadow-md transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i class="fas fa-microscope"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h4 class="font-bold text-sm text-gray-800 truncate"><?= htmlspecialchars($res['equipement_nom'] ?? 'Équipement') ?></h4>
                                <p class="text-[10px] text-gray-500 uppercase font-bold"><?= htmlspecialchars($res['statut'] ?? 'Statut') ?></p>
                            </div>
                        </div>
                        <div class="text-xs text-gray-600 space-y-1">
                            <p><i class="fas fa-user mr-2 text-gray-400"></i><?= htmlspecialchars(($res['utilisateur_prenom'] ?? '') . ' ' . ($res['utilisateur_nom'] ?? '')) ?></p>
                            <p><i class="fas fa-clock mr-2 text-gray-400"></i>Du <?= date('d/m/y', strtotime($res['debut'])) ?> au <?= date('d/m/y', strtotime($res['fin'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php
    }

    private function afficher_placeholder_sidebar(): void
    {
    ?>
        <div class="bg-blue-50 border border-blue-100 p-8 rounded-xl text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                <i class="fas fa-user-plus text-blue-500 text-xl"></i>
            </div>
            <h4 class="text-blue-900 font-bold mb-2">Nouveau groupe</h4>
            <p class="text-blue-700 text-xs leading-relaxed">
                Vous pourrez ajouter des membres et assigner un chef une fois l'équipe créée.
            </p>
        </div>
<?php
    }
}
