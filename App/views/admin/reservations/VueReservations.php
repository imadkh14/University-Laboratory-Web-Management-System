<?php

require_once __DIR__ . '/../../VueGenerale.php';

class VueReservations extends VueGenerale
{
    protected function afficher_corps()
    {
        $reservations = $this->data['reservations'] ?? [];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-6xl">

                <!-- En-tête -->
                <div class="text-center mb-10">
                    <span class="inline-block bg-blue-100 rounded-full px-3 py-1 text-xs font-semibold text-blue-800 mb-2">
                        Administration
                    </span>
                    <h1 class="text-4xl font-bold font-serif text-primary mb-3">Gestion des Réservations</h1>
                    <p class="text-gray-600 max-w-2xl mx-auto text-sm mb-6">
                        Validez les demandes de réservation et gérez les conflits de planning.
                    </p>

                    <div class="flex justify-center gap-4">
                        <a href="/LabApp/admin" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 border border-transparent hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-arrow-left"></i> Tableau de bord
                        </a>
                    </div>
                </div>

                <!-- Liste des demandes -->
                <div class="space-y-6">
                    <?php if (empty($reservations)): ?>
                        <div class="bg-white p-12 rounded-xl shadow-sm text-center border border-dashed border-gray-300">
                            <div class="text-gray-300 mb-4 text-5xl"><i class="far fa-calendar-check"></i></div>
                            <h3 class="text-lg font-bold text-gray-700">Aucune demande en attente</h3>
                            <p class="text-gray-500">Toutes les réservations ont été traitées.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reservations as $res): ?>
                            <?php $this->afficher_carte_reservation($res); ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    <?php
    }

    private function afficher_carte_reservation($res)
    {
        $conflits = $res['conflits'] ?? [];
        $hasConflits = !empty($conflits);
        $borderClass = $hasConflits ? 'border-l-4 border-l-red-500' : 'border-l-4 border-l-blue-500';
    ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden <?= $borderClass ?>">
            <div class="p-6">
                <div class="flex flex-col md:flex-row justify-between items-start gap-6">

                    <!-- Infos Réservation -->
                    <div class="flex-grow">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded uppercase tracking-wide">
                                En attente
                            </span>
                            <span class="text-sm text-gray-500">
                                Demandé par <span class="font-bold text-gray-800"><?= htmlspecialchars($res['utilisateur_prenom'] . ' ' . $res['utilisateur_nom']) ?></span>
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            <?= htmlspecialchars($res['equipement_nom']) ?>
                            <span class="text-sm font-normal text-gray-500">(<?= htmlspecialchars($res['equipement_categorie']) ?>)</span>
                        </h3>

                        <div class="flex items-center gap-6 text-sm text-gray-600 mb-4">
                            <div class="flex items-center gap-2">
                                <i class="far fa-calendar-alt text-gray-400"></i>
                                Du <strong><?= date('d/m/Y H:i', strtotime($res['debut'])) ?></strong>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-arrow-right text-gray-300"></i>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="far fa-calendar-alt text-gray-400"></i>
                                Au <strong><?= date('d/m/Y H:i', strtotime($res['fin'])) ?></strong>
                            </div>
                        </div>

                        <!-- Section Conflits -->
                        <?php if ($hasConflits): ?>
                            <div class="bg-red-50 rounded-lg p-4 border border-red-100 mt-4">
                                <h4 class="text-red-800 font-bold text-sm mb-2 flex items-center gap-2">
                                    <i class="fas fa-exclamation-triangle"></i> Conflits détectés (<?= count($conflits) ?>)
                                </h4>
                                <ul class="space-y-2">
                                    <?php foreach ($conflits as $conf): ?>
                                        <li class="text-sm text-red-700 flex items-center justify-between bg-white p-2 rounded border border-red-100">
                                            <span>
                                                <strong><?= htmlspecialchars($conf['utilisateur_prenom'] . ' ' . $conf['utilisateur_nom']) ?></strong> :
                                                <?= date('d/m H:i', strtotime($conf['debut'])) ?> - <?= date('d/m H:i', strtotime($conf['fin'])) ?>
                                            </span>
                                            <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded font-bold">Confirmé</span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <p class="text-xs text-red-600 mt-2 italic">
                                    Attention : Valider cette demande annulera automatiquement les réservations conflictuelles ci-dessus.
                                </p>
                            </div>
                        <?php else: ?>
                            <div class="text-green-600 text-sm flex items-center gap-2 mt-2">
                                <i class="fas fa-check-circle"></i> Aucun conflit détecté.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-3 min-w-[150px]">
                        <form action="/LabApp/admin/reservations/<?= $res['id'] ?>/confirmer" method="POST">
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition flex items-center justify-center gap-2" onclick="return confirm('Confirmer cette réservation ? <?= $hasConflits ? '\nCela annulera les conflits existants.' : '' ?>')">
                                <i class="fas fa-check"></i> Valider
                            </button>
                        </form>

                        <form action="/LabApp/admin/reservations/<?= $res['id'] ?>/annuler" method="POST">
                            <button type="submit" class="w-full bg-white border border-red-200 text-red-600 hover:bg-red-50 font-bold py-2 px-4 rounded-lg transition flex items-center justify-center gap-2" onclick="return confirm('Refuser cette demande ?')">
                                <i class="fas fa-times"></i> Refuser
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
<?php
    }
}
