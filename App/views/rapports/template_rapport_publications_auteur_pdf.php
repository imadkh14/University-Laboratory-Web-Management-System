<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Rapport Bibliographique - <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?></title>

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
            color: #059669;
        }

        h2 {
            font-size: 14px;
            margin-top: 25px;
            border-bottom: 2px solid #059669;
            padding-bottom: 5px;
            color: #059669;
        }

        .meta {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-bottom: 20px;
        }

        .author-profile {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }

        .author-name {
            font-size: 16px;
            font-weight: bold;
            color: #065f46;
        }

        .author-details {
            font-size: 10px;
            color: #047857;
            margin-top: 5px;
        }

        .author-total {
            float: right;
            text-align: center;
        }

        .author-total .number {
            font-size: 28px;
            font-weight: bold;
            color: #059669;
        }

        .author-total .label {
            font-size: 10px;
            color: #6b7280;
        }

        .activity-period {
            background-color: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 5px;
            padding: 10px 15px;
            margin: 15px 0;
            text-align: center;
        }

        .activity-period .label {
            font-size: 10px;
            color: #92400e;
        }

        .activity-period .dates {
            font-weight: bold;
            color: #78350f;
            font-size: 12px;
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

        .stat-box.green {
            border-top: 3px solid #059669;
        }

        .stat-box.blue {
            border-top: 3px solid #3b82f6;
        }

        .stat-box.purple {
            border-top: 3px solid #8b5cf6;
        }

        .stat-box.orange {
            border-top: 3px solid #f59e0b;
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
            background-color: #059669;
            color: #fff;
            border: 1px solid #059669;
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

        .year-section {
            margin: 20px 0;
            padding: 15px;
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 5px;
        }

        .year-header {
            font-size: 13px;
            font-weight: bold;
            color: #059669;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #bbf7d0;
        }

        .type-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
            margin-right: 5px;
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
            border-left: 3px solid #059669;
        }

        .pub-titre {
            font-weight: bold;
            color: #065f46;
            margin-bottom: 5px;
        }

        .pub-co-auteurs {
            font-size: 10px;
            color: #4a5568;
            margin-bottom: 3px;
            font-style: italic;
        }

        .pub-meta {
            font-size: 9px;
            color: #718096;
        }

        .co-authors-section {
            margin: 20px 0;
            padding: 15px;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 5px;
        }

        .co-author-item {
            display: inline-block;
            background-color: #dbeafe;
            padding: 4px 10px;
            margin: 3px;
            border-radius: 12px;
            font-size: 10px;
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
    <h1>Rapport Bibliographique</h1>
    <div class="meta">
        Genere le <?= date('d/m/Y a H:i') ?> | <?= htmlspecialchars($parametres['nom_laboratoire'] ?? 'Laboratoire de Recherche') ?>
    </div>

    <!-- PROFIL AUTEUR -->
    <div class="author-profile">
        <div class="author-total">
            <div class="number"><?= $stats['total'] ?? 0 ?></div>
            <div class="label">Publications</div>
        </div>
        <div class="author-name"><?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?></div>
        <div class="author-details">
            <?php if (!empty($auteur['grade'])): ?>
                Grade: <?= htmlspecialchars($auteur['grade']) ?> |
            <?php endif; ?>
            <?php if (!empty($auteur['email'])): ?>
                Email: <?= htmlspecialchars($auteur['email']) ?>
            <?php endif; ?>
            <?php if (!empty($auteur['domaine_recherche'])): ?>
                | Domaine: <?= htmlspecialchars($auteur['domaine_recherche']) ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- PERIODE D'ACTIVITE -->
    <?php if (!empty($stats['premiere_pub']) && !empty($stats['derniere_pub'])): ?>
        <div class="activity-period">
            <span class="label">Periode d'activite scientifique</span><br>
            <span class="dates">
                <?= date('d/m/Y', strtotime($stats['premiere_pub'])) ?>
                -
                <?= date('d/m/Y', strtotime($stats['derniere_pub'])) ?>
            </span>
        </div>
    <?php endif; ?>

    <!-- STATISTIQUES -->
    <h2>Statistiques de Production</h2>
    <div class="stats-container">
        <div class="stat-box green">
            <div class="stat-number"><?= $stats['total'] ?? 0 ?></div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-box blue">
            <div class="stat-number"><?= count($stats['par_type'] ?? []) ?></div>
            <div class="stat-label">Types</div>
        </div>
        <div class="stat-box purple">
            <div class="stat-number"><?= count($stats['par_annee'] ?? []) ?></div>
            <div class="stat-label">Annees Actives</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-number"><?= count($stats['co_auteurs'] ?? []) ?></div>
            <div class="stat-label">Co-auteurs</div>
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

    <!-- REPARTITION PAR ANNEE -->
    <?php if (!empty($stats['par_annee'])): ?>
        <h2>Evolution par Annee</h2>
        <table>
            <thead>
                <tr>
                    <th>Annee</th>
                    <th class="center">Publications</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['par_annee'] as $annee): ?>
                    <tr>
                        <td><?= $annee['annee'] ?></td>
                        <td class="center"><?= $annee['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- CO-AUTEURS -->
    <?php if (!empty($stats['co_auteurs'])): ?>
        <div class="co-authors-section">
            <strong>Collaborateurs frequents</strong><br><br>
            <?php foreach ($stats['co_auteurs'] as $coAuteur): ?>
                <span class="co-author-item">
                    <?= htmlspecialchars($coAuteur['prenom'] . ' ' . $coAuteur['nom']) ?>
                    (<?= $coAuteur['nb_collaborations'] ?> collab.)
                </span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- PAGE BREAK -->
    <div class="page-break"></div>

    <!-- LISTE DES PUBLICATIONS PAR ANNEE -->
    <h2>Liste des Publications</h2>

    <?php if (empty($publicationsParAnnee)): ?>
        <p style="text-align: center; color: #6b7280; padding: 20px;">
            Aucune publication validee pour cet auteur.
        </p>
    <?php else: ?>
        <?php foreach ($publicationsParAnnee as $year => $pubs): ?>
            <div class="year-section">
                <div class="year-header">
                    Annee <?= $year ?> - <?= count($pubs) ?> publication<?= count($pubs) > 1 ? 's' : '' ?>
                </div>

                <?php foreach ($pubs as $pub): ?>
                    <div class="pub-item">
                        <div class="pub-titre">
                            <span class="type-badge <?= $pub['type'] ?>">
                                <?= $typesLabels[$pub['type']] ?? ucfirst($pub['type']) ?>
                            </span>
                            <?= htmlspecialchars($pub['titre']) ?>
                        </div>
                        <?php if (!empty($pub['co_auteurs'])): ?>
                            <div class="pub-co-auteurs">
                                Co-auteurs: <?= htmlspecialchars($pub['co_auteurs']) ?>
                            </div>
                        <?php endif; ?>
                        <div class="pub-meta">
                            <?= date('d/m/Y', strtotime($pub['date_publication'])) ?>
                            <?php if (!empty($pub['domaine'])): ?>
                                | Domaine: <?= htmlspecialchars($pub['domaine']) ?>
                            <?php endif; ?>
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
        Rapport bibliographique: <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?> - <?= htmlspecialchars($parametres['nom_laboratoire'] ?? 'Laboratoire de Recherche') ?>
    </div>

</body>

</html>