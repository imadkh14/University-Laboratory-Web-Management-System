<?php
require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/ActualiteFormFields.php';

class VueActualiteCreate extends VueGenerale
{
    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">
                <?php (new EntetePage("Nouvelle Actualité", "Publiez une information importante.", "Administration"))->render(); ?>
                <div class="mb-6">
                    <a href="/LabApp/admin/parametres?tab=actualites" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Retour aux paramètres
                    </a>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mt-6">
                    <form action="/LabApp/admin/actualites/store" method="POST" enctype="multipart/form-data">
                        <?php (new ActualiteFormFields())->render(); ?>

                        <div class="flex justify-end pt-4 border-t">
                            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 shadow-lg flex items-center gap-2 transition">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
