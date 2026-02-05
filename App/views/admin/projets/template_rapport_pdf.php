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
            width: 20%;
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

        /* Thèmes */
        .themes-section {
            margin: 20px 0;
            padding: 10px;
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }

        .themes-section h3 {
            font-size: 12px;
            margin: 0 0 10px 0;
            color: #4a5568;
        }

        .theme-item {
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

        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            color: #fff;
            display: inline-block;
        }

        .en_cours {
            background-color: #38a169;
        }

        .termine {
            background-color: #718096;
        }

        .en_attente {
            background-color: #dd6b20;
        }

        .soumis {
            background-color: #d69e2e;
        }

        .progress-bar {
            width: 60px;
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 4px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 5px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 4px;
            background-color: #38a169;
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

    <!-- STATISTIQUES RÉSUMÉ -->
    <h2>Résumé Statistique</h2>
    <div class="stats-container">
        <div class="stat-box blue">
            <div class="stat-number"><?= $stats['total'] ?? 0 ?></div>
            <div class="stat-label">Total Projets</div>
        </div>
        <div class="stat-box green">
            <div class="stat-number"><?= $stats['en_cours'] ?? 0 ?></div>
            <div class="stat-label">En Cours</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-number"><?= $stats['en_attente'] ?? 0 ?></div>
            <div class="stat-label">En Attente</div>
        </div>
        <div class="stat-box gray">
            <div class="stat-number"><?= $stats['termine'] ?? 0 ?></div>
            <div class="stat-label">Terminés</div>
        </div>
        <div class="stat-box purple">
            <div class="stat-number"><?= $stats['avancement_moyen'] ?? 0 ?>%</div>
            <div class="stat-label">Avancement Moyen</div>
        </div>
    </div>

    <!-- RÉPARTITION PAR THÈME -->
    <?php if (!empty($themesStats)): ?>
        <div class="themes-section">
            <h3><strong>Répartition par Thématique</strong></h3>
            <?php foreach ($themesStats as $theme => $count): ?>
                <span class="theme-item"><?= htmlspecialchars($theme) ?> (<?= $count ?>)</span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- FILTRES APPLIQUÉS -->
    <div class="filters">
        <strong>Filtres appliqués :</strong>
        <span>Année : <?= $filters['annee'] ?? 'Toutes' ?></span>
        <span>Thématique : <?= !empty($filters['theme']) ? htmlspecialchars($filters['theme']) : 'Toutes' ?></span>
        <span>Responsable : <?= isset($responsableNom) && $responsableNom ? htmlspecialchars(trim($responsableNom)) : 'Tous' ?></span>
        <span>Statut : <?= !empty($filters['statut']) ? ucfirst(str_replace('_', ' ', $filters['statut'])) : 'Tous' ?></span>
    </div>

    <!-- TABLEAU -->
    <h2>Liste des projets (<?= count($projets) ?>)</h2>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Thématique</th>
                <th>Responsable</th>
                <th>Dates</th>
                <th>Financement</th>
                <th class="center">Avancement</th>
                <th class="center">Statut</th>
            </tr>
        </thead>
        <tbody>

            <?php if (empty($projets)): ?>
                <tr>
                    <td colspan="7" class="center">Aucun projet trouvé</td>
                </tr>
            <?php else: ?>
                <?php foreach ($projets as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['titre']) ?></td>
                        <td><?= htmlspecialchars($p['theme'] ?? '-') ?></td>
                        <td><?= htmlspecialchars(($p['responsable_prenom'] ?? '') . ' ' . ($p['responsable_nom'] ?? '')) ?></td>
                        <td>
                            <?= $p['date_debut'] ? date('d/m/Y', strtotime($p['date_debut'])) : '?' ?>
                            →
                            <?= $p['date_fin'] ? date('d/m/Y', strtotime($p['date_fin'])) : '...' ?>
                        </td>
                        <td><?= htmlspecialchars($p['type_financement'] ?? '-') ?></td>
                        <td class="center">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= $p['avancement'] ?? 0 ?>%"></div>
                            </div>
                            <?= $p['avancement'] ?? 0 ?>%
                        </td>
                        <td class="center">
                            <span class="badge <?= $p['statut'] ?>">
                                <?= ucfirst(str_replace('_', ' ', $p['statut'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        Rapport généré automatiquement – Système de gestion des projets de recherche | Page 1
    </div>

</body>

</html>