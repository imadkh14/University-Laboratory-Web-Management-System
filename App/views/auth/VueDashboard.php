<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/DashboardHero.php';
require_once __DIR__ . '/../components/StatCardColor.php';
require_once __DIR__ . '/../components/PublicationCard.php';
require_once __DIR__ . '/../components/DocumentCard.php';
require_once __DIR__ . '/../components/ReservationItem.php';
require_once __DIR__ . '/../components/MiniProjectCard.php';

class VueDashboard extends VueGenerale
{
    private DashboardHero $hero;
    private array $statsCompo = [];
    private array $projetsCompo = [];
    private array $publicationsCompo = [];
    private array $documentsCompo = [];
    private array $reservationsCompo = [];
    private bool $peutCreerProjet;

    public function __construct(array $data)
    {
        parent::__construct($data);
        $u = $this->data['user'];
        $uid = (int)$u['id'];

        $this->hero = new DashboardHero($u); // Le Hero contient le bouton déconnexion

        $s = $this->data['stats'];
        $this->statsCompo[] = new StatCardColor("Projets Actifs", $s['nb_projets'], "fa-project-diagram", "from-blue-500 to-blue-600", "text-blue-400");
        $this->statsCompo[] = new StatCardColor("Publications", $s['nb_publications'], "fa-book-open", "from-purple-500 to-purple-600", "text-purple-400");
        $this->statsCompo[] = new StatCardColor("Réservations", $s['nb_reservations'], "fa-clock", "from-orange-400 to-orange-500", "text-orange-300");

        foreach (($this->data['projets'] ?? []) as $p) {
            $this->projetsCompo[] = new MiniProjectCard($p, $uid);
        }

        foreach (($this->data['publications'] ?? []) as $pub) {
            $this->publicationsCompo[] = new PublicationCard($pub);
        }

        foreach (($this->data['documents'] ?? []) as $doc) {
            $this->documentsCompo[] = new DocumentCard($doc, true);
        }

        foreach (($this->data['reservations'] ?? []) as $res) {
            $this->reservationsCompo[] = new ReservationItem($res);
        }
        // Limiter à 5 réservations pour ne pas surcharger l'affichage
        $this->reservationsCompo = array_slice($this->reservationsCompo, 0, 5);

        $gradesAutorises = ['MCA', 'Professeur', 'Professor', 'Maitre de conference A'];
        $this->peutCreerProjet = ($u['role'] === 'admin') || in_array($u['grade'] ?? '', $gradesAutorises);
    }

    protected function afficher_corps()
    {
?>
        <div class="bg-slate-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-7xl">

                <?php $this->hero->render(); ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <?php foreach ($this->statsCompo as $stat) $stat->render(); ?>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-10">
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-xl font-bold flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-sm"><i class="fas fa-tasks"></i></span>
                                    Mes Projets
                                </h2>
                                <?php if ($this->peutCreerProjet): ?>
                                    <a href="projets/create" class="text-[10px] font-bold text-blue-600 bg-blue-100 border border-blue-600 px-3 py-1 rounded-full hover:bg-blue-600 hover:text-white transition">
                                        <i class="fas fa-plus"></i> Nouveau
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <?php foreach ($this->projetsCompo as $p) $p->render(); ?>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-xl font-bold flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-sm"><i class="fas fa-newspaper"></i></span>
                                    Mes Publications
                                </h2>
                                <div class="flex gap-2">
                                    <a href="/LabApp/publications/mon-rapport" target="_blank" class="text-[10px] font-bold text-red-600 bg-red-50 border border-red-600 px-3 py-1 rounded-full hover:bg-red-600 hover:text-white transition" title="Télécharger mon rapport bibliographique">
                                        <i class="fas fa-file-pdf mr-1"></i> Rapport PDF
                                    </a>
                                    <a href="/LabApp/publications/create" class="text-[10px] font-bold text-purple-600 bg-purple-100 border border-purple-600 px-3 py-1 rounded-full hover:bg-purple-600 hover:text-white transition">
                                        <i class="fas fa-plus mr-1"></i> Ajouter
                                    </a>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <?php foreach ($this->publicationsCompo as $pub) $pub->render(); ?>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1 space-y-8">
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-folder text-slate-400"></i> Mes Documents</h2>
                                <a href="profil/edit" class="text-[10px] font-bold text-secondary bg-teal-50 border border-secondary px-3 py-1 rounded-full hover:bg-secondary hover:text-white transition">
                                    <i class="fas fa-plus mr-1"></i> Gérer
                                </a>
                            </div>
                            <ul class="space-y-1">
                                <?php foreach ($this->documentsCompo as $doc) $doc->render(); ?>
                            </ul>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                            <h2 class="font-bold text-slate-800 flex items-center gap-2 mb-6"><i class="fas fa-calendar-alt text-slate-400"></i> Réservations</h2>
                            <div class="relative">
                                <div class="absolute left-[19px] top-3 bottom-3 w-0.5 bg-slate-100"></div>
                                <?php foreach ($this->reservationsCompo as $res) $res->render(); ?>
                            </div>
                            <a href="equipements" class="block w-full text-center mt-6 py-2 rounded-lg border border-dashed border-secondary text-xs font-bold text-slate-500 hover:text-secondary transition">
                                <i class="fas fa-plus mr-1"></i> Réserver une ressource
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
<?php
    }
}
