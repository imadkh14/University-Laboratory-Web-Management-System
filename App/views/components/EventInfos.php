<?php
class EventInfos extends Component
{
    private $evt;
    private $dateEvt;
    private $dateComplete;
    private $nbInscrits;
    private $estPasse;
    private $userConnecte;
    private $estInscrit;

    public function __construct($evt, $dateEvt, $dateComplete, $nbInscrits, $estPasse, $userConnecte, $estInscrit)
    {
        $this->evt = $evt;
        $this->dateEvt = $dateEvt;
        $this->dateComplete = $dateComplete;
        $this->nbInscrits = $nbInscrits;
        $this->estPasse = $estPasse;
        $this->userConnecte = $userConnecte;
        $this->estInscrit = $estInscrit;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Inscription</h3>
            <?php if ($this->estPasse): ?>
                <div class="bg-gray-100 text-gray-600 p-4 rounded-lg text-center"><i class="fas fa-calendar-times text-2xl mb-2"></i>
                    <p class="text-sm font-medium">Cet événement est terminé</p>
                </div>
            <?php elseif (!$this->evt['est_ouvert']): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-lg text-center border border-red-100"><i class="fas fa-door-closed text-2xl mb-2"></i>
                    <p class="text-sm font-medium">Les inscriptions sont closes</p>
                </div>
            <?php elseif (!$this->userConnecte): ?>
                <div class="text-center">
                    <p class="text-gray-600 text-sm mb-4">Connectez-vous pour vous inscrire.</p><a href="<?= Router::url('/login') ?>" class="w-full block bg-secondary text-white font-bold py-3 px-4 rounded-lg transition text-center">Se connecter</a>
                </div>
            <?php elseif ($this->estInscrit): ?>
                <div class="text-center">
                    <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-4"><i class="fas fa-check-circle text-2xl mb-2"></i>
                        <p class="font-medium">Vous êtes inscrit !</p>
                    </div>
                    <form action="<?= Router::url('/evenements/' . $this->evt['id'] . '/desinscrire') ?>" method="POST"><button type="submit" class="w-full bg-red-100 text-red-700 font-bold py-3 px-4 rounded-lg transition">Annuler mon inscription</button></form>
                </div>
            <?php else: ?>
                <div class="text-center">
                    <p class="text-gray-600 text-sm mb-4">Rejoignez les <?= $this->nbInscrits ?> participants.</p>
                    <form action="<?= Router::url('/evenements/' . $this->evt['id'] . '/inscrire') ?>" method="POST"><button type="submit" class="w-full bg-secondary text-white font-bold py-3 px-4 rounded-lg transition">S'inscrire maintenant</button></form>
                </div>
            <?php endif; ?>

            <div class="mt-6 pt-6 border-t border-gray-100 space-y-4">
                <?= $this->renderRow('calendar', 'Date', $this->dateComplete, 'blue') ?>
                <?= $this->renderRow('clock', 'Heure', date('H:i', $this->dateEvt), 'purple') ?>
                <?= $this->renderRow($this->evt['est_public'] ? 'globe' : 'lock', 'Accès', $this->evt['est_public'] ? 'Ouvert au public' : 'Membres uniquement', 'green') ?>
            </div>
        </div>
<?php
    }

    private function renderRow($icon, $label, $val, $color)
    {
        return "<div class='flex items-start gap-3'>
            <div class='w-10 h-10 rounded-full bg-{$color}-50 flex items-center justify-center text-{$color}-600 flex-shrink-0'><i class='fas fa-{$icon}'></i></div>
            <div><p class='text-xs font-bold text-gray-400 uppercase'>{$label}</p><p class='text-gray-800 text-sm'>{$val}</p></div>
        </div>";
    }
}
