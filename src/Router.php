<?php

class Router
{
    private $routes = [];
    private $basePath = '/LabApp';

    public function __construct()
    {
        $this->initRoutes();
    }

    private function add($method, $path, $controller, $action)
    {
        $this->routes[] = compact('method', 'path', 'controller', 'action');
    }

    private function initRoutes()
    {
        // =========================================================================
        // 1. PAGES GÉNÉRALES & PUBLIQUES
        // =========================================================================
        $this->add('GET',  '/',             'AccueilController',      'index');
        $this->add('GET',  '/presentation', 'PresentationController', 'index');

        // Contact
        $this->add('GET',  '/contact',      'ContactController',      'formulaire');
        $this->add('POST', '/contact',      'ContactController',      'envoyer');

        // =========================================================================
        // 2. AUTHENTIFICATION & ESPACE MEMBRE
        // =========================================================================
        $this->add('GET',  '/login',        'AuthController',         'login');
        $this->add('POST', '/login',        'AuthController',         'authenticate');
        $this->add('GET',  '/logout',       'AuthController',         'logout');

        // Tableau de bord
        $this->add('GET',  '/dashboard',    'AuthController',         'dashboard');

        // Profil
        $this->add('GET',  '/profil/edit',  'AuthController',         'editProfil');
        $this->add('POST', '/profil/edit',  'AuthController',         'editProfil');

        // Gestion générique documents (suppression via AJAX ou form)
        $this->add('POST', '/documents/delete', 'AuthController',     'deleteDocument');

        // =========================================================================
        // 3. GESTION DES PUBLICATIONS (Compatible MVC Refactorisé)
        // =========================================================================

        // Rapport bibliographique personnel (PDF)
        $this->add('GET',  '/publications/mon-rapport', 'PublicationController', 'monRapport');

        // Liste publique
        $this->add('GET',  '/publications',           'PublicationController', 'liste');

        // Création (Le même Controller gère l'affichage GET et le traitement POST)
        $this->add('GET',  '/publications/create',    'PublicationController', 'create');
        $this->add('POST', '/publications/create',    'PublicationController', 'create');

        // Édition (Le même Controller gère l'affichage GET et le traitement POST)
        $this->add('GET',  '/publications/{id}/edit', 'PublicationController', 'edit');
        $this->add('POST', '/publications/{id}/edit', 'PublicationController', 'edit');

        // Suppression
        $this->add('GET',  '/publications/{id}/delete', 'PublicationController', 'delete'); // Si lien simple
        $this->add('POST', '/publications/{id}/delete', 'PublicationController', 'delete'); // Si formulaire (plus sécurisé)

        // Détail
        $this->add('GET',  '/publications/{id}',      'PublicationController', 'detail');



        // Routes Admin (Si vous avez des liens /admin/..., on les redirige vers les mêmes actions)
        // Note: L'authentification est gérée DANS le contrôleur, pas ici.
        $this->add('GET',  '/admin/publications/create', 'PublicationController', 'create');
        $this->add('POST', '/admin/publications/create', 'PublicationController', 'create');


        // =========================================================================
        // 4. GESTION DES PROJETS
        // =========================================================================
        $this->add('GET',  '/projets',                   'ProjetController', 'liste');
        // Création
        $this->add('GET',  '/projets/create',            'ProjetController', 'create');
        $this->add('POST', '/projets/create',            'ProjetController', 'create');

        // Édition
        $this->add('GET',  '/projets/{id}/edit',         'ProjetController', 'edit');
        $this->add('POST', '/projets/{id}/edit',         'ProjetController', 'edit');

        // Rapport PDF d'un projet (pour le responsable)
        $this->add('GET',  '/projets/{id}/rapport',      'ProjetController', 'rapportProjet');

        // Filtrage
        $this->add('GET',  '/projets/categorie/{categorie}', 'ProjetController', 'parCategorie');
        $this->add('GET',  '/projets/{id}',              'ProjetController', 'detail');

        // Admin Projets (Gestion complète)
        $this->add('GET',  '/admin/projets',             'AdminProjetController', 'projets');
        $this->add('POST', '/admin/projets',             'AdminProjetController', 'projets');
        $this->add('GET', '/admin/projets/rapport', 'AdminProjetController', 'rapport');
        $this->add('GET',  '/admin/projets/create',      'ProjetController', 'create');
        $this->add('POST', '/admin/projets/create',      'ProjetController', 'create');
        $this->add('GET',  '/admin/projets/{id}/edit',   'ProjetController', 'edit');
        $this->add('POST', '/admin/projets/{id}/edit',   'ProjetController', 'edit');


        // =========================================================================
        // 5. GESTION DES ACTUALITÉS
        // =========================================================================
        $this->add('GET',  '/actualites',                'ActualiteController', 'liste');
        $this->add('GET',  '/actualites/{id}',           'ActualiteController', 'detail');
        $this->add('GET',  '/actualites/type/{type}',    'ActualiteController', 'parType');

        // Admin Actualités (CRUD)
        $this->add('GET',  '/admin/actualites/create',   'AdminActualiteController', 'actualiteCreate');
        $this->add('POST', '/admin/actualites/store',    'AdminActualiteController', 'actualiteStore');
        $this->add('GET',  '/admin/actualites/{id}/edit', 'AdminActualiteController', 'actualiteEdit');
        $this->add('POST', '/admin/actualites/{id}/update', 'AdminActualiteController', 'actualiteUpdate');
        $this->add('POST', '/admin/actualites/{id}/delete', 'AdminActualiteController', 'actualiteDelete');
        $this->add('POST', '/admin/actualites/{id}/toggle-diaporama', 'AdminActualiteController', 'actualiteToggleDiaporama');


        // =========================================================================
        // 6. GESTION DES ÉVÉNEMENTS (Visiteurs)
        // =========================================================================
        $this->add('GET',  '/evenements',                     'EvenementController', 'index');
        $this->add('GET',  '/evenements/{id}',                'EvenementController', 'show');
        $this->add('POST', '/evenements/{id}/inscrire',       'EvenementController', 'inscrire');
        $this->add('POST', '/evenements/{id}/desinscrire',    'EvenementController', 'desinscrire');

        // =========================================================================
        // 6.1 GESTION DES OPPORTUNITÉS (Visiteurs)
        // =========================================================================
        $this->add('GET',  '/opportunites',                   'OpportuniteController', 'index');

        // =========================================================================
        // 7. GESTION DES ÉQUIPEMENTS
        // =========================================================================
        $this->add('GET',  '/equipements',      'EquipementController', 'liste');
        $this->add('GET',  '/equipements/{id}', 'EquipementController', 'detail');
        $this->add('POST', '/equipements/{id}', 'EquipementController', 'detail'); // Pour réservation

        // Admin Équipements
        $this->add('GET',  '/admin/equipements',             'AdminEquipementController', 'equipements');
        $this->add('GET',  '/admin/equipements/rapport',     'AdminEquipementController', 'rapportUtilisation');
        $this->add('GET',  '/admin/equipements/create',      'AdminEquipementController', 'equipementCreate');
        $this->add('POST', '/admin/equipements/store',       'AdminEquipementController', 'equipementStore');
        $this->add('GET',  '/admin/equipements/{id}/edit',   'AdminEquipementController', 'equipementEdit');
        $this->add('POST', '/admin/equipements/{id}/update', 'AdminEquipementController', 'equipementUpdate');
        $this->add('POST', '/admin/equipements/{id}/delete', 'AdminEquipementController', 'equipementDelete');
        $this->add('POST', '/admin/equipements/{id}/maintenance', 'AdminEquipementController', 'equipementMaintenance');
        $this->add('GET',  '/admin/equipements/{id}/maintenance/create', 'AdminEquipementController', 'maintenanceCreate');
        $this->add('POST', '/admin/equipements/{id}/maintenance/store',  'AdminEquipementController', 'maintenanceStore');

        // Admin Réservations
        $this->add('GET',  '/admin/reservations',                'AdminReservationController', 'reservations');
        $this->add('POST', '/admin/reservations/{id}/confirmer', 'AdminReservationController', 'reservationConfirmer');
        $this->add('POST', '/admin/reservations/{id}/annuler',   'AdminReservationController', 'reservationAnnuler');


        // =========================================================================
        // 8. GESTION DES MEMBRES & UTILISATEURS (ADMIN)
        // =========================================================================

        // Liste publique des membres
        $this->add('GET',  '/membres',      'MembreController', 'liste');
        $this->add('GET',  '/membres/{id}', 'MembreController', 'profil');

        // Gestion Admin des utilisateurs
        $this->add('GET',  '/admin',                       'AdminController', 'index');
        $this->add('GET',  '/admin/utilisateurs',          'AdminUtilisateurController', 'utilisateurs');
        $this->add('GET',  '/admin/utilisateurs/create',   'AdminUtilisateurController', 'utilisateurCreate');
        $this->add('POST', '/admin/utilisateurs/store',    'AdminUtilisateurController', 'utilisateurStore');
        $this->add('GET',  '/admin/utilisateurs/{id}/edit',      'AdminUtilisateurController', 'utilisateurEdit');
        $this->add('POST', '/admin/utilisateurs/{id}/update',    'AdminUtilisateurController', 'utilisateurUpdate');
        $this->add('POST', '/admin/utilisateurs/{id}/delete',    'AdminUtilisateurController', 'utilisateurDelete');
        $this->add('POST', '/admin/utilisateurs/{id}/toggle-status', 'AdminUtilisateurController', 'utilisateurToggleStatus');


        // =========================================================================
        // 9. GESTION ADMIN DES PUBLICATIONS
        // =========================================================================
        $this->add('GET',  '/admin/publications',                   'AdminPublicationController', 'publications');
        $this->add('POST', '/admin/publications/{id}/valider',      'AdminPublicationController', 'publicationValider');
        $this->add('POST', '/admin/publications/{id}/rejeter',      'AdminPublicationController', 'publicationRejeter');

        // Rapports bibliographiques PDF
        $this->add('GET',  '/admin/publications/rapport/annee/{annee}', 'AdminPublicationController', 'rapportAnnee');
        $this->add('GET',  '/admin/publications/rapport/auteur/{id}',   'AdminPublicationController', 'rapportAuteur');

        // =========================================================================
        // 10. GESTION DES PARAMÈTRES GÉNÉRAUX
        // =========================================================================
        $this->add('GET',  '/admin/parametres',                     'AdminParametreController', 'parametres');
        $this->add('POST', '/admin/parametres',                     'AdminParametreController', 'parametres');
        $this->add('POST', '/admin/parametres/backup',              'AdminParametreController', 'backupDatabase');
        $this->add('POST', '/admin/parametres/restore',             'AdminParametreController', 'restoreDatabase');
        $this->add('GET',  '/admin/parametres/download/{filename}', 'AdminParametreController', 'downloadBackup');

        // =========================================================================
        // 11. GESTION DES ÉQUIPES (ADMIN)
        // =========================================================================

        // Liste des équipes
        $this->add('GET',  '/admin/equipes',             'AdminEquipeController', 'equipes');

        // Création (Formulaire + Traitement)
        $this->add('GET',  '/admin/equipes/create',      'AdminEquipeController', 'equipeCreate');
        $this->add('POST', '/admin/equipes/store',       'AdminEquipeController', 'equipeStore');

        // Modification (Formulaire + Traitement)
        $this->add('GET',  '/admin/equipes/{id}/edit',   'AdminEquipeController', 'equipeEdit');
        $this->add('POST', '/admin/equipes/{id}/edit',   'AdminEquipeController', 'equipeEdit');

        // Suppression
        $this->add('POST', '/admin/equipes/{id}/delete', 'AdminEquipeController', 'equipeDelete');

        // =========================================================================
        // 12. GESTION DES ÉVÉNEMENTS (ADMIN)
        // =========================================================================
        $this->add('GET',  '/admin/evenements',             'AdminEvenementController', 'evenements');
        $this->add('GET',  '/admin/evenements/create',      'AdminEvenementController', 'evenementCreate');
        $this->add('POST', '/admin/evenements/store',       'AdminEvenementController', 'evenementStore');
        $this->add('GET',  '/admin/evenements/{id}/edit',   'AdminEvenementController', 'evenementEdit');
        $this->add('POST', '/admin/evenements/{id}/edit',   'AdminEvenementController', 'evenementEdit');
        $this->add('GET',  '/admin/evenements/{id}/inscriptions', 'AdminEvenementController', 'evenementInscriptions');
        $this->add('POST', '/admin/evenements/{id}/inscriptions/{user_id}/annuler', 'AdminEvenementController', 'evenementInscriptionAnnuler');
        $this->add('POST', '/admin/evenements/{id}/inscriptions/{user_id}/accepter', 'AdminEvenementController', 'evenementInscriptionAccepter');
        $this->add('POST', '/admin/evenements/{id}/delete', 'AdminEvenementController', 'evenementDelete');
        $this->add('POST', '/admin/evenements/{id}/toggle-ouverture', 'AdminEvenementController', 'evenementToggleOuverture');

        // =========================================================================
        // 13. GESTION DES NOTIFICATIONS (Utilisateurs authentifiés)
        // =========================================================================
        $this->add('GET',  '/notifications',                   'NotificationController', 'index');
        $this->add('GET',  '/notifications/count',             'NotificationController', 'count');
        $this->add('GET',  '/notifications/lire/{id}',         'NotificationController', 'marquerLue');
        $this->add('POST', '/notifications/lire/{id}',         'NotificationController', 'marquerLue');
        $this->add('POST', '/notifications/lire-tout',         'NotificationController', 'marquerToutesLues');
        $this->add('POST', '/notifications/{id}/supprimer',    'NotificationController', 'supprimer');
    }

    // =========================================================================
    // LOGIQUE DU ROUTEUR (INCHANGÉE & FONCTIONNELLE)
    // =========================================================================

    public function route()
    {
        $url = $this->cleanUrl($_SERVER['REQUEST_URI']);
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            $params = $this->match($route['path'], $url);

            if ($params !== false && $method === $route['method']) {
                return $this->dispatch($route['controller'], $route['action'], $params);
            }
        }

        // Gestion 404
        http_response_code(404);
        if (file_exists("../App/views/errors/404.php")) {
            require "../App/views/errors/404.php";
        } else {
            echo "<h1>404 - Page Introuvable</h1>";
        }
        exit;
    }

    private function match($routePath, $url)
    {
        $regex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $routePath);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $url, $matches)) {
            array_shift($matches);
            preg_match_all('/\{([a-zA-Z0-9_]+)\}/', $routePath, $names);
            return array_combine($names[1], $matches);
        }
        return false;
    }

    private function dispatch($controller, $action, $params)
    {
        $file = "../App/controllers/$controller.php";

        if (!file_exists($file)) {
            die("Erreur Router : Le fichier Controller '$controller' est introuvable.");
        }

        require_once $file;
        $obj = new $controller();

        if (!method_exists($obj, $action)) {
            die("Erreur Router : L'action '$action' n'existe pas dans le contrôleur '$controller'.");
        }

        call_user_func_array([$obj, $action], $params);
    }

    private function cleanUrl($url)
    {
        $path = parse_url($url, PHP_URL_PATH);
        $pathPublic = $this->basePath . '/public';

        // Logique robuste pour gérer /LabApp/public/ et /LabApp/
        if (strpos($path, $pathPublic . '/') === 0) {
            $path = substr($path, strlen($pathPublic));
        } elseif ($path === $pathPublic) {
            $path = '/';
        } elseif (strpos($path, $this->basePath) === 0) {
            $path = substr($path, strlen($this->basePath));
        }

        return $path === "" || $path === "/" ? "/" : rtrim($path, "/");
    }

    public static function url($path)
    {
        // Ajustez ici si votre base est différente
        return "/LabApp" . $path;
    }
}
