<?php
require_once __DIR__ . '/Component.php';

class DocumentCard extends Component
{
    private array $doc;
    private bool $avecSuppression;
    private string $ext;
    private string $iconBg;
    private string $icon;

    public function __construct(array $doc, bool $avecSuppression = false)
    {
        $this->doc = $doc;
        $this->avecSuppression = $avecSuppression;

        // Extraction de l'extension
        $this->ext = strtolower(pathinfo($doc['url_fichier'], PATHINFO_EXTENSION));

        // Détermination du style (Logique originale conservée)
        $this->setStyles();
    }

    private function setStyles(): void
    {
        // Mapping des couleurs par extension
        $styles = [
            'pdf'  => ['bg' => 'bg-red-100 text-red-600',    'icon' => 'fa-file-pdf'],
            'doc'  => ['bg' => 'bg-blue-100 text-blue-600',   'icon' => 'fa-file-word'],
            'docx' => ['bg' => 'bg-blue-100 text-blue-600',   'icon' => 'fa-file-word'],
            'txt'  => ['bg' => 'bg-blue-100 text-blue-600',   'icon' => 'fa-file-alt'],
            'xls'  => ['bg' => 'bg-green-100 text-green-600', 'icon' => 'fa-file-excel'],
            'xlsx' => ['bg' => 'bg-green-100 text-green-600', 'icon' => 'fa-file-excel'],
            'csv'  => ['bg' => 'bg-green-100 text-green-600', 'icon' => 'fa-file-csv'],
            'jpg'  => ['bg' => 'bg-purple-100 text-purple-600', 'icon' => 'fa-file-image'],
            'jpeg' => ['bg' => 'bg-purple-100 text-purple-600', 'icon' => 'fa-file-image'],
            'png'  => ['bg' => 'bg-purple-100 text-purple-600', 'icon' => 'fa-file-image'],
            'webp' => ['bg' => 'bg-purple-100 text-purple-600', 'icon' => 'fa-file-image'],
            'zip'  => ['bg' => 'bg-yellow-100 text-yellow-600', 'icon' => 'fa-file-archive'],
            'rar'  => ['bg' => 'bg-yellow-100 text-yellow-600', 'icon' => 'fa-file-archive'],
        ];

        $currentStyle = $styles[$this->ext] ?? ['bg' => 'bg-slate-100 text-slate-500', 'icon' => 'fa-file'];
        $this->iconBg = $currentStyle['bg'];
        $this->icon = $currentStyle['icon'];
    }

    public function render(): void
    {
        // Construire l'URL correcte : le chemin en BDD est déjà "assets/uploads/docs/..."
        $urlFichier = "/LabApp/public/" . ltrim($this->doc['url_fichier'], '/');
?>
        <li class="group flex items-center justify-between p-3 mb-3 bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-secondary/30 transition-all duration-300 transform hover:-translate-y-0.5">

            <div class="flex items-center gap-4 overflow-hidden w-full">
                <div class="flex-shrink-0 w-12 h-12 rounded-lg <?= $this->iconBg ?> flex items-center justify-center text-lg transition-transform group-hover:scale-110 duration-300">
                    <i class="fas <?= $this->icon ?>"></i>
                </div>

                <div class="flex-1 min-w-0 pr-2">
                    <a href="<?= $urlFichier ?>" target="_blank" class="text-sm font-bold text-slate-800 group-hover:text-secondary block truncate transition-colors mb-0.5">
                        <?= htmlspecialchars($this->doc['titre']) ?>
                    </a>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold uppercase text-slate-400 bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100">
                            <?= htmlspecialchars($this->doc['type']) ?>
                        </span>
                        <span class="text-[10px] text-slate-400 uppercase opacity-60">
                            <?= htmlspecialchars($this->ext) ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-1 pl-2 border-l border-slate-100 ml-2">
                <a href="<?= $urlFichier ?>" download
                    class="w-9 h-9 flex items-center justify-center rounded-lg text-slate-400 hover:bg-secondary/10 hover:text-secondary transition-all"
                    title="Télécharger">
                    <i class="fas fa-download"></i>
                </a>

                <?php if ($this->avecSuppression): ?>
                    <form action="documents/delete" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce document ?');" class="m-0">
                        <input type="hidden" name="doc_id" value="<?= $this->doc['id'] ?>">
                        <button type="submit"
                            class="w-9 h-9 flex items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all"
                            title="Supprimer">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </li>
<?php
    }
}
