<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/MemberHeader.php';
require_once __DIR__ . '/../components/MemberBio.php';
require_once __DIR__ . '/../components/DocumentCard.php';
require_once __DIR__ . '/../components/PublicationCard.php';

class VueMembreDetail extends VueGenerale
{
    protected function afficher_corps()
    {
        $d = $this->data;
        $m = $d['membre'];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4">

                <?php (new MemberHeader($m, $d['stats']))->render(); ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-1 space-y-8">

                        <?php (new MemberBio($m['biographie'] ?? null))->render(); ?>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
                                <i class="fas fa-folder-open text-secondary"></i> Documents Publics
                            </h3>
                            <?php if (empty($d['documents'])): ?>
                                <p class="text-gray-400 text-sm italic">Aucun document disponible.</p>
                            <?php else: ?>
                                <ul class="space-y-1">
                                    <?php foreach ($d['documents'] as $doc): ?>
                                        <?php (new DocumentCard($doc))->render(); ?>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <i class="fas fa-book-open text-secondary"></i> Publications
                        </h2>

                        <?php if (empty($d['publications'])): ?>
                            <div class="bg-white p-12 rounded-xl border border-dashed border-gray-300 text-center">
                                <i class="fas fa-feather-alt text-3xl text-gray-200 mb-3"></i>
                                <p class="text-gray-500">Aucune publication associée à ce membre.</p>
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-1 gap-6">
                                <?php foreach ($d['publications'] as $pub): ?>
                                    <?php (new PublicationCard($pub))->render(); ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
<?php
    }
}
