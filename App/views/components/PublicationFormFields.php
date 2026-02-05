<?php
require_once __DIR__ . '/Component.php';

class PublicationFormFields extends Component
{
    private array $pub;
    private array $domaines;

    public function __construct(array $pub = [], array $domaines = [])
    {
        $this->pub = $pub;
        $this->domaines = $domaines;
    }

    public function render(): void
    {
?>
        <div class="mb-8">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                Titre <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-heading"></i>
                </div>
                <input type="text" name="titre" required
                    value="<?= $this->e($this->pub['titre'] ?? '') ?>"
                    placeholder="Titre complet de l'ouvrage ou de l'article..."
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                    Type <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-folder"></i>
                    </div>
                    <select name="type" required
                        class="w-full pl-10 pr-8 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary appearance-none">
                        <?php
                        $types = [
                            'article' => 'Article de revue',
                            'these' => 'Thèse',
                            'rapport' => 'Rapport',
                            'communication' => 'Conférence',
                            'poster' => 'Poster'
                        ];
                        foreach ($types as $val => $label): ?>
                            <option value="<?= $val ?>" <?= ($this->pub['type'] ?? '') == $val ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Domaine</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-tag"></i>
                    </div>
                    <input type="text" name="domaine" list="liste_domaines"
                        value="<?= $this->e($this->pub['domaine'] ?? '') ?>"
                        placeholder="Ex: IA, Big Data, Chimie..."
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary">
                    <datalist id="liste_domaines">
                        <?php foreach ($this->domaines as $d): ?>
                            <option value="<?= $this->e($d['domaine']) ?>">
                            <?php endforeach; ?>
                    </datalist>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Date de publication</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <input type="date" name="date_publication"
                        value="<?= $this->pub['date_publication'] ?? '' ?>"
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">DOI (Lien numérique)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-link"></i>
                    </div>
                    <input type="text" name="doi"
                        value="<?= $this->e($this->pub['doi'] ?? '') ?>"
                        placeholder="Ex: 10.1000/182..."
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary">
                </div>
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Résumé (Abstract)</label>
            <div class="relative">
                <div class="absolute top-3 left-3 flex items-start text-gray-400">
                    <i class="fas fa-align-left"></i>
                </div>
                <textarea name="resume" rows="4"
                    placeholder="Décrivez brièvement le contenu de la publication..."
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary"><?= $this->e($this->pub['resume'] ?? '') ?></textarea>
            </div>
        </div>
<?php
    }
}
