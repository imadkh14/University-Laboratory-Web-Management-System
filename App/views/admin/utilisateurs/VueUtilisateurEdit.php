<?php

require_once __DIR__ . '/../../VueGenerale.php';

class VueUtilisateurEdit extends VueGenerale
{
    // Propriétés pour stocker les données et éviter de les passer en arguments partout
    private $u = [];
    private $equipes = [];
    private $isEdit = false;
    private $actionUrl = '';
    private $titrePage = '';
    private $photoUrl = '';

    /**
     * Point d'entrée principal de la vue
     */
    protected function afficher_corps()
    {
        // 1. Initialisation des données
        $this->initDonnees();

        // 2. Affichage du conteneur principal
?>
        <div class="bg-gray-50 min-h-screen py-10">
            <div class="container mx-auto px-4 max-w-4xl">

                <?php $this->afficherEntete(); ?>
                <?php $this->afficherErreurs(); ?>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <form action="<?= $this->actionUrl ?>" method="POST" enctype="multipart/form-data" class="space-y-6">

                        <?php $this->afficherAvatar(); ?>

                        <?php $this->afficherSectionIdentite(); ?>

                        <?php $this->afficherSectionAcademique(); ?>

                        <?php $this->afficherBoutonsAction(); ?>

                    </form>
                </div>

            </div>
        </div>

        <?php $this->afficherScriptJS(); ?>
    <?php
    }

    // =========================================================================
    // MÉTHODES DE PRÉPARATION (LOGIQUE)
    // =========================================================================

    private function initDonnees()
    {
        $this->u = $this->data['user'] ?? [];
        $this->equipes = $this->data['equipes'] ?? [];
        $this->isEdit = $this->data['is_edit'] ?? false;

        // URLs et Titres
        $this->actionUrl = $this->isEdit ? "/LabApp/admin/utilisateurs/{$this->u['id']}/update" : "/LabApp/admin/utilisateurs/store";
        $this->titrePage = $this->isEdit ? "Modifier l'utilisateur" : "Ajouter un utilisateur";

        // Logique Avatar
        $url = $this->u['url_photo'] ?? null;
        if (empty($url)) {
            $nomComplet = empty($this->u) ? 'Nouvel Utilisateur' : ($this->u['prenom'] ?? '') . ' ' . ($this->u['nom'] ?? '');
            $this->photoUrl = "https://ui-avatars.com/api/?name=" . urlencode($nomComplet) . "&background=24a89d&color=fff&size=256";
        } else {
            // Utilisation de asset() si dispo dans VueGenerale
            $this->photoUrl = method_exists($this, 'asset') ? $this->asset($url) : $url;
        }
    }

    // =========================================================================
    // BLOCS D'AFFICHAGE HTML
    // =========================================================================

    private function afficherEntete()
    {
        // Textes dynamiques selon le contexte
        $badgeText = $this->isEdit ? 'Mise à jour' : 'Nouveau Membre';
        $descText = $this->isEdit 
            ? "Modifiez les informations personnelles, le rôle et les détails académiques de cet utilisateur." 
            : "Remplissez le formulaire ci-dessous pour créer un nouveau compte utilisateur et l'assigner à une équipe.";
        ?>
        <div class="mb-10 text-center">
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-xs font-semibold text-gray-700 mb-2">
                <?= $badgeText ?>
            </span>
            
            <h1 class="font-serif text-4xl font-bold text-primary mb-3">
                <?= $this->titrePage ?>
            </h1>
            
            <p class="text-gray-600 max-w-lg mx-auto text-sm">
                <?= $descText ?>
            </p>

            <div class="mt-4">
                <a href="/LabApp/admin/utilisateurs" class="text-xs text-gray-400 hover:text-primary transition">
                    <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                </a>
            </div>
        </div>
        <?php
    }

    private function afficherErreurs()
    {
        if (!empty($this->data['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                <strong class="font-bold">Erreur!</strong>
                <span class="block sm:inline"><?= htmlspecialchars($this->data['error']) ?></span>
            </div>
        <?php endif;
    }

    private function afficherAvatar()
    {
        ?>
        <div class="flex justify-center mb-8">
            <div class="relative w-32 h-32 group">
                <img id="preview-photo"
                    src="<?= htmlspecialchars($this->photoUrl) ?>"
                    alt="Photo de profil"
                    class="w-full h-full rounded-full object-cover border-4 border-gray-100 shadow-md transition-opacity duration-300 bg-gray-100">

                <label for="photo_upload"
                    class="absolute inset-0 bg-black/50 rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition cursor-pointer">
                    <i class="fas fa-camera text-2xl"></i>
                </label>

                <input type="file" name="photo" id="photo_upload" class="hidden" accept="image/*">
            </div>
        </div>
        <div class="text-center -mt-4 mb-8">
            <span class="text-xs text-gray-400">Cliquez sur l'image pour modifier</span>
        </div>
    <?php
    }

    private function afficherSectionIdentite()
    {
    ?>
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Identité & Connexion</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <?php
                // Utilisation du helper interne pour éviter la répétition
                $this->renderInput('Nom', 'nom', $this->u['nom'] ?? '', 'fa-user');
                $this->renderInput('Prénom', 'prenom', $this->u['prenom'] ?? '', 'fa-user');
                $this->renderInput('Email', 'email', $this->u['email'] ?? '', 'fa-at', 'email', 'adresse@email.com');
                $this->renderInput('Nom d\'utilisateur', 'username', $this->u['username'] ?? '', 'fa-id-card', 'text', 'login');
                ?>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                        Mot de passe <?= $this->isEdit ? '<span class="text-xs font-normal text-gray-500 normal-case">(Laisser vide pour ne pas changer)</span>' : '<span class="text-red-500">*</span>' ?>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" name="password" <?= $this->isEdit ? '' : 'required' ?>
                            class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition"
                            placeholder="••••••••">
                    </div>
                </div>

            </div>
        </div>
    <?php
    }

    private function afficherSectionAcademique()
    {
    ?>
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2 mt-8">Rôle & Informations Académiques</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Rôle Système <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <select name="role" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="admin" <?= ($this->u['role'] ?? '') == 'admin' ? 'selected' : '' ?>>Administrateur</option>
                            <option value="enseignant" <?= ($this->u['role'] ?? '') == 'enseignant' ? 'selected' : '' ?>>Enseignant</option>
                            <option value="doctorant" <?= ($this->u['role'] ?? '') == 'doctorant' ? 'selected' : '' ?>>Doctorant</option>
                            <option value="etudiant" <?= ($this->u['role'] ?? '') == 'etudiant' ? 'selected' : '' ?>>Étudiant</option>
                            <option value="invite" <?= ($this->u['role'] ?? 'invite') == 'invite' ? 'selected' : '' ?>>Invité</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Statut du compte <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-toggle-on"></i>
                        </div>
                        <select name="status" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="ACTIVE" <?= ($this->u['status'] ?? 'ACTIVE') == 'ACTIVE' ? 'selected' : '' ?>>Actif</option>
                            <option value="SUSPENDED" <?= ($this->u['status'] ?? '') == 'SUSPENDED' ? 'selected' : '' ?>>Suspendu</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Grade / Statut</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <select name="grade" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="">Sélectionner...</option>
                            <option value="Professeur" <?= ($this->u['grade'] ?? '') == 'Professeur' ? 'selected' : '' ?>>Professeur</option>
                            <option value="MCA" <?= ($this->u['grade'] ?? '') == 'MCA' ? 'selected' : '' ?>>Maître de Conférences A</option>
                            <option value="MCB" <?= ($this->u['grade'] ?? '') == 'MCB' ? 'selected' : '' ?>>Maître de Conférences B</option>
                            <option value="MAA" <?= ($this->u['grade'] ?? '') == 'MAA' ? 'selected' : '' ?>>Maître Assistant A</option>
                            <option value="MAB" <?= ($this->u['grade'] ?? '') == 'MAB' ? 'selected' : '' ?>>Maître Assistant B</option>
                            <option value="PhD" <?= ($this->u['grade'] ?? '') == 'PhD' ? 'selected' : '' ?>>PhD</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Équipe de recherche</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-users"></i>
                        </div>
                        <select name="equipe_id" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="">Aucune</option>
                            <?php foreach ($this->equipes as $eq): ?>
                                <option value="<?= $eq['id'] ?>" <?= ($this->u['equipe_id'] ?? '') == $eq['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($eq['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <?php
                $this->renderInput('Domaine de recherche', 'domaine_recherche', $this->u['domaine_recherche'] ?? '', 'fa-microscope', 'text', 'Ex: Intelligence Artificielle, Big Data...', false);
                ?>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Poste dans l'organigramme</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <select name="poste_organigramme" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition appearance-none">
                            <option value="">Aucun</option>
                            <option value="Directeur" <?= ($this->u['poste_organigramme'] ?? '') == 'Directeur' ? 'selected' : '' ?>>Directeur</option>
                            <option value="Directeur adjoint" <?= ($this->u['poste_organigramme'] ?? '') == 'Directeur adjoint' ? 'selected' : '' ?>>Directeur adjoint</option>
                            <option value="Chef de département" <?= ($this->u['poste_organigramme'] ?? '') == 'Chef de département' ? 'selected' : '' ?>>Chef de département</option>
                            <option value="Membre" <?= ($this->u['poste_organigramme'] ?? '') == 'Membre' ? 'selected' : '' ?>>Membre</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    <?php
    }

    private function afficherBoutonsAction()
    {
    ?>
        <div class="text-right pt-4">
            <button type="submit" class="inline-flex items-center bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md transform hover:-translate-y-0.5">
                <span><?= $this->isEdit ? 'Enregistrer les modifications' : 'Créer l\'utilisateur' ?></span>
                <i class="fas fa-save ml-2"></i>
            </button>
        </div>
    <?php
    }

    private function afficherScriptJS()
    {
    ?>
        <script>
            document.getElementById('photo_upload').addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (!file) return;

                if (!file.type.startsWith("image/")) {
                    alert("Veuillez sélectionner une image valide.");
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('preview-photo');
                    img.style.opacity = 0;
                    setTimeout(() => {
                        img.src = e.target.result;
                        img.style.opacity = 1;
                    }, 150);
                };

                reader.readAsDataURL(file);
            });
        </script>
    <?php
    }

    // =========================================================================
    // HELPER : Pour éviter de répéter le HTML des inputs
    // =========================================================================

    private function renderInput($label, $name, $value, $icon, $type = 'text', $placeholder = '', $required = true)
    {
    ?>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                <?= $label ?> <?= $required ? '<span class="text-red-500">*</span>' : '' ?>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fas <?= $icon ?>"></i>
                </div>
                <input type="<?= $type ?>" name="<?= $name ?>"
                    value="<?= htmlspecialchars($value) ?>"
                    <?= $required ? 'required' : '' ?>
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition"
                    placeholder="<?= $placeholder ?: $label ?>">
            </div>
        </div>
<?php
    }
}
?>