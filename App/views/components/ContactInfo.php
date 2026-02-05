<?php
require_once __DIR__ . '/Component.php';

class ContactInfo extends Component
{
    private array $p;

    public function __construct(array $params)
    {
        $this->p = $params;
    }

    public function render(): void
    {
?>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 h-full">
            <h3 class="text-xl font-bold text-gray-800 mb-6 font-serif border-b pb-4">Nos Coordonnées</h3>

            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase mb-1">Adresse</p>
                        <p class="text-gray-700 text-sm leading-relaxed">
                            <?= htmlspecialchars($this->p['lieu_univ'] ?? 'Laboratoire de Recherche, Université X, BP 123, Ville') ?>
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600 flex-shrink-0">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase mb-1">Email</p>
                        <a href="mailto:<?= htmlspecialchars($this->p['email_contact'] ?? 'contact@labo.dz') ?>" class="text-gray-700 text-sm hover:text-primary transition">
                            <?= htmlspecialchars($this->p['email_contact'] ?? 'contact@labo.dz') ?>
                        </a>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 flex-shrink-0">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase mb-1">Téléphone</p>
                        <p class="text-gray-700 text-sm">
                            <?= htmlspecialchars($this->p['num_phone'] ?? '+213 00 00 00 00') ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase mb-4">Suivez-nous</p>
                <div class="flex gap-3">
                    <a href="<?= htmlspecialchars($this->p['facebook'] ?? '#') ?>" class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-blue-600 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= htmlspecialchars($this->p['linkdin'] ?? '#') ?>" class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-blue-700 hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
                    <a href="<?= htmlspecialchars($this->p['url_site_universite'] ?? '#') ?>" class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-blue-400 hover:text-white transition"><i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
        </div>
<?php
    }
}
