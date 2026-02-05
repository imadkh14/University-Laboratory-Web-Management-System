<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Rapport Bibliographique <?= htmlspecialchars($annee) ?></title>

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
            color: #1e40af;
        }

        h2 {
            font-size: 14px;
            margin-top: 25px;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 5px;
            color: #1e40af;
        }

        .meta {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-bottom: 20px;
        }

        .stats-container {
            display: table;
            width: 100%;
            margin: 20px 0;
        }

        .stat-box {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 12px 8px;
            border: 1px solid #e2e8f0;
            background-color: #f7fafc;
        }

        .stat-box.blue {
            border-top: 3px solid #1e40af;
        }

        .stat-box.green {
            border-top: 3px solid #38a169;
        }

        .stat-box.purple {
            border-top: 3px solid #805ad5;
        }

        .stat-box.orange {
            border-top: 3px solid #dd6b20;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #1e40af;
            color: #fff;
            border: 1px solid #1e40af;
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

        .type-section {
            margin: 20px 0;
            padding: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }

        .type-header {
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .type-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            color: #fff;
        }

        .type-badge.article {
            background-color: #3b82f6;
        }

        .type-badge.these {
            background-color: #8b5cf6;
        }

        .type-badge.rapport {
            background-color: #10b981;
        }

        .type-badge.communication {
            background-color: #f59e0b;
        }

        .type-badge.poster {
            background-color: #ef4444;
        }

        .type-badge.autre {
            background-color: #6b7280;
        }

        .pub-item {
            padding: 10px;
            margin: 8px 0;
            background-color: #fff;
            border-left: 3px solid #1e40af;
        }

        .pub-titre {
            font-weight: bold;
            color: #1e3a5f;
            margin-bottom: 5px;
        }

        .pub-auteurs {
            font-size: 10px;
            color: #4a5568;
            margin-bottom: 3px;
        }

        .pub-meta {
            font-size: 9px;
            color: #718096;
        }

        .pub-revue {
            font-style: italic;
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
    <h1>Rapport Bibliographique <?= htmlspecialchars($annee) ?></h1>
    <div class="meta">
        Genere le <?= date('d/m/Y a H:i') ?> | <?= htmlspecialchars($parametres['nom_laboratoire'] ?? 'Laboratoire de Recherche') ?>
    </div>

    <!-- STATISTIQUES RESUME -->
    <h2>Resume Statistique</h2>
    <div class="stats-container">
        <div class="stat-box blue">
            <div class="stat-number"><?= $stats['total'] ?? 0 ?></div>
            <div class="stat-label">Publications</div>
        </div>
        <div class="stat-box green">
            <div class="stat-number"><?= count($stats['par_type'] ?? []) ?></div>
            <div class="stat-label">Types</div>
        </div>
        <div class="stat-box purple">
            <div class="stat-number"><?= count($stats['top_auteurs'] ?? []) ?></div>
            <div class="stat-label">Auteurs Actifs</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-number"><?= $annee ?></div>
            <div class="stat-label">Annee</div>
        </div>
    </div>

    <!-- REPARTITION PAR TYPE -->
    <?php if (!empty($stats['par_type'])): ?>
        <h2>Repartition par Type</h2>
        <table>
            <thead>
                <tr>
                    <th>Type de Publication</th>
                    <th class="center">Nombre</th>
                    <th class="center">Pourcentage</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = $stats['total'] ?? 1;
                foreach ($stats['par_type'] as $type):
                    $pct = $total > 0 ? round(($type['total'] / $total) * 100, 1) : 0;
                ?>
                    <tr>
                        <td>
                            <span class="type-badge <?= $type['type'] ?>"><?= $typesLabels[$type['type']] ?? ucfirst($type['type']) ?></span>
                        </td>
                        <td class="center"><?= $type['total'] ?></td>
                        <td class="center"><?= $pct ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- TOP AUTEURS -->
    <?php if (!empty($stats['top_auteurs'])): ?>
        <h2>Top Auteurs de l'Annee</h2>
        <table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Auteur</th>
                    <th class="center">Publications</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['top_auteurs'] as $idx => $auteur): ?>
                    <tr>
                        <td class="center"><?= $idx + 1 ?></td>
                        <td><?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?></td>
                        <td class="center"><?= $auteur['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- PAGE BREAK -->
    <div class="page-break"></div>

    <!-- LISTE DES PUBLICATIONS PAR TYPE -->
    <h2>Liste des Publications</h2>

    <?php if (empty($publicationsParType)): ?>
        <p style="text-align: center; color: #6b7280; padding: 20px;">
            Aucune publication validee pour l'annee <?= $annee ?>.
        </p>
    <?php else: ?>
        <?php foreach ($publicationsParType as $type => $pubs): ?>
            <div class="type-section">
                <div class="type-header">
                    <span class="type-badge <?= $type ?>">
                        <?= $typesLabels[$type] ?? ucfirst($type) ?>
                    </span>
                    - <?= count($pubs) ?> publication<?= count($pubs) > 1 ? 's' : '' ?>
                </div>

                <?php foreach ($pubs as $pub): ?>
                    <div class="pub-item">
                        <div class="pub-titre"><?= htmlspecialchars($pub['titre']) ?></div>
                        <div class="pub-auteurs">
                            <?= htmlspecialchars($pub['auteurs_noms'] ?? 'Auteurs non specifies') ?>
                        </div>
                        <div class="pub-meta">
                            <?php if (!empty($pub['domaine'])): ?>
                                Domaine: <?= htmlspecialchars($pub['domaine']) ?> |
                            <?php endif; ?>
                            <?= date('d/m/Y', strtotime($pub['date_publication'])) ?>
                            <?php if (!empty($pub['doi'])): ?>
                                | DOI: <?= htmlspecialchars($pub['doi']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- FOOTER -->
    <div class="footer">
        Rapport bibliographique <?= $annee ?> - <?= htmlspecialchars($parametres['nom_laboratoire'] ?? 'Laboratoire de Recherche') ?>
    </div>

</body>

</html>