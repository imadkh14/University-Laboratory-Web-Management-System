<?php
require_once __DIR__ . '/../../VueGenerale.php';

class VueEvenementInscriptions extends VueGenerale
{
    public function __construct($donnees)
    {
        parent::__construct($donnees);
    }

    public function afficher_corps()
    {
        $evenement = $this->data['evenement'];
        $inscrits = $this->data['inscrits'];
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-7xl">

                <!-- En-tête -->
                <div class="text-center mb-10">
                    <span class="inline-block bg-blue-100 rounded-full px-3 py-1 text-xs font-semibold text-blue-800 mb-2">
                        Administration
                    </span>
                    <h1 class="text-4xl font-bold font-serif text-primary mb-3">Inscriptions : <?= htmlspecialchars($evenement['titre']) ?></h1>

                    <!-- Détails de l'événement -->
                    <div class="max-w-2xl mx-auto mb-6">
                        <div class="flex flex-wrap justify-center gap-3 mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                <?= ucfirst(htmlspecialchars($evenement['type'])) ?>
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                <i class="far fa-calendar-alt mr-1"></i>
                                <?= date('d/m/Y H:i', strtotime($evenement['date_evenement'])) ?>
                            </span>
                        </div>
                        <p class="text-gray-600 text-sm">
                            <?= htmlspecialchars($evenement['description'] ?? '') ?>
                        </p>
                    </div>

                    <div class="flex justify-center gap-4">
                        <a href="/LabApp/admin/evenements" class="text-gray-500 hover:text-primary text-sm font-medium flex items-center gap-2 px-4 py-2 border border-transparent hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-arrow-left"></i> Retour aux événements
                        </a>
                        <button onclick="window.print()" class="bg-white text-gray-700 border border-gray-300 px-5 py-2 rounded-lg font-bold hover:bg-gray-50 transition shadow-sm flex items-center gap-2">
                            <i class="fas fa-print"></i> Imprimer la liste
                        </button>
                    </div>
                </div>

                <!-- Liste des inscrits -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-10">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-bold tracking-wider">
                                    <th class="px-6 py-4">Utilisateur</th>
                                    <th class="px-6 py-4">Email</th>
                                    <th class="px-6 py-4">Date d'inscription</th>
                                    <th class="px-6 py-4">Statut</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (empty($inscrits)): ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">
                                            Aucun inscrit pour cet événement.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($inscrits as $inscrit): ?>
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs mr-3">
                                                        <?= strtoupper(substr($inscrit['nom'], 0, 1) . substr($inscrit['prenom'], 0, 1)) ?>
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">
                                                            <?= htmlspecialchars($inscrit['nom'] . ' ' . $inscrit['prenom']) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= htmlspecialchars($inscrit['email']) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= date('d/m/Y H:i', strtotime($inscrit['date_inscription'])) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <?php if ($inscrit['statut_inscription'] === 'inscrit'): ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check-circle mr-1"></i> Inscrit
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-times-circle mr-1"></i> Annulé
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <?php if ($inscrit['statut_inscription'] === 'inscrit'): ?>
                                                    <form action="/LabApp/admin/evenements/<?= $evenement['id'] ?>/inscriptions/<?= $inscrit['id'] ?>/annuler" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment annuler cette inscription ?');">
                                                        <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition-colors" title="Annuler l'inscription">
                                                            <i class="fas fa-ban mr-1"></i> Annuler
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <form action="/LabApp/admin/evenements/<?= $evenement['id'] ?>/inscriptions/<?= $inscrit['id'] ?>/accepter" method="POST" class="inline" onsubmit="return confirm('Voulez-vous ré-accepter cette inscription ?');">
                                                        <button type="submit" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1 rounded-md transition-colors" title="Accepter l'inscription">
                                                            <i class="fas fa-check mr-1"></i> Accepter
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    <?php
    }
}
