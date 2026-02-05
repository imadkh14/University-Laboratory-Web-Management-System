<?php
require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/ActualiteFormFields.php';

class VueActualiteEdit extends VueGenerale
{
    protected function afficher_corps()
    {
        $actu = $this->data['actualite'];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">
                <?php (new EntetePage("Modifier l'Actualité", "Mise à jour de : " . $actu['titre'], "Édition"))->render(); ?>
                <div class="mb-6">
                    <a href="/LabApp/admin/parametres?tab=actualites" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mt-6">
                    <form action="/LabApp/admin/actualites/<?= $actu['id'] ?>/update" method="POST" enctype="multipart/form-data">
                        <?php (new ActualiteFormFields($actu))->render(); ?>

                        <div class="flex justify-end pt-4 border-t">
                            <button type="submit" class="bg-amber-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-amber-700 shadow-lg flex items-center gap-2 transition">
                                <i class="fas fa-sync-alt"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
