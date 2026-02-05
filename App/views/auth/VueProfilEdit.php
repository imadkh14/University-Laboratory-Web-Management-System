<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/FlashMessage.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/ProfileSidebar.php';
require_once __DIR__ . '/../components/ProfileFormFields.php';

class VueProfilEdit extends VueGenerale
{
    private EntetePage $entete;
    private ProfileSidebar $sidebar;
    private ProfileFormFields $champs;
    private ?FlashMessage $flash = null;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->entete = new EntetePage(
            "Modifier mon Profil",
            "Mettez à jour vos informations personnelles, votre biographie et votre photo.",
            "Mon Compte"
        );

        $this->sidebar = new ProfileSidebar($this->data['user'], $this->data['documents'] ?? []);
        $this->champs = new ProfileFormFields($this->data['user']);

        if (!empty($this->data['message'])) {
            $this->flash = new FlashMessage($this->data['message'], $this->data['messageType'] ?? 'error');
        }
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php $this->entete->render(); ?>

                <div class="max-w-4xl mx-auto">

                    <?php if ($this->flash) $this->flash->render(); ?>

                    <form action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-1">
                            <?php $this->sidebar->render(); ?>
                        </div>

                        <div class="lg:col-span-2">
                            <?php $this->champs->render(); ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php $this->afficher_scripts(); ?>
    <?php
    }

    private function afficher_scripts()
    {
    ?>
        <script>
            // Script Preview Photo
            document.getElementById('photo_upload')?.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.getElementById('preview-photo');
                    img.style.opacity = 0;
                    setTimeout(() => {
                        img.src = e.target.result;
                        img.style.opacity = 1;
                    }, 150);
                };
                reader.readAsDataURL(file);
            });

            // Script Nom de fichier
            function updateFileName(input) {
                const textSpan = document.getElementById('file-name');
                const label = document.getElementById('upload-label');
                const icon = document.getElementById('upload-icon');
                if (input.files.length > 0) {
                    textSpan.textContent = input.files[0].name;
                    textSpan.classList.add('text-green-600', 'font-bold');
                    label.classList.add('border-green-300', 'bg-green-50');
                    icon.className = "fas fa-check-circle text-green-500 mr-2 text-xl";
                }
            }
        </script>
<?php
    }
}
