<?php
require_once __DIR__ . '/Component.php';
require_once __DIR__ . '/PartnerCard.php';

class PartnerManager extends Component
{
    private array $partenairesActuels;
    private array $tousPartenaires;

    public function __construct(array $partenairesActuels, array $tousPartenaires)
    {
        $this->partenairesActuels = $partenairesActuels;
        $this->tousPartenaires = $tousPartenaires;
    }

    public function render(): void
    {
?>
        <div id="part-section" class="mt-8 bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center gap-4 mb-8 border-b pb-6">
                <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-xl">
                    <i class="fas fa-handshake"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 font-serif">Partenaires du projet</h2>
                    <p class="text-gray-500 text-sm">Gérez les institutions et entreprises collaboratrices.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wider flex items-center gap-2">
                        <i class="fas fa-link text-blue-500"></i> Lier un partenaire existant
                    </h4>
                    <form action="" method="POST" class="flex gap-2">
                        <input type="hidden" name="add_partenaire" value="1">
                        <select name="new_partenaire_id" class="w-full px-3 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">Choisir un partenaire...</option>
                            <?php foreach ($this->tousPartenaires as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-bold hover:bg-blue-700 transition shadow-sm">
                            Ajouter
                        </button>
                    </form>
                </div>

                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wider flex items-center gap-2">
                        <i class="fas fa-plus-circle text-green-500"></i> Nouveau partenaire
                    </h4>
                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="create_partenaire" value="1">

                        <input type="text" name="new_part_nom" placeholder="Nom de l'entité (ex: Université de Chlef)" required
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1 ml-1">Type d'entité</label>
                                <select name="new_part_type" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm bg-white">
                                    <option value="universite">Université</option>
                                    <option value="entreprise">Entreprise</option>
                                    <option value="organisme">Organisme</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1 ml-1">Logo (Image)</label>
                                <div class="relative group">
                                    <input type="file" name="new_part_logo" accept="image/*" id="file-upload" class="hidden">
                                    <label for="file-upload" class="flex items-center justify-center w-full px-3 py-2 border border-dashed border-gray-300 rounded-lg bg-white text-gray-500 text-xs cursor-pointer hover:border-green-500 hover:text-green-600 transition">
                                        <i class="fas fa-cloud-upload-alt mr-2"></i> Choisir un fichier
                                    </label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white py-2.5 rounded-lg font-bold text-sm hover:bg-green-700 transition shadow-md">
                            Créer et associer au projet
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($this->partenairesActuels as $part): ?>
                    <div class="relative group">
                        <form action="" method="POST" class="absolute top-3 right-3 z-10" onsubmit="return confirm('Détacher ce partenaire du projet ?');">
                            <input type="hidden" name="remove_partenaire_id" value="<?= $part['id'] ?>">
                            <button type="submit" class="bg-white text-red-500 w-8 h-8 rounded-full shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-50">
                                <i class="fas fa-unlink text-xs"></i>
                            </button>
                        </form>

                        <?php
                        $card = new PartnerCard($part);
                        $card->render();
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
<?php
    }
}
