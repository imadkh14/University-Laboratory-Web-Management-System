<?php
require_once __DIR__ . '/Component.php';

class Footer extends Component {
    // Attributs pour les informations dynamiques
    private $nomUniv;
    private $logoUniv;
    private $lieu;
    private $phone;
    private $email;
    private $menuItems;

    public function __construct($data, $assetHelper) {
        $p = $data['parametres'] ?? [];
        
        // Affectation des valeurs aux attributs
        $this->nomUniv = $p['nom_universite'] ?? '';
        $this->logoUniv = $assetHelper($p['logo_universite'] ?? 'assets/imgs/logo_univ.png');
        $this->lieu = $p['lieu_univ'] ?? '';
        $this->phone = $p['num_phone'] ?? '';
        $this->email = $p['email_contact'] ?? '';
        
        // On récupère le même menu que pour le header
        $this->menuItems = [
            '/' => 'Accueil',
            '/projets' => 'Projets',
            '/publications' => 'Publications',
            '/equipements' => 'Équipements',
            '/membres' => 'Membres',
            '/contact' => 'Contact'
        ];
    }

    public function render(): void {
        ?>
        <footer class="bg-primary text-white py-10 mt-auto">
            <div class="container mx-auto px-10 flex flex-wrap justify-between gap-8">

                <div class="flex-1 min-w-[250px]">
                    <h3 class="font-serif text-xl font-bold mb-4 border-b border-white/20 pb-2">Contact</h3>
                    <ul class="space-y-3 text-gray-300">
                        <li>
                            <i class="fas fa-map-marker-alt mr-2 text-secondary"></i>
                            <?= $this->e($this->lieu) ?>
                        </li>
                        <li>
                            <a href="tel:<?= $this->e($this->phone) ?>" class="hover:text-secondary transition">
                                <i class="fas fa-phone mr-2 text-secondary"></i>
                                <?= $this->e($this->phone) ?>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:<?= $this->e($this->email) ?>" class="hover:text-secondary transition">
                                <i class="fas fa-envelope mr-2 text-secondary"></i>
                                <?= $this->e($this->email) ?>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <h3 class="font-serif text-xl font-bold mb-4 border-b border-white/20 pb-2">Liens rapides</h3>
                    <ul class="space-y-2">
                        <?php foreach ($this->menuItems as $url => $label): ?>
                            <li>
                                <a href="/LabApp<?= $url ?>" class="text-gray-300 hover:text-secondary transition flex items-center">
                                    <i class="fas fa-chevron-right mr-2 text-[10px]"></i>
                                    <?= $this->e($label) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="flex-1 min-w-[250px] flex flex-col items-center text-center">
                    <img src="<?= $this->logoUniv ?>" alt="Logo Université" class="h-24 mb-4 object-contain">
                    <p class="text-gray-300 text-sm max-w-xs"><?= $this->e($this->nomUniv) ?></p>
                </div>

            </div>
        </footer>
        </body>
        </html>
        <?php
    }
}