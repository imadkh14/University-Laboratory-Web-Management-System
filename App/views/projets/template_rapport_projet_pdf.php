<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Rapport du Projet - <?= htmlspecialchars($projet['titre']) ?></title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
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

        h3 {
            font-size: 12px;
            color: #4a5568;
            margin: 15px 0 10px 0;
        }

        .meta {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-bottom: 20px;
        }

        .header-box {
            background: linear-gradient(135deg, #2c5282 0%, #1a365d 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }

        .header-box h1 {
            color: white;
            margin: 0 0 10px 0;
        }

        .header-box .subtitle {
            font-size: 11px;
            opacity: 0.9;
        }

        /* Info Box */
        .info-grid {
            display: table;
            width: 100%;
            margin: 20px 0;
        }

        .info-row {
            display: table-row;
        }

        .info-cell {
            display: table-cell;
            width: 50%;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            background-color: #f7fafc;
            vertical-align: top;
        }

        .info-cell:first-child {
            border-right: none;
        }

        .info-label {
            font-size: 10px;
            color: #718096;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 12px;
            font-weight: bold;
            color: #2d3748;
        }

        /* Statistiques */
        .stats-container {
            display: table;
            width: 100%;
            margin: 20px 0;
        }

        .stat-box {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 15px 10px;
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

        .stat-box.purple {
            border-top: 3px solid #805ad5;
        }

        .stat-number {
            font-size: 26px;
            font-weight: bold;
            color: #2d3748;
        }

        .stat-label {
            font-size: 10px;
            color: #718096;
            text-transform: uppercase;
        }

        /* Progress */
        .progress-section {
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }

        .progress-bar-large {
            width: 100%;
            height: 20px;
            background-color: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-fill-large {
            height: 100%;
            border-radius: 10px;
            background-color: #38a169;
        }

        .progress-text {
            font-size: 18px;
            font-weight: bold;
            color: #2d3748;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #2c5282;
            color: #fff;
            border: 1px solid #2c5282;
            padding: 10px;
            font-size: 11px;
            text-align: left;
        }

        td {
            border: 1px solid #e2e8f0;
            padding: 8px 10px;
            font-size: 11px;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f7fafc;
        }

        .center {
            text-align: center;
        }

        /* Badges */
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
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

        /* Description */
        .description-box {
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #2c5282;
            padding: 15px;
            margin: 15px 0;
            font-size: 11px;
            line-height: 1.6;
        }

        /* Section vide */
        .empty-section {
            text-align: center;
            padding: 20px;
            background-color: #f7fafc;
            border: 1px dashed #e2e8f0;
            border-radius: 5px;
            color: #718096;
            font-style: italic;
        }

        /* Partenaires */
        .partenaire-item {
            display: inline-block;
            background-color: #edf2f7;
            padding: 6px 12px;
            margin: 4px;
            border-radius: 15px;
            font-size: 11px;
        }

        .partenaire-type {
            font-size: 9px;
            color: #718096;
        }

        /* Footer */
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

    <!-- EN-TÊTE DU RAPPORT -->
    <div class="header-box">
        <h1><?= htmlspecialchars($projet['titre']) ?></h1>
        <div class="subtitle">
            Rapport de projet de recherche | Généré le <?= date('d/m/Y à H:i') ?>
        </div>
    </div>

    <!-- INFORMATIONS GÉNÉRALES -->
    <h2>Informations Générales</h2>

    <div class="info-grid">
        <div class="info-row">
            <div class="info-cell">
                <div class="info-label">Thématique</div>
                <div class="info-value"><?= htmlspecialchars($projet['theme'] ?? 'Non définie') ?></div>
            </div>
            <div class="info-cell">
                <div class="info-label">Statut</div>
                <div class="info-value">
                    <span class="badge <?= $projet['statut'] ?>">
                        <?= ucfirst(str_replace('_', ' ', $projet['statut'])) ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="info-row">
            <div class="info-cell">
                <div class="info-label">Responsable</div>
                <div class="info-value"><?= htmlspecialchars(($responsable['prenom'] ?? '') . ' ' . ($responsable['nom'] ?? 'Non défini')) ?></div>
            </div>
            <div class="info-cell">
                <div class="info-label">Type de financement</div>
                <div class="info-value"><?= htmlspecialchars($projet['type_financement'] ?? 'Non spécifié') ?></div>
            </div>
        </div>
        <div class="info-row">
            <div class="info-cell">
                <div class="info-label">Date de début</div>
                <div class="info-value"><?= $projet['date_debut'] ? date('d/m/Y', strtotime($projet['date_debut'])) : 'Non définie' ?></div>
            </div>
            <div class="info-cell">
                <div class="info-label">Date de fin prévue</div>
                <div class="info-value"><?= $projet['date_fin'] ? date('d/m/Y', strtotime($projet['date_fin'])) : 'En cours' ?></div>
            </div>
        </div>
    </div>

    <!-- AVANCEMENT -->
    <div class="progress-section">
        <h3 style="margin-top: 0;">Avancement du Projet</h3>
        <div class="progress-bar-large">
            <div class="progress-fill-large" style="width: <?= $projet['avancement'] ?? 0 ?>%;"></div>
        </div>
        <div class="progress-text"><?= $projet['avancement'] ?? 0 ?>%</div>
    </div>

    <!-- STATISTIQUES -->
    <h2>Statistiques du Projet</h2>
    <div class="stats-container">
        <div class="stat-box blue">
            <div class="stat-number"><?= count($membres) ?></div>
            <div class="stat-label">Membres</div>
        </div>
        <div class="stat-box green">
            <div class="stat-number"><?= count($publications) ?></div>
            <div class="stat-label">Publications</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-number"><?= count($partenaires) ?></div>
            <div class="stat-label">Partenaires</div>
        </div>
        <div class="stat-box purple">
            <div class="stat-number"><?= $projet['avancement'] ?? 0 ?>%</div>
            <div class="stat-label">Avancement</div>
        </div>
    </div>

    <!-- DESCRIPTION -->
    <?php if (!empty($projet['description'])): ?>
        <h2>Description du Projet</h2>
        <div class="description-box">
            <?= nl2br(htmlspecialchars($projet['description'])) ?>
        </div>
    <?php endif; ?>

    <!-- ÉQUIPE DU PROJET -->
    <h2>Équipe du Projet (<?= count($membres) ?> membres)</h2>

    <?php if (empty($membres)): ?>
        <div class="empty-section">Aucun membre associé à ce projet</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Grade</th>
                    <th>Email</th>
                    <th class="center">Rôle</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($membres as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['nom'] ?? '') ?></td>
                        <td><?= htmlspecialchars($m['prenom'] ?? '') ?></td>
                        <td><?= htmlspecialchars($m['grade'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($m['email'] ?? '-') ?></td>
                        <td class="center">
                            <?php if (($m['id'] ?? 0) == $projet['responsable_id']): ?>
                                <span class="badge en_cours">Responsable</span>
                            <?php else: ?>
                                <span class="badge" style="background-color: #718096;">Membre</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- PUBLICATIONS -->
    <h2>Publications associées (<?= count($publications) ?>)</h2>

    <?php if (empty($publications)): ?>
        <div class="empty-section">Aucune publication associée à ce projet</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 45%;">Titre</th>
                    <th>Type</th>
                    <th>Année</th>
                    <th>Auteurs</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($publications as $pub): ?>
                    <tr>
                        <td><?= htmlspecialchars($pub['titre'] ?? '') ?></td>
                        <td><?= htmlspecialchars(ucfirst($pub['type'] ?? '-')) ?></td>
                        <td class="center"><?= $pub['annee'] ?? '-' ?></td>
                        <td>
                            <?php
                            if (!empty($pub['auteurs'])) {
                                $auteurNoms = array_map(fn($a) => ($a['prenom'] ?? '') . ' ' . ($a['nom'] ?? ''), $pub['auteurs']);
                                echo htmlspecialchars(implode(', ', array_slice($auteurNoms, 0, 3)));
                                if (count($auteurNoms) > 3) echo ' et al.';
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- PARTENAIRES -->
    <h2>Partenaires (<?= count($partenaires) ?>)</h2>

    <?php if (empty($partenaires)): ?>
        <div class="empty-section">Aucun partenaire associé à ce projet</div>
    <?php else: ?>
        <div style="margin-top: 15px;">
            <?php foreach ($partenaires as $p): ?>
                <span class="partenaire-item">
                    <?= htmlspecialchars($p['nom'] ?? '') ?>
                    <?php if (!empty($p['type'])): ?>
                        <span class="partenaire-type">(<?= htmlspecialchars($p['type']) ?>)</span>
                    <?php endif; ?>
                </span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- FOOTER -->
    <div class="footer">
        Rapport généré automatiquement – Projet : <?= htmlspecialchars($projet['titre']) ?> | <?= date('d/m/Y') ?>
    </div>

</body>

</html>