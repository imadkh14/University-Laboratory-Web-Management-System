<?php
require_once __DIR__ . '/../../VueGenerale.php';
require_once __DIR__ . '/../../components/EntetePage.php';
require_once __DIR__ . '/../../components/EquipementFormFields.php';

class VueEquipementEdit extends VueGenerale
{
    protected function afficher_corps()
    {
        $eq = $this->data['equipement'];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">

                <?php (new EntetePage("Modifier l'Équipement", "Modifiez les informations de l'équipement #" . $eq['id'], "Administration"))->render(); ?>

                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 mt-8">
                    <div class="flex justify-between items-center mb-6 border-b pb-4">
                        <h3 class="text-xl font-bold text-gray-800 font-serif flex items-center gap-2">
                            <i class="fas fa-edit text-secondary"></i> Informations
                        </h3>
                        <a href="/LabApp/admin/equipements" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>

                    <form action="/LabApp/admin/equipements/<?= $eq['id'] ?>/update" method="POST">
                        <?php (new EquipementFormFields($eq))->render(); ?>

                        <div class="text-right pt-4 border-t border-gray-100">
                            <button type="submit" class="bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md transform hover:-translate-y-0.5 flex items-center gap-2 ml-auto">
                                <i class="fas fa-save"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
