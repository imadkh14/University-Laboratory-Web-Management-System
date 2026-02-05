<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= $titreRapport ?></title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 5px;
            color: #1a365d;
        }

        h2 {
            font-size: 14px;
            margin-top: 25px;
            border-bottom: 2px solid #2c5282;
            padding-bottom: 5px;
            color: #2c5282;
        }

        .meta {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-bottom: 20px;
        }

        .filters {
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 10px 15px;
            margin: 15px 0;
            font-size: 11px;
        }

        .filters span {
            display: inline-block;
            margin-right: 15px;
        }

        /* Statistiques */
        .stats-container {
            display: table;
            width: 100%;
            margin: 20px 0;
        }

        .stat-box {
            display: table-cell;
            width: 16%;
            text-align: center;
            padding: 12px 8px;
            border: 1px solid #e2e8f0;
            background-color: #f7fafc;
        }

        .stat-box.blue {
            border-top: 3px solid #3182ce;
        }

        .stat-box.green {
            border-top: 3px solid #38a169;
        }

        .stat-box.orange {
            border-top: 3px solid #dd6b20;
        }

        .stat-box.gray {
            border-top: 3px solid #718096;
        }

        .stat-box.purple {
            border-top: 3px solid #805ad5;
        }

        .stat-box.red {
            border-top: 3px solid #e53e3e;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #2d3748;
        }

        .stat-label {
            font-size: 10px;
            color: #718096;
            text-transform: uppercase;
        }

        /* Catégories */
        .categories-section {
            margin: 20px 0;
            padding: 10px;
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }

        .category-item {
            display: inline-block;
            background-color: #edf2f7;
            padding: 4px 10px;
            margin: 3px;
            border-radius: 12px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #2c5282;
            color: #fff;
            border: 1px solid #2c5282;
            padding: 8px;
            font-size: 11px;
            text-align: left;
        }

        td {
            border: 1px solid #e2e8f0;
            padding: 7px;
            font-size: 11px;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f7fafc;
        }

        .center {
            text-align: center;
        }

        .progress-bar {
            width: 80px;
            height: 10px;
            background-color: #e2e8f0;
            border-radius: 5px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 5px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 5px;
        }

        .progress-fill.low {
            background-color: #38a169;
        }

        .progress-fill.medium {
            background-color: #d69e2e;
        }

        .progress-fill.high {
            background-color: #e53e3e;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
            padding: 10px;
            border-top: 1px solid #e2e8f0;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>

    <!-- TITRE -->
    <h1><?= $titreRapport ?></h1>
    <div class="meta">
        Généré le <?= date('d/m/Y à H:i') ?> | Laboratoire de Recherche
    </div>

    <!-- STATISTIQUES RÉSUMÉ ÉQUIPEMENTS -->
    <h2>📊 Résumé du Parc d'Équipements</h2>
    <div class="stats-container">
        <div class="stat-box blue">
            <div class="stat-number"><?= $statsEquipements['total'] ?? 0 ?></div>
            <div class="stat-label">Total Équipements</div>
        </div>
        <div class="stat-box green">
            <div class="stat-number"><?= $statsEquipements['nb_libre'] ?? 0 ?></div>
            <div class="stat-label">Libres</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-number"><?= $statsEquipements['nb_reserve'] ?? 0 ?></div>
            <div class="stat-label">Réservés</div>
        </div>
        <div class="stat-box red">
            <div class="stat-number"><?= $statsEquipements['nb_maintenance'] ?? 0 ?></div>
            <div class="stat-label">En Maintenance</div>
        </div>
    </div>

    <!-- STATISTIQUES RÉSERVATIONS -->
    <h2>📅 Statistiques des Réservations</h2>
    <div class="stats-container">
        <div class="stat-box blue">
            <div class="stat-number"><?= $statsReservations['total'] ?? 0 ?></div>
            <div class="stat-label">Total Demandes</div>
        </div>
        <div class="stat-box green">
            <div class="stat-number"><?= $statsReservations['nb_confirme'] ?? 0 ?></div>
            <div class="stat-label">Confirmées</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-number"><?= $statsReservations['nb_attente'] ?? 0 ?></div>
            <div class="stat-label">En Attente</div>
        </div>
        <div class="stat-box gray">
            <div class="stat-number"><?= $statsReservations['nb_annule'] ?? 0 ?></div>
            <div class="stat-label">Annulées</div>
        </div>
        <div class="stat-box purple">
            <div class="stat-number"><?= number_format($statsReservations['heures_totales'] ?? 0) ?>h</div>
            <div class="stat-label">Heures Réservées</div>
        </div>
    </div>

    <!-- RÉPARTITION PAR CATÉGORIE -->
    <?php if (!empty($statsParCategorie)): ?>
        <div class="categories-section">
            <strong>📦 Répartition par Catégorie d'Équipement</strong><br><br>
            <?php foreach ($statsParCategorie as $cat): ?>
                <?php if ($cat['nb_reservations'] > 0): ?>
                    <span class="category-item">
                        <?= htmlspecialchars($cat['categorie']) ?>
                        (<?= $cat['nb_reservations'] ?> rés. / <?= $cat['heures_utilisees'] ?>h)
                    </span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- FILTRES APPLIQUÉS -->
    <div class="filters">
        <strong>Filtres appliqués :</strong>
        <span>Catégorie : <?= !empty($filters['categorie']) ? htmlspecialchars($filters['categorie']) : 'Toutes' ?></span>
        <span>Utilisateur : <?= !empty($utilisateurNom) ? htmlspecialchars($utilisateurNom) : 'Tous' ?></span>
    </div>

    <!-- TAUX D'OCCUPATION DES ÉQUIPEMENTS -->
    <h2>📈 Taux d'Occupation des Équipements</h2>
    <table>
        <thead>
            <tr>
                <th>Équipement</th>
                <th>Catégorie</th>
                <th>Emplacement</th>
                <th class="center">Réservations</th>
                <th class="center">Heures Utilisées</th>
                <th class="center">Taux d'Occupation</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tauxOccupation)): ?>
                <tr>
                    <td colspan="6" class="center">Aucune donnée disponible</td>
                </tr>
            <?php else: ?>
                <?php foreach ($tauxOccupation as $eq): ?>
                    <?php
                    $taux = $eq['taux_occupation'] ?? 0;
                    $progressClass = $taux >= 70 ? 'high' : ($taux >= 30 ? 'medium' : 'low');
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($eq['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($eq['categorie'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($eq['emplacement'] ?? 'Non spécifié') ?></td>
                        <td class="center"><?= $eq['nb_reservations'] ?? 0 ?></td>
                        <td class="center"><?= number_format($eq['heures_utilisees'] ?? 0) ?>h</td>
                        <td class="center">
                            <div class="progress-bar">
                                <div class="progress-fill <?= $progressClass ?>" style="width: <?= min($taux, 100) ?>%"></div>
                            </div>
                            <?= $taux ?>%
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- PAGE BREAK POUR LA SUITE -->
    <div class="page-break"></div>

    <!-- DEMANDES ET RÉSERVATIONS PAR UTILISATEUR -->
    <h2>👤 Demandes et Réservations par Utilisateur</h2>
    <table>
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Email</th>
                <th class="center">Nb Demandes</th>
                <th class="center">Confirmées</th>
                <th class="center">Annulées</th>
                <th class="center">Heures Utilisées</th>
                <th class="center">Taux Succès</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($statsParUtilisateur)): ?>
                <tr>
                    <td colspan="7" class="center">Aucune donnée disponible</td>
                </tr>
            <?php else: ?>
                <?php foreach ($statsParUtilisateur as $user): ?>
                    <?php
                    $tauxSucces = $user['nb_reservations'] > 0
                        ? round(($user['nb_confirme'] / $user['nb_reservations']) * 100, 1)
                        : 0;
                    $progressClass = $tauxSucces >= 70 ? 'low' : ($tauxSucces >= 40 ? 'medium' : 'high');
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?></strong></td>
                        <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
                        <td class="center"><?= $user['nb_reservations'] ?></td>
                        <td class="center" style="color: #38a169; font-weight: bold;"><?= $user['nb_confirme'] ?></td>
                        <td class="center" style="color: #e53e3e;"><?= $user['nb_annule'] ?></td>
                        <td class="center"><?= number_format($user['heures_utilisees'] ?? 0) ?>h</td>
                        <td class="center">
                            <div class="progress-bar">
                                <div class="progress-fill <?= $progressClass ?>" style="width: <?= $tauxSucces ?>%"></div>
                            </div>
                            <?= $tauxSucces ?>%
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- ÉQUIPEMENTS LES PLUS UTILISÉS -->
    <?php if (!empty($equipementsPlusUtilises)): ?>
        <h2>🏆 Top <?= count($equipementsPlusUtilises) ?> des Équipements les Plus Utilisés</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Équipement</th>
                    <th>Catégorie</th>
                    <th class="center">Nb Réservations</th>
                    <th class="center">Heures Totales</th>
                </tr>
            </thead>
            <tbody>
                <?php $rang = 1;
                foreach ($equipementsPlusUtilises as $eq): ?>
                    <tr>
                        <td class="center"><strong><?= $rang++ ?></strong></td>
                        <td><?= htmlspecialchars($eq['nom']) ?></td>
                        <td><?= htmlspecialchars($eq['categorie'] ?? '-') ?></td>
                        <td class="center"><?= $eq['nb_reservations'] ?></td>
                        <td class="center"><?= number_format($eq['heures_totales'] ?? 0) ?>h</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- FOOTER -->
    <div class="footer">
        Rapport d'utilisation des équipements – Système de gestion du laboratoire
    </div>

</body>

</html>