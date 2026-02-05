<?php

/**
 * AdminParametreController - Gestion des paramètres et sauvegardes (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/ActualiteModel.php';
require_once __DIR__ . '/../views/admin/parametres/VueGestionParametres.php';

class AdminParametreController extends AdminBaseController
{
    private $actuModel;

    // Configuration base de données (cohérent avec Tdw_Model)
    private const DB_HOST = '127.0.0.1';
    private const DB_NAME = 'TDW';
    private const DB_USER = 'root';
    private const DB_PASS = 'root';

    private const BACKUP_TABLES = [
        'utilisateurs',
        'equipes',
        'equipe_membres',
        'projets',
        'projet_membres',
        'publications',
        'equipements',
        'reservations',
        'evenements',
        'inscriptions_evenement',
        'actualites',
        'contact_messages',
        'parametres',
        'partenaires',
        'opportunites',
        'documents'
    ];

    public function __construct()
    {
        parent::__construct();
        $this->actuModel = new ActualiteModel();
    }

    public function parametres()
    {
        if ($this->isPost()) {
            $action = $this->post('action');
            if ($action === 'update_params') {
                $this->updateParametres();
            } elseif ($action === 'update_theme') {
                $this->updateTheme();
            }
        }

        // Récupérer tous les paramètres
        $allParams = $this->paramModel->getAll();
        $parametres = [];
        foreach ($allParams as $param) {
            $parametres[$param['cle_parametre']] = $param['valeur'];
        }

        $vue = new VueGestionParametres([
            'titre'      => 'Paramètres Généraux',
            'parametres' => $parametres,
            'backups'    => $this->getBackupFiles(),
            'actualites' => $this->actuModel->getAll(),
            'user'       => $this->getAdminData()
        ]);
        $vue->afficher();
    }

    private function updateParametres()
    {
        $uploadDir = __DIR__ . '/../../public/assets/imgs/';

        foreach ($_POST as $key => $value) {
            if ($key !== 'action' && strpos($key, 'file_') !== 0) {
                $this->paramModel->set($key, $value);
            }
        }

        // Gestion des fichiers uploadés
        foreach ($_FILES as $key => $file) {
            if (strpos($key, 'file_') === 0 && $file['error'] === UPLOAD_ERR_OK) {
                $paramKey = str_replace('file_', '', $key);
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newName = $paramKey . '_' . time() . '.' . $extension;
                $targetPath = $uploadDir . $newName;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $this->paramModel->set($paramKey, 'assets/imgs/' . $newName);
                }
            }
        }

        $this->successRedirect('/admin/parametres', 'Paramètres enregistrés avec succès !');
    }

    private function updateTheme()
    {
        $themePrimary = $this->post('theme_primary');
        $themeSecondary = $this->post('theme_secondary');
        $fontSans = $this->post('font_sans');
        $fontSerif = $this->post('font_serif');

        if ($themePrimary) $this->paramModel->set('theme_primary', $themePrimary);
        if ($themeSecondary) $this->paramModel->set('theme_secondary', $themeSecondary);
        if ($fontSans) $this->paramModel->set('font_sans', $fontSans);
        if ($fontSerif) $this->paramModel->set('font_serif', $fontSerif);

        $this->paramModel->set('dark_mode', $this->post('dark_mode') ? '1' : '0');

        $this->successRedirect('/admin/parametres', 'Thème mis à jour avec succès !');
    }

    public function backupDatabase()
    {
        $date = date('Y-m-d_H-i-s');
        $filename = "backup_labapp_{$date}.sql";

        try {
            $pdo = new PDO(
                "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=utf8mb4",
                self::DB_USER,
                self::DB_PASS
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = $this->generateBackupSql($pdo);

            // Sauvegarder localement
            $backupDir = __DIR__ . '/../../public/assets/backups/';
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            file_put_contents($backupDir . $filename, $sql);

            // Téléchargement
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . strlen($sql));
            echo $sql;
            exit;
        } catch (PDOException $e) {
            $this->errorRedirect('/admin/parametres', 'Erreur lors de la sauvegarde : ' . $e->getMessage());
        }
    }

    public function restoreDatabase()
    {
        if (!$this->isPost() || !isset($_FILES['backup_file'])) {
            $this->redirect('/admin/parametres');
        }

        $file = $_FILES['backup_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errorRedirect('/admin/parametres', 'Erreur lors du téléchargement du fichier.');
        }

        try {
            $pdo = new PDO(
                "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=utf8mb4",
                self::DB_USER,
                self::DB_PASS
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = file_get_contents($file['tmp_name']);
            $pdo->exec($sql);

            $this->successRedirect('/admin/parametres', 'Base de données restaurée avec succès !');
        } catch (PDOException $e) {
            $this->errorRedirect('/admin/parametres', 'Erreur lors de la restauration : ' . $e->getMessage());
        }
    }

    public function downloadBackup($filename)
    {
        $backupDir = __DIR__ . '/../../public/assets/backups/';
        $filepath = $backupDir . basename($filename);

        if (!file_exists($filepath)) {
            $this->errorRedirect('/admin/parametres', 'Fichier de sauvegarde introuvable.');
        }

        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Génère le SQL de sauvegarde
     */
    private function generateBackupSql(PDO $pdo): string
    {
        $sql = "-- Sauvegarde LabApp\n";
        $sql .= "-- Date: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Base de données: " . self::DB_NAME . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach (self::BACKUP_TABLES as $table) {
            $checkTable = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($checkTable->rowCount() === 0) continue;

            // Structure
            $createTable = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
            $sql .= "-- Structure de la table `$table`\n";
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $createTable['Create Table'] . ";\n\n";

            // Données
            $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
            if (count($rows) > 0) {
                $sql .= "INSERT INTO `$table` VALUES ";
                $values = [];
                foreach ($rows as $row) {
                    $rowValues = array_map(fn($val) => $val === null ? "NULL" : $pdo->quote($val), $row);
                    $values[] = "(" . implode(", ", $rowValues) . ")";
                }
                $sql .= implode(",\n", $values) . ";\n\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        return $sql;
    }

    /**
     * Récupère la liste des fichiers de backup
     */
    private function getBackupFiles(): array
    {
        $backupDir = __DIR__ . '/../../public/assets/backups/';
        $backups = [];

        if (is_dir($backupDir)) {
            $files = glob($backupDir . '*.sql');
            foreach ($files as $file) {
                $backups[] = [
                    'name' => basename($file),
                    'date' => date('Y-m-d H:i:s', filemtime($file)),
                    'size' => $this->formatFileSize(filesize($file))
                ];
            }
            usort($backups, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
        }

        return $backups;
    }

    /**
     * Formate une taille de fichier en unités lisibles
     */
    private function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
