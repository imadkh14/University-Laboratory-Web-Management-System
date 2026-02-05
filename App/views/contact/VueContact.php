<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/FlashMessage.php';
require_once __DIR__ . '/../components/ContactInfo.php';
require_once __DIR__ . '/../components/ContactForm.php';
require_once __DIR__ . '/../components/Map.php';

class VueContact extends VueGenerale
{
    private array $p;
    private array $old;
    private string $message;
    private string $messageType;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->p = $this->data['parametres'] ?? [];
        $this->old = $this->data['old'] ?? [];
        $this->message = $this->data['message'] ?? '';
        $this->messageType = $this->data['messageType'] ?? '';
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php
                (new EntetePage("Contactez-nous", "Vous souhaitez collaborer sur un projet de recherche, rejoindre nos équipes ou simplement poser une question ? Remplissez le formulaire ci-dessous.", "Collaboration"))->render();
                ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <div class="lg:col-span-1 space-y-6">
                        <?php (new ContactInfo($this->p))->render(); ?>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
                            <?php (new FlashMessage($this->message, $this->messageType))->render(); ?>
                            <?php (new ContactForm($this->old))->render(); ?>
                        </div>
                    </div>
                </div>

                <?php (new Map($this->p['map'] ?? null))->render(); ?>

            </div>
        </div>
<?php
    }
}
