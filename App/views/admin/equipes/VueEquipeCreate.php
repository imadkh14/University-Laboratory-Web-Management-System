<?php
require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/FlashMessage.php';
require_once __DIR__ . '/../../components/EquipeFormFields.php';

class VueEquipeCreate extends VueGenerale
{
    private array $users;
    private string $message;

    private EntetePage $entete;
    private FlashMessage $flash;
    private EquipeFormFields $formFields;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->users = $this->data['users'] ?? [];
        $this->message = $this->data['message'] ?? '';

        $this->entete = new EntetePage(
            "Nouvelle Équipe",
            "Créez une nouvelle structure de recherche et assignez un responsable.",
            "Administration"
        );

        $this->flash = new FlashMessage($this->message, 'error');

        $this->formFields = new EquipeFormFields([], $this->users);
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">

                <?php $this->entete->render(); ?>

                <div class="mb-8">
                    <a href="/LabApp/admin/equipes" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition w-fit">
                        <i class="fas fa-arrow-left"></i>
                        Retour à la liste des équipes
                    </a>
                </div>

                <?php $this->flash->render(); ?>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-8 font-serif border-b pb-4 flex items-center gap-2">
                        <i class="fas fa-users-cog text-secondary"></i> Informations de l'équipe
                    </h3>

                    <form action="/LabApp/admin/equipes/store" method="POST" class="space-y-8">

                        <?php $this->formFields->render(); ?>

                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="submit"
                                class="bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary shadow-lg transform hover:-translate-y-0.5 active:scale-95 transition flex items-center gap-2">
                                <span>Créer l'équipe</span>
                                <i class="fas fa-check-circle ml-1"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
