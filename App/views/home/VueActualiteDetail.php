<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/ActualiteDetailHeader.php';
require_once __DIR__ . '/../components/ActualiteDetailBody.php';

class VueActualiteDetail extends VueGenerale
{
    private ActualiteDetailHeader $header;
    private ActualiteDetailBody $body;

    public function __construct(array $data)
    {
        parent::__construct($data);

        $actu = $this->data['actualite'];

        // Initialisation des composants dans le constructeur
        $this->header = new ActualiteDetailHeader($actu);
        $this->body = new ActualiteDetailBody($actu);
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-white min-h-screen pb-20">
            <?php
            $this->header->render();
            $this->body->render();
            ?>
        </div>
<?php
    }
}
