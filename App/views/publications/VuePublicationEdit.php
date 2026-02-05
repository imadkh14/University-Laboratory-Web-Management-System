<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FlashMessage.php';
require_once __DIR__ . '/../components/AuthorSelect.php';
require_once __DIR__ . '/../components/FileUpload.php';
require_once __DIR__ . '/../components/PublicationFormFields.php';

class VuePublicationEdit extends VueGenerale
{
    private array $pub;
    private array $domaines;
    private array $users;
    private array $currentAuteursIds;
    private ?string $message;
    private string $messageType;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->pub               = $data['pub'] ?? [];
        $this->domaines          = $data['domaines'] ?? [];
        $this->users             = $data['tous_auteurs'] ?? [];
        $this->currentAuteursIds = $data['current_auteurs_ids'] ?? [];
        $this->message           = $data['message'] ?? null;

        $this->messageType = (strpos($this->message ?? '', 'Succès') !== false) ? 'success' : 'error';
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">

                <?php (new EntetePage(
                    "Modifier la publication",
                    "Mettez à jour les informations, les auteurs ou le fichier associé à ce document.",
                    "Édition"
                ))->render(); ?>

                <div class="mb-8">
                    <a href="/LabApp/dashboard" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition w-fit">
                        <i class="fas fa-arrow-left"></i> Retour au tableau de bord
                    </a>
                </div>

                <?php if ($this->message): ?>
                    <?php (new FlashMessage($this->message, $this->messageType))->render(); ?>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-8 font-serif border-b pb-4 flex items-center gap-2">
                        <i class="fas fa-edit text-secondary"></i> Détails du document
                    </h3>

                    <form action="/LabApp/publications/<?= $this->pub['id'] ?>/edit" method="POST" enctype="multipart/form-data" class="space-y-8">

                        <?php (new PublicationFormFields($this->pub, $this->domaines))->render(); ?>

                        <?php (new AuthorSelect($this->users, $this->currentAuteursIds))->render(); ?>

                        <?php (new FileUpload("fichier", "Fichier joint (PDF)", ".pdf"))->render(); ?>

                        <div class="flex justify-end pt-4 border-t border-gray-100 gap-4">
                            <a href="/LabApp/dashboard" class="px-6 py-3 rounded-lg text-sm font-bold text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition">
                                Annuler
                            </a>
                            <button type="submit"
                                class="bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary shadow-lg transform hover:-translate-y-0.5 active:scale-95 transition flex items-center gap-2">
                                <span>Mettre à jour</span>
                                <i class="fas fa-sync-alt ml-1"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
