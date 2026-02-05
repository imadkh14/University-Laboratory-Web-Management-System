<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * PublicationModel - Gestion des publications scientifiques
 */
class PublicationModel extends Tdw_Model
{
    protected $table = 'publications';
    protected $primaryKey = 'id';
    protected $fillable = ['titre', 'resume', 'type', 'domaine', 'date_publication', 'doi', 'url_fichier', 'statut'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Compter toutes les publications
     */
    public function countAll()
    {
        return $this->count();
    }

    /**
     * Compter par statut
     */
    public function countByStatut($statut)
    {
        return $this->count(['statut' => $statut]);
    }

    /**
     * Récupération pour l'admin
     */
    public function getAllAdmin($filters = [])
    {
        $sql = "SELECT p.*, 
                       (SELECT COUNT(*) FROM publication_auteur WHERE publication_id = p.id) as nb_auteurs
                FROM {$this->table} p 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND p.type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['statut'])) {
            $sql .= " AND p.statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['annee'])) {
            $sql .= " AND YEAR(p.date_publication) = :annee";
            $params['annee'] = $filters['annee'];
        }

        if (!empty($filters['auteur_id'])) {
            $sql .= " AND p.id IN (SELECT publication_id FROM publication_auteur WHERE utilisateur_id = :auteur_id)";
            $params['auteur_id'] = $filters['auteur_id'];
        }

        if (!empty($filters['search'])) {
            $searchTerms = preg_split('/[\s,]+/', trim($filters['search']));
            $searchTerms = array_filter($searchTerms);

            $searchConditions = [];
            $i = 0;
            foreach ($searchTerms as $term) {
                $term = trim($term);
                if (!empty($term)) {
                    $searchConditions[] = "(p.titre LIKE :search_titre_$i OR p.domaine LIKE :search_dom_$i OR p.resume LIKE :search_res_$i)";
                    $params["search_titre_$i"] = '%' . $term . '%';
                    $params["search_dom_$i"] = '%' . $term . '%';
                    $params["search_res_$i"] = '%' . $term . '%';
                    $i++;
                }
            }

            if (!empty($searchConditions)) {
                $sql .= " AND (" . implode(" AND ", $searchConditions) . ")";
            }
        }

        $sql .= " ORDER BY p.date_publication DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupération publique
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT p.*, 
                       (SELECT COUNT(*) FROM publication_auteur WHERE publication_id = p.id) as nb_auteurs
                FROM {$this->table} p 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND p.type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['domaine'])) {
            $sql .= " AND p.domaine = :domaine";
            $params['domaine'] = $filters['domaine'];
        }

        if (!empty($filters['statut'])) {
            $sql .= " AND p.statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['annee'])) {
            $sql .= " AND YEAR(p.date_publication) = :annee";
            $params['annee'] = $filters['annee'];
        }

        if (!empty($filters['auteur_id'])) {
            $sql .= " AND p.id IN (SELECT publication_id FROM publication_auteur WHERE utilisateur_id = :auteur_id)";
            $params['auteur_id'] = $filters['auteur_id'];
        }

        if (!empty($filters['projet_id'])) {
            $sql .= " AND p.id IN (SELECT publication_id FROM publication_projet WHERE projet_id = :projet_id)";
            $params['projet_id'] = $filters['projet_id'];
        }

        if (!empty($filters['equipe_id'])) {
            $sql .= " AND p.id IN (
                    SELECT pa.publication_id 
                    FROM publication_auteur pa
                    JOIN utilisateurs u ON pa.utilisateur_id = u.id
                    WHERE u.equipe_id = :equipe_id
                  )";
            $params['equipe_id'] = $filters['equipe_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (p.titre LIKE :search_titre OR p.resume LIKE :search_resume)";
            $params['search_titre'] = '%' . $filters['search'] . '%';
            $params['search_resume'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY p.date_publication DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Ajouter un auteur
     */
    public function addAuteur($publication_id, $utilisateur_id)
    {
        $sql = "INSERT IGNORE INTO publication_auteur (publication_id, utilisateur_id) 
                VALUES (:pub_id, :user_id)";
        return $this->execute($sql, [
            'pub_id'  => $publication_id,
            'user_id' => $utilisateur_id
        ]);
    }

    /**
     * Lier à un projet
     */
    public function lierProjet($publication_id, $projet_id)
    {
        $sql = "INSERT IGNORE INTO publication_projet (publication_id, projet_id) 
                VALUES (:pub_id, :proj_id)";
        return $this->execute($sql, [
            'pub_id'  => $publication_id,
            'proj_id' => $projet_id
        ]);
    }

    /**
     * Récupérer les auteurs
     */
    public function getAuteurs($publication_id)
    {
        $sql = "SELECT u.* FROM utilisateurs u
                INNER JOIN publication_auteur pa ON u.id = pa.utilisateur_id
                WHERE pa.publication_id = :publication_id
                ORDER BY u.nom, u.prenom";
        return $this->fetchAll($sql, ['publication_id' => $publication_id]);
    }

    /**
     * Retirer un auteur
     */
    public function removeAuteur($publication_id, $utilisateur_id)
    {
        $sql = "DELETE FROM publication_auteur WHERE publication_id = :publication_id AND utilisateur_id = :utilisateur_id";
        return $this->execute($sql, [
            'publication_id' => $publication_id,
            'utilisateur_id' => $utilisateur_id
        ]);
    }

    /**
     * Valider une publication
     */
    public function valider($id)
    {
        return $this->update((int)$id, ['statut' => 'valide']);
    }

    /**
     * Rejeter une publication
     */
    public function rejeter($id)
    {
        return $this->update((int)$id, ['statut' => 'rejete']);
    }

    /**
     * Années des publications
     */
    public function getAnnees()
    {
        $sql = "SELECT DISTINCT YEAR(date_publication) as annee FROM {$this->table} 
                WHERE date_publication IS NOT NULL 
                ORDER BY annee DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Statistiques par type
     */
    public function getStatistiquesParType()
    {
        $sql = "SELECT type, COUNT(*) as total FROM {$this->table} GROUP BY type ORDER BY total DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Statistiques par année
     */
    public function getStatistiquesParAnnee()
    {
        $sql = "SELECT YEAR(date_publication) as annee, COUNT(*) as total 
                FROM {$this->table} 
                WHERE date_publication IS NOT NULL 
                GROUP BY YEAR(date_publication) 
                ORDER BY annee DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Statistiques par auteur
     */
    public function getStatistiquesParAuteur()
    {
        $sql = "SELECT u.id, u.nom, u.prenom, COUNT(pa.publication_id) as total 
                FROM utilisateurs u
                INNER JOIN publication_auteur pa ON u.id = pa.utilisateur_id
                GROUP BY u.id, u.nom, u.prenom
                ORDER BY total DESC
                LIMIT 10";
        return $this->fetchAll($sql);
    }

    /**
     * Récupérer le titre du projet lié
     */
    public function getProjetTitre($publication_id)
    {
        $sql = "SELECT p.titre 
                FROM projets p
                INNER JOIN publication_projet pp ON p.id = pp.projet_id
                WHERE pp.publication_id = :pub_id
                LIMIT 1";
        $result = $this->fetch($sql, ['pub_id' => $publication_id]);
        return $result['titre'] ?? null;
    }

    /**
     * Domaines existants
     */
    public function getDomaines()
    {
        $sql = "SELECT DISTINCT domaine FROM {$this->table} WHERE domaine IS NOT NULL ORDER BY domaine ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Détacher d'un projet
     */
    public function detachProjet($publication_id, $projet_id)
    {
        $sql = "DELETE FROM publication_projet 
                WHERE publication_id = :pub_id 
                AND projet_id = :proj_id";
        return $this->execute($sql, [
            'pub_id'  => $publication_id,
            'proj_id' => $projet_id
        ]);
    }

    /**
     * Publications non liées à un projet
     */
    public function getNonLieesAuProjet($projet_id)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE id NOT IN (
                    SELECT publication_id FROM publication_projet WHERE projet_id = :projet_id
                )
                ORDER BY date_publication DESC";
        return $this->fetchAll($sql, ['projet_id' => $projet_id]);
    }

    // =========================================================================
    // RAPPORTS BIBLIOGRAPHIQUES
    // =========================================================================

    /**
     * Publications d'une année donnée avec auteurs
     */
    public function getRapportParAnnee($annee)
    {
        $sql = "SELECT p.*, 
                       GROUP_CONCAT(CONCAT(u.prenom, ' ', u.nom) ORDER BY u.nom SEPARATOR ', ') as auteurs_noms
                FROM {$this->table} p 
                LEFT JOIN publication_auteur pa ON p.id = pa.publication_id
                LEFT JOIN utilisateurs u ON pa.utilisateur_id = u.id
                WHERE YEAR(p.date_publication) = :annee AND p.statut = 'valide'
                GROUP BY p.id
                ORDER BY p.type, p.titre";
        return $this->fetchAll($sql, ['annee' => $annee]);
    }

    /**
     * Statistiques détaillées pour une année
     */
    public function getStatistiquesAnnee($annee)
    {
        $sqlTotal = "SELECT COUNT(*) as total FROM {$this->table} 
                     WHERE YEAR(date_publication) = :annee AND statut = 'valide'";
        $total = $this->fetch($sqlTotal, ['annee' => $annee]);

        $sqlTypes = "SELECT type, COUNT(*) as total FROM {$this->table} 
                     WHERE YEAR(date_publication) = :annee AND statut = 'valide'
                     GROUP BY type ORDER BY total DESC";
        $parType = $this->fetchAll($sqlTypes, ['annee' => $annee]);

        $sqlAuteurs = "SELECT u.id, u.nom, u.prenom, COUNT(pa.publication_id) as total 
                       FROM utilisateurs u
                       INNER JOIN publication_auteur pa ON u.id = pa.utilisateur_id
                       INNER JOIN {$this->table} p ON pa.publication_id = p.id
                       WHERE YEAR(p.date_publication) = :annee AND p.statut = 'valide'
                       GROUP BY u.id, u.nom, u.prenom
                       ORDER BY total DESC LIMIT 5";
        $topAuteurs = $this->fetchAll($sqlAuteurs, ['annee' => $annee]);

        return [
            'total'       => (int)($total['total'] ?? 0),
            'par_type'    => $parType,
            'top_auteurs' => $topAuteurs
        ];
    }

    /**
     * Publications d'un auteur avec co-auteurs
     */
    public function getRapportParAuteur($auteur_id)
    {
        $sql = "SELECT p.*, 
                       GROUP_CONCAT(
                           CASE WHEN u.id != :auteur_id1 
                                THEN CONCAT(u.prenom, ' ', u.nom) 
                           END 
                           ORDER BY u.nom SEPARATOR ', '
                       ) as co_auteurs
                FROM {$this->table} p 
                INNER JOIN publication_auteur pa ON p.id = pa.publication_id
                LEFT JOIN publication_auteur pa2 ON p.id = pa2.publication_id
                LEFT JOIN utilisateurs u ON pa2.utilisateur_id = u.id
                WHERE pa.utilisateur_id = :auteur_id2 AND p.statut = 'valide'
                GROUP BY p.id
                ORDER BY p.date_publication DESC";
        return $this->fetchAll($sql, ['auteur_id1' => $auteur_id, 'auteur_id2' => $auteur_id]);
    }

    /**
     * Statistiques détaillées pour un auteur
     */
    public function getStatistiquesAuteur($auteur_id)
    {
        $sqlTotal = "SELECT COUNT(*) as total 
                     FROM {$this->table} p
                     INNER JOIN publication_auteur pa ON p.id = pa.publication_id
                     WHERE pa.utilisateur_id = :auteur_id AND p.statut = 'valide'";
        $total = $this->fetch($sqlTotal, ['auteur_id' => $auteur_id]);

        $sqlTypes = "SELECT p.type, COUNT(*) as total 
                     FROM {$this->table} p
                     INNER JOIN publication_auteur pa ON p.id = pa.publication_id
                     WHERE pa.utilisateur_id = :auteur_id AND p.statut = 'valide'
                     GROUP BY p.type ORDER BY total DESC";
        $parType = $this->fetchAll($sqlTypes, ['auteur_id' => $auteur_id]);

        $sqlAnnees = "SELECT YEAR(p.date_publication) as annee, COUNT(*) as total 
                      FROM {$this->table} p
                      INNER JOIN publication_auteur pa ON p.id = pa.publication_id
                      WHERE pa.utilisateur_id = :auteur_id AND p.statut = 'valide'
                      GROUP BY YEAR(p.date_publication) ORDER BY annee DESC";
        $parAnnee = $this->fetchAll($sqlAnnees, ['auteur_id' => $auteur_id]);

        $sqlCoAuteurs = "SELECT u.id, u.nom, u.prenom, COUNT(*) as nb_collaborations
                         FROM utilisateurs u
                         INNER JOIN publication_auteur pa1 ON u.id = pa1.utilisateur_id
                         INNER JOIN publication_auteur pa2 ON pa1.publication_id = pa2.publication_id
                         WHERE pa2.utilisateur_id = :auteur_id AND u.id != :auteur_id2
                         GROUP BY u.id, u.nom, u.prenom
                         ORDER BY nb_collaborations DESC LIMIT 10";
        $coAuteurs = $this->fetchAll($sqlCoAuteurs, ['auteur_id' => $auteur_id, 'auteur_id2' => $auteur_id]);

        $sqlPeriode = "SELECT MIN(p.date_publication) as premiere, MAX(p.date_publication) as derniere
                       FROM {$this->table} p
                       INNER JOIN publication_auteur pa ON p.id = pa.publication_id
                       WHERE pa.utilisateur_id = :auteur_id AND p.statut = 'valide'";
        $periode = $this->fetch($sqlPeriode, ['auteur_id' => $auteur_id]);

        return [
            'total'        => (int)($total['total'] ?? 0),
            'par_type'     => $parType,
            'par_annee'    => $parAnnee,
            'co_auteurs'   => $coAuteurs,
            'premiere_pub' => $periode['premiere'] ?? null,
            'derniere_pub' => $periode['derniere'] ?? null
        ];
    }

    /**
     * Liste des auteurs avec publications validées
     */
    public function getAuteursAvecPublications()
    {
        $sql = "SELECT u.id, u.nom, u.prenom, u.grade, COUNT(pa.publication_id) as nb_publications
                FROM utilisateurs u
                INNER JOIN publication_auteur pa ON u.id = pa.utilisateur_id
                INNER JOIN {$this->table} p ON pa.publication_id = p.id
                WHERE p.statut = 'valide'
                GROUP BY u.id, u.nom, u.prenom, u.grade
                HAVING nb_publications > 0
                ORDER BY u.nom, u.prenom";
        return $this->fetchAll($sql);
    }

    /**
     * Liste des années avec publications validées
     */
    public function getAnneesAvecPublications()
    {
        $sql = "SELECT DISTINCT YEAR(date_publication) as annee, COUNT(*) as nb_publications
                FROM {$this->table} 
                WHERE date_publication IS NOT NULL AND statut = 'valide'
                GROUP BY YEAR(date_publication)
                ORDER BY annee DESC";
        return $this->fetchAll($sql);
    }
}
