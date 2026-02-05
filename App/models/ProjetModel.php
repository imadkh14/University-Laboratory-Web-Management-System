<?php
require_once __DIR__ . '/Tdw_Model.php';

/**
 * Modèle Projet - Gère les projets de recherche du laboratoire
 * Tables associées: projets, projet_membres, projet_partenaires, publication_projet
 */
class ProjetModel extends Tdw_Model
{
    protected $table = 'projets';
    protected $primaryKey = 'id';
    protected $fillable = [
        'titre',
        'theme',
        'statut',
        'type_financement',
        'date_debut',
        'date_fin',
        'responsable_id',
        'avancement'
    ];

    // ========================
    // CRÉATION AVEC TRANSACTION
    // ========================

    /**
     * Créer un projet avec membres et partenaires (transaction)
     */
    public function create(array $data)
    {
        return $this->transaction(function () use ($data) {

            $projetData = $this->filterFillable($data);
            $projetData['statut'] ??= 'en_attente';

            $projetId = parent::create($projetData);

            if (!$projetId) {
                throw new Exception("Création projet échouée");
            }

            if (!empty($data['responsable_id'])) {
                $this->addMembre($projetId, $data['responsable_id']);
            }

            if (!empty($data['membres'])) {
                foreach ($data['membres'] as $membreId) {
                    $this->addMembre($projetId, $membreId);
                }
            }

            if (!empty($data['partenaires'])) {
                foreach ($data['partenaires'] as $partenaireId) {
                    $this->addPartenaire($projetId, $partenaireId);
                }
            }

            return $projetId;
        });
    }

    // ========================
    // STATISTIQUES & COMPTAGE
    // ========================

    /**
     * Compte total des projets
     */
    public function countAll()
    {
        return $this->count();
    }

    /**
     * Compte par statut
     */
    public function countByStatut($statut)
    {
        return $this->count(['statut' => $statut]);
    }

    /**
     * Compte les projets actifs (en_cours)
     */
    public function countActifs()
    {
        return $this->countByStatut('en_cours');
    }

    /**
     * Compte les projets en attente de validation
     */
    public function countEnAttente()
    {
        return $this->countByStatut('en_attente');
    }

    /**
     * Statistiques globales des projets
     */
    public function getStatistiques()
    {
        return [
            'total' => $this->countAll(),
            'en_cours' => $this->countByStatut('en_cours'),
            'termine' => $this->countByStatut('termine'),
            'soumis' => $this->countByStatut('soumis'),
            'en_attente' => $this->countByStatut('en_attente'),
        ];
    }

    // ========================
    // RÉCUPÉRATION DES PROJETS
    // ========================

    /**
     * Récupérer tous les projets avec filtres et informations responsable
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT DISTINCT p.*, 
                       u.nom as responsable_nom, u.prenom as responsable_prenom,
                       (SELECT COUNT(*) FROM projet_membres WHERE projet_id = p.id) as nb_membres
                FROM {$this->table} p 
                LEFT JOIN utilisateurs u ON p.responsable_id = u.id 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['theme'])) {
            $sql .= " AND p.theme = :theme";
            $params['theme'] = $filters['theme'];
        }

        if (!empty($filters['statut'])) {
            $sql .= " AND p.statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['responsable_id'])) {
            $sql .= " AND p.responsable_id = :responsable_id";
            $params['responsable_id'] = $filters['responsable_id'];
        }

        if (!empty($filters['annee'])) {
            $sql .= " AND YEAR(p.date_debut) = :annee";
            $params['annee'] = $filters['annee'];
        }

        if (!empty($filters['search'])) {
            // Séparer les termes de recherche par virgule ou espace
            $searchTerms = preg_split('/[\s,]+/', trim($filters['search']));
            $searchTerms = array_filter($searchTerms);

            $searchConditions = [];
            $i = 0;
            foreach ($searchTerms as $term) {
                $term = trim($term);
                if (!empty($term)) {
                    $searchConditions[] = "(p.titre LIKE :search_titre_$i OR p.theme LIKE :search_theme_$i OR u.nom LIKE :search_nom_$i OR u.prenom LIKE :search_prenom_$i OR p.type_financement LIKE :search_fin_$i)";
                    $params["search_titre_$i"] = '%' . $term . '%';
                    $params["search_theme_$i"] = '%' . $term . '%';
                    $params["search_nom_$i"] = '%' . $term . '%';
                    $params["search_prenom_$i"] = '%' . $term . '%';
                    $params["search_fin_$i"] = '%' . $term . '%';
                    $i++;
                }
            }

            if (!empty($searchConditions)) {
                $sql .= " AND (" . implode(" AND ", $searchConditions) . ")";
            }
        }

        $sql .= " ORDER BY p.date_debut DESC";

        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }

        return $this->fetchAll($sql, $params);
    }

    /**
     * Projets actifs pour l'affichage public
     */
    public function getActifs($limit = null)
    {
        return $this->getAll(['statut' => 'en_cours', 'limit' => $limit]);
    }

    /**
     * Projets en attente de validation (Admin)
     */
    public function getEnAttente()
    {
        return $this->getAll(['statut' => 'en_attente']);
    }

    /**
     * Projets les plus récents
     */
    public function getProjetsRecents($limit = 3)
    {
        return $this->findAll([], 'id DESC', $limit);
    }


    /**
     * Projets d'un membre (comme membre ou responsable)
     */
    public function getProjetsByMembre($userId)
    {
        $sql = "SELECT p.*, u.nom AS responsable_nom, u.prenom AS responsable_prenom
                FROM {$this->table} p
                LEFT JOIN projet_membres pm ON p.id = pm.projet_id
                LEFT JOIN utilisateurs u ON p.responsable_id = u.id
                WHERE pm.utilisateur_id = :user_id OR p.responsable_id = :user_id2
                GROUP BY p.id
                ORDER BY p.date_debut DESC";
        return $this->fetchAll($sql, [
            'user_id' => $userId,
            'user_id2' => $userId
        ]);
    }

    /**
     * Récupérer un projet par ID avec infos responsable
     */
    public function getById($id)
    {
        $sql = "SELECT p.*, 
                       u.nom as responsable_nom, u.prenom as responsable_prenom, 
                       u.email as responsable_email, u.grade as responsable_grade
                FROM {$this->table} p 
                LEFT JOIN utilisateurs u ON p.responsable_id = u.id 
                WHERE p.id = :id";
        return $this->fetch($sql, ['id' => $id]);
    }

    // ========================
    // MISE À JOUR & SUPPRESSION
    // ========================

    /**
     * Valider un projet (Action Admin)
     */
    public function validerProjet($id)
    {
        return $this->update($id, ['statut' => 'en_cours']);
    }

    // ========================
    // GESTION DES MEMBRES
    // ========================

    /**
     * Récupérer les membres d'un projet avec leurs informations complètes
     */
    public function getMembres($projet_id)
    {
        $sql = "SELECT u.id, u.nom, u.prenom, u.email, u.grade 
                FROM utilisateurs u
                INNER JOIN projet_membres pm ON u.id = pm.utilisateur_id
                WHERE pm.projet_id = :projet_id
                ORDER BY u.nom, u.prenom";
        return $this->fetchAll($sql, ['projet_id' => $projet_id]);
    }

    /**
     * Récupérer un résumé des membres (pour affichage carte)
     */
    public function getMembresResumes($projet_id, $limit = 3)
    {
        $limit = (int)$limit;
        $sql = "SELECT u.id, u.nom, u.prenom 
                FROM utilisateurs u
                INNER JOIN projet_membres pm ON u.id = pm.utilisateur_id
                WHERE pm.projet_id = :projet_id
                ORDER BY u.nom, u.prenom
                LIMIT $limit";
        return $this->fetchAll($sql, ['projet_id' => $projet_id]);
    }

    /**
     * Compter les membres d'un projet
     */
    public function countMembres($projet_id)
    {
        $sql = "SELECT COUNT(*) as total FROM projet_membres WHERE projet_id = :projet_id";
        $result = $this->fetch($sql, ['projet_id' => $projet_id]);
        return $result ? (int)$result['total'] : 0;
    }

    /**
     * Ajouter un membre à un projet
     */
    public function addMembre($projet_id, $utilisateur_id)
    {
        $sql = "INSERT IGNORE INTO projet_membres (projet_id, utilisateur_id) VALUES (:projet_id, :utilisateur_id)";
        return $this->execute($sql, [
            'projet_id' => $projet_id,
            'utilisateur_id' => $utilisateur_id
        ]);
    }

    /**
     * Retirer un membre d'un projet
     */
    public function removeMembre($projet_id, $utilisateur_id)
    {
        $sql = "DELETE FROM projet_membres WHERE projet_id = :projet_id AND utilisateur_id = :utilisateur_id";
        return $this->execute($sql, [
            'projet_id' => $projet_id,
            'utilisateur_id' => $utilisateur_id
        ]);
    }

    // ========================
    // GESTION DES PARTENAIRES
    // ========================

    /**
     * Récupérer les partenaires d'un projet
     */
    public function getPartenaires($projet_id)
    {
        $sql = "SELECT p.* FROM partenaires p
                INNER JOIN projet_partenaires pp ON p.id = pp.partenaire_id
                WHERE pp.projet_id = :projet_id
                ORDER BY p.nom";
        return $this->fetchAll($sql, ['projet_id' => $projet_id]);
    }

    /**
     * Ajouter un partenaire à un projet
     */
    public function addPartenaire($projet_id, $partenaire_id)
    {
        $sql = "INSERT IGNORE INTO projet_partenaires (projet_id, partenaire_id) VALUES (:projet_id, :partenaire_id)";
        return $this->execute($sql, [
            'projet_id' => $projet_id,
            'partenaire_id' => $partenaire_id
        ]);
    }

    /**
     * Retirer un partenaire d'un projet
     */
    public function removePartenaire($projet_id, $partenaire_id)
    {
        $sql = "DELETE FROM projet_partenaires WHERE projet_id = :projet_id AND partenaire_id = :partenaire_id";
        return $this->execute($sql, [
            'projet_id' => $projet_id,
            'partenaire_id' => $partenaire_id
        ]);
    }

    // ========================
    // GESTION DES PUBLICATIONS
    // ========================

    /**
     * Récupérer les publications d'un projet
     */
    public function getPublications($projet_id)
    {
        $sql = "SELECT pub.*
                FROM publications pub
                INNER JOIN publication_projet pp ON pub.id = pp.publication_id
                WHERE pp.projet_id = :projet_id
                ORDER BY pub.date_publication DESC";
        return $this->fetchAll($sql, ['projet_id' => $projet_id]);
    }

    /**
     * Compter les publications d'un projet
     */
    public function countPublications($projet_id)
    {
        $sql = "SELECT COUNT(*) as total FROM publication_projet WHERE projet_id = :projet_id";
        $result = $this->fetch($sql, ['projet_id' => $projet_id]);
        return $result ? (int)$result['total'] : 0;
    }

    /**
     * Ajouter une publication à un projet
     */
    public function addPublication($projet_id, $publication_id)
    {
        $sql = "INSERT IGNORE INTO publication_projet (publication_id, projet_id) VALUES (:publication_id, :projet_id)";
        return $this->execute($sql, [
            'publication_id' => $publication_id,
            'projet_id' => $projet_id
        ]);
    }

    /**
     * Retirer une publication d'un projet
     */
    public function removePublication($projet_id, $publication_id)
    {
        $sql = "DELETE FROM publication_projet WHERE projet_id = :projet_id AND publication_id = :publication_id";
        return $this->execute($sql, [
            'publication_id' => $publication_id,
            'projet_id' => $projet_id
        ]);
    }

    // ========================
    // FILTRES & STATISTIQUES
    // ========================

    /**
     * Récupérer les thèmes distincts pour les filtres
     */
    public function getThemes()
    {
        $sql = "SELECT DISTINCT theme FROM {$this->table} WHERE theme IS NOT NULL AND theme != '' ORDER BY theme";
        return $this->fetchAll($sql);
    }

    /**
     * Récupérer les responsables pour les filtres
     */
    public function getResponsables()
    {
        $sql = "SELECT DISTINCT u.id, u.nom, u.prenom 
                FROM {$this->table} p
                JOIN utilisateurs u ON p.responsable_id = u.id
                ORDER BY u.nom, u.prenom";
        return $this->fetchAll($sql);
    }

    /**
     * Statistiques par thème
     */
    public function getStatistiquesParTheme()
    {
        $sql = "SELECT theme, COUNT(*) as total, 
                       SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) as en_cours,
                       SUM(CASE WHEN statut = 'termine' THEN 1 ELSE 0 END) as termine,
                       SUM(CASE WHEN statut = 'soumis' THEN 1 ELSE 0 END) as soumis
                FROM {$this->table} 
                WHERE theme IS NOT NULL 
                GROUP BY theme 
                ORDER BY total DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Statistiques par responsable (encadrant)
     */
    public function getStatistiquesParResponsable()
    {
        $sql = "SELECT u.id, u.nom, u.prenom, COUNT(p.id) as total
                FROM {$this->table} p
                JOIN utilisateurs u ON p.responsable_id = u.id
                GROUP BY u.id, u.nom, u.prenom
                ORDER BY total DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Statistiques par année (basé sur date_debut)
     */
    public function getStatistiquesParAnnee()
    {
        $sql = "SELECT YEAR(date_debut) as annee, COUNT(*) as total
                FROM {$this->table}
                WHERE date_debut IS NOT NULL
                GROUP BY YEAR(date_debut)
                ORDER BY annee DESC";
        return $this->fetchAll($sql);
    }
}
