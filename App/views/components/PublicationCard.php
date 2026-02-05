<?php
require_once __DIR__ . '/Component.php';

class PublicationCard extends Component
{
    private $pub; 
    private $editable;
    private $projetId;

    public function __construct($pub, $editable = false, $projetId = null)
    {
        $this->pub = $pub;
        $this->editable = $editable;
        $this->projetId = $projetId;
    }

    public function render(): void
    {
        $types = [
            'article'       => ['icon' => 'fa-file-alt',       'color' => 'text-blue-600',   'bg' => 'bg-blue-50'],
            'these'         => ['icon' => 'fa-graduation-cap', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
            'rapport'       => ['icon' => 'fa-clipboard-list', 'color' => 'text-gray-600',   'bg' => 'bg-gray-50'],
            'communication' => ['icon' => 'fa-microphone',     'color' => 'text-green-600',  'bg' => 'bg-green-50'],
            'poster'        => ['icon' => 'fa-image',          'color' => 'text-pink-600',   'bg' => 'bg-pink-50'],
        ];

        $t = $types[$this->pub['type']] ?? ['icon' => 'fa-file', 'color' => 'text-gray-500', 'bg' => 'bg-gray-50'];
?>
        <article class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-lg transition-all duration-300 group flex flex-col gap-2 h-full">

            <div class="flex flex-wrap justify-between items-center mb-2 gap-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="<?= $t['bg'] ?> <?= $t['color'] ?> border border-gray-300 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                        <i class="fas <?= $t['icon'] ?>"></i>
                        <?= htmlspecialchars(ucfirst($this->pub['type'])) ?>
                    </span>

                    <?php if (!empty($this->pub['domaine'])): ?>
                        <span class="bg-gray-100 text-gray-600 border border-gray-200 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                            <i class="fas fa-tag text-gray-400"></i>
                            <?= htmlspecialchars($this->pub['domaine']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="flex items-center gap-2">
                    <?php if (!empty($this->pub['url_fichier'])): ?>
                        <a href="<?= $this->asset($this->pub['url_fichier']) ?>" target="_blank"
                            class="text-[10px] font-bold text-red-600 bg-red-50 border border-red-100 px-2 py-1 rounded hover:bg-red-100 transition flex items-center gap-1"
                            title="Télécharger le PDF">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($this->pub['doi'])): ?>
                        <a href="https://doi.org/<?= htmlspecialchars($this->pub['doi']) ?>" target="_blank"
                            class="text-[10px] font-bold text-blue-600 bg-blue-50 border border-blue-100 px-2 py-1 rounded hover:bg-blue-100 transition flex items-center gap-1"
                            title="Voir le DOI">
                            <i class="fas fa-external-link-alt"></i> DOI
                        </a>
                    <?php endif; ?>

                    <div class="h-4 w-px bg-gray-200 mx-1"></div>

                    <span class="text-xs text-gray-400 font-medium whitespace-nowrap">
                        <?= !empty($this->pub['date_publication']) ? date('M Y', strtotime($this->pub['date_publication'])) : '' ?>
                    </span>
                </div>
            </div>

            <h3 class="font-bold text-lg text-gray-900 leading-tight">
                <?= htmlspecialchars($this->pub['titre']) ?>
            </h3>

            <?php if (!empty($this->pub['auteurs'])): ?>
                <div class="flex flex-wrap gap-1 text-sm text-gray-600">
                    <i class="fas fa-users text-secondary mr-1 mt-1 text-xs"></i>
                    <?php foreach ($this->pub['auteurs'] as $index => $auteur): ?>
                        <a href="../membres/<?= $auteur['id'] ?>" class="hover:text-primary hover:underline font-medium transition text-sm">
                            <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                        </a><?= ($index < count($this->pub['auteurs']) - 1) ? ',' : '' ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($this->pub['resume'])): ?>
                <p class="text-sm text-gray-500 line-clamp-2 mt-1 mb-auto">
                    <?= htmlspecialchars(substr($this->pub['resume'], 0, 150)) . (strlen($this->pub['resume']) > 150 ? '...' : '') ?>
                </p>
            <?php endif; ?>

            <?php if ($this->editable): ?>
                <div class="mt-4 pt-3 border-t border-gray-100 flex justify-end gap-3">

                    <a href="/LabApp/publications/<?= $this->pub['id'] ?>/edit?redirect_projet_id=<?= $this->projetId ?? '' ?>"
                        class="text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded transition flex items-center gap-2">
                        <i class="fas fa-edit"></i> Modifier
                    </a>

                    <form action="/LabApp/publications/<?= $this->pub['id'] ?>/delete" method="POST"
                        onsubmit="return confirm('Voulez-vous retirer cette publication de ce projet ?\n(Elle restera disponible dans la base documentaire globale).');"
                        class="m-0">

                        <input type="hidden" name="projet_id" value="<?= $this->projetId ?? '' ?>">

                        <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded transition flex items-center gap-2">
                            <i class="fas fa-unlink"></i> Retirer
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </article>
<?php
    }
}
