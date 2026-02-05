<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/EntetePage.php';
require_once __DIR__ . '/../components/ProjectPartnersSelect.php';
require_once __DIR__ . '/../components/ResponsableBlock.php';

class VueProjetCreate extends VueGenerale
{
    private string $message;
    private EntetePage $entete;
    private ProjectPartnersSelect $partnersSelect;
    private ResponsableBlock $responsableBlock;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->message = $this->data['message'] ?? '';

        // Initialisation des composants
        $this->entete = new EntetePage(
            "Soumettre un projet",
            "Remplissez le formulaire ci-dessous pour initier un nouveau projet de recherche. Celui-ci sera soumis à validation.",
            "Nouveau Projet"
        );

        $this->partnersSelect = new ProjectPartnersSelect(
            $this->data['partenaires'] ?? []
        );

        $this->responsableBlock = new ResponsableBlock(
            $this->data['is_admin'] ?? false,
            $this->data['liste_responsables'] ?? []
        );
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-3xl">

                <?php $this->entete->render(); ?>

                <div class="mb-8">
                    <a href="../dashboard" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 transition w-fit">
                        <i class="fas fa-arrow-left"></i> Retour au tableau de bord
                    </a>
                </div>

                <?php if ($this->message): ?>
                    <div class="bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 mb-8 flex items-start gap-3 shadow-sm">
                        <i class="fas fa-exclamation-triangle mt-0.5"></i>
                        <div><span class="font-bold block">Erreur</span><?= $this->e($this->message) ?></div>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-8 font-serif border-b pb-4 flex items-center gap-2">
                        <i class="fas fa-pen-nib text-secondary"></i> Détails du projet
                    </h3>

                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Titre du projet <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-heading"></i></div>
                                <input type="text" name="titre" required class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition" placeholder="Ex: Développement d'une IA pour...">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Thématique <span class="text-red-500">*</span></label>
                                <input type="text" name="theme" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition" placeholder="Ex: Robotique...">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Type de financement</label>
                                <select name="type_financement" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition">
                                    <option value="Interne">Interne (Fonds propres)</option>
                                    <option value="National">National (Ministère)</option>
                                    <option value="International">International</option>
                                    <option value="Prive">Privé / Entreprise</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Description détaillée</label>
                            <textarea name="description" rows="5" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition" placeholder="Décrivez les objectifs..."></textarea>
                        </div>

                        <?php $this->partnersSelect->render(); ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-6 rounded-xl border border-gray-200">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Date de début <span class="text-red-500">*</span></label>
                                <input type="date" name="date_debut" required class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Date de fin (estimée)</label>
                                <input type="date" name="date_fin" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition">
                            </div>
                        </div>

                        <?php $this->responsableBlock->render(); ?>

                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="submit" class="bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary shadow-lg transform hover:-translate-y-0.5 active:scale-95 transition flex items-center gap-2">
                                <span>Soumettre le projet</span>
                                <i class="fas fa-paper-plane ml-1"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<?php
    }
}
