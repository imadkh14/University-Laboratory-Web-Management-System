<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FlashMessage.php';
require_once __DIR__ . '/../components/AuthorSelect.php';
require_once __DIR__ . '/../components/FileUpload.php';
require_once __DIR__ . '/../components/PublicationFormFields.php';

class VuePublicationCreate extends VueGenerale
{
    private $projetId;
    private array $domaines;
    private ?string $message;
    private string $backUrl;
    private string $backLabel;

    public function __construct(array $data)
    {
        parent::__construct($data);

        // Initialisation des données
        $this->projetId = $this->data['projet_id_prefill'] ?? null;
        $this->domaines = $this->data['domaines'] ?? [];
        $this->message  = $this->data['message'] ?? null;

        // Détermination du lien de retour
        if ($this->projetId) {
            $this->backUrl = "/LabApp/projets/" . $this->projetId . "/edit";
            $this->backLabel = "Retour au projet";
        } else {
            $this->backUrl = "/LabApp/dashboard";
            $this->backLabel = "Retour au tableau de bord";
        }
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">

                <?php (new EntetePage(
                    "Déposer une publication",
                    "Ajoutez un nouvel article, une thèse ou une conférence à la base documentaire du laboratoire.",
                    "Production Scientifique"
                ))->render(); ?>

                <div class="mb-8">
                    <a href="<?= $this->backUrl ?>" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition w-fit">
                        <i class="fas fa-arrow-left"></i>
                        <?= $this->backLabel ?>
                    </a>
                </div>

                <?php if ($this->message): ?>
                    <?php (new FlashMessage($this->message, 'error'))->render(); ?>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-8 font-serif border-b pb-4 flex items-center gap-2">
                        <i class="fas fa-file-medical text-secondary"></i> Informations du document
                    </h3>

                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
                        <input type="hidden" name="projet_id" value="<?= $this->e($this->projetId ?? '') ?>">

                        <?php (new PublicationFormFields([], $this->domaines))->render(); ?>

                        <?php (new AuthorSelect(
                            $this->data['tous_auteurs'] ?? [],
                            $_SESSION['user_id'] ?? null
                        ))->render(); ?>

                        <?php (new FileUpload("fichier"))->render(); ?>

                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="submit"
                                class="bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary shadow-lg transform hover:-translate-y-0.5 active:scale-95 transition flex items-center gap-2">
                                <span>Enregistrer la publication</span>
                                <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
