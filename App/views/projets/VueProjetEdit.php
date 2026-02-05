<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/ProjectInfoForm.php';
require_once __DIR__ . '/../components/TeamManager.php';
require_once __DIR__ . '/../components/PublicationManager.php';
require_once __DIR__ . '/../components/PartnerManager.php';

class VueProjetEdit extends VueGenerale
{
    // Attributs de la vue
    private array $projet;
    private bool $isAdmin;
    private array $membres;
    private array $tousUtilisateurs;
    private array $publicationsProjet;
    private array $publicationsBase;
    private array $partenairesProjet;
    private array $partenairesBase;
    private array $responsables;
    private ?string $message;

    public function __construct(array $data)
    {
        parent::__construct($data);

        // Mapping des données vers les attributs
        $this->projet           = $data['projet'] ?? [];
        $this->isAdmin          = $data['is_admin'] ?? false;
        $this->membres          = $data['membres'] ?? [];
        $this->tousUtilisateurs = $data['tous_utilisateurs'] ?? [];
        $this->publicationsProjet = $data['projet_pubs'] ?? [];
        $this->publicationsBase = $data['publications_disponibles'] ?? [];
        $this->partenairesProjet = $data['partenaires'] ?? [];
        $this->partenairesBase  = $data['tous_partenaires'] ?? [];
        $this->responsables     = $data['responsables'] ?? [];
        $this->message          = $data['message'] ?? null;
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-6xl">

                <?php (new EntetePage(
                    "Gestion du Projet",
                    "Mise à jour des informations, de l'équipe et des contributions scientifiques.",
                    "Édition"
                ))->render(); ?>

                <div class="flex justify-between items-center mb-8">
                    <a href="../../dashboard" class="text-gray-500 hover:text-primary text-sm flex items-center gap-2 transition font-medium">
                        <i class="fas fa-arrow-left"></i> Retour au tableau de bord
                    </a>
                    <div class="flex items-center gap-4">
                        <a href="../../projets/<?= $this->projet['id'] ?>/rapport"
                            target="_blank"
                            class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold px-4 py-2 rounded-lg flex items-center gap-2 transition shadow-md">
                            <i class="fas fa-file-pdf"></i> Générer un rapport PDF
                        </a>
                        <a href="../../projets/<?= $this->projet['id'] ?>" class="text-secondary hover:underline text-sm font-bold flex items-center gap-2">
                            <i class="fas fa-external-link-alt"></i> Voir la fiche publique
                        </a>
                    </div>
                </div>

                <?php if ($this->message): ?>
                    <div class="mb-8 p-4 bg-blue-50 text-blue-700 border border-blue-200 rounded-xl flex items-center gap-3 animate-fade-in">
                        <i class="fas fa-info-circle"></i>
                        <span class="font-medium"><?= htmlspecialchars($this->message) ?></span>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                    <div class="lg:col-span-2">
                        <?php (new ProjectInfoForm(
                            $this->projet,
                            $this->responsables,
                            $this->isAdmin
                        ))->render(); ?>
                    </div>
                    <div class="lg:col-span-1">
                        <?php (new TeamManager(
                            (int)$this->projet['id'],
                            (int)$this->projet['responsable_id'],
                            $this->membres,
                            $this->tousUtilisateurs
                        ))->render(); ?>
                    </div>
                </div>

                <div class="space-y-8">
                    <?php (new PublicationManager(
                        (int)$this->projet['id'],
                        $this->publicationsProjet,
                        $this->publicationsBase
                    ))->render(); ?>

                    <?php (new PartnerManager(
                        $this->partenairesProjet,
                        $this->partenairesBase
                    ))->render(); ?>
                </div>

            </div>
        </div>
<?php
    }
}
