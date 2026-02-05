<?php

/**
 * AdminActualiteController - Gestion des actualités (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/ActualiteModel.php';
require_once __DIR__ . '/../views/admin/actualites/VueActualiteCreate.php';
require_once __DIR__ . '/../views/admin/actualites/VueActualiteEdit.php';

class AdminActualiteController extends AdminBaseController
{
    private $actuModel;

    public function __construct()
    {
        parent::__construct();
        $this->actuModel = new ActualiteModel();
    }

    public function actualiteCreate()
    {
        $vue = new VueActualiteCreate([
            'titre'      => 'Nouvelle Actualité',
            'parametres' => $this->getParametres()
        ]);
        $vue->afficher();
    }

    public function actualiteStore()
    {
        if (!$this->isPost()) return;

        $data = [
            'titre'            => $this->post('titre'),
            'contenu'          => $this->post('contenu'),
            'type'             => $this->post('type'),
            'date_publication' => $this->post('date_publication', date('Y-m-d')),
            'diaporama'        => $this->post('diaporama') ? 1 : 0
        ];

        // Upload Image
        $image = $this->file('image');
        if ($image && !empty($image['name'])) {
            $result = $this->handleUpload($image, 'actualites', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
            if ($result['success']) {
                $data['image_url'] = $result['path'];
            }
        }

        $this->actuModel->create($data);
        $this->successRedirect('/admin/parametres?tab=actualites', 'Actualité créée avec succès.');
    }

    public function actualiteEdit($id)
    {
        $actu = $this->actuModel->getById($id);
        if (!$actu) {
            $this->redirect('/admin/parametres?tab=actualites');
        }

        $vue = new VueActualiteEdit([
            'titre'      => 'Modifier Actualité',
            'actualite'  => $actu,
            'parametres' => $this->getParametres()
        ]);
        $vue->afficher();
    }

    public function actualiteUpdate($id)
    {
        if (!$this->isPost()) return;

        $data = [
            'titre'            => $this->post('titre'),
            'contenu'          => $this->post('contenu'),
            'type'             => $this->post('type'),
            'date_publication' => $this->post('date_publication'),
            'diaporama'        => $this->post('diaporama') ? 1 : 0
        ];

        // Upload Image
        $image = $this->file('image');
        if ($image && !empty($image['name'])) {
            $result = $this->handleUpload($image, 'actualites', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
            if ($result['success']) {
                $data['image_url'] = $result['path'];
            }
        }

        $this->actuModel->update($id, $data);
        $this->successRedirect('/admin/parametres?tab=actualites', 'Actualité mise à jour.');
    }

    public function actualiteDelete($id)
    {
        $this->actuModel->delete($id);
        $this->successRedirect('/admin/parametres?tab=actualites', 'Actualité supprimée.');
    }

    public function actualiteToggleDiaporama($id)
    {
        $actu = $this->actuModel->getById($id);
        if ($actu) {
            $newStatus = $actu['diaporama'] ? 0 : 1;
            $this->actuModel->setDiaporama($id, $newStatus);
            $this->setFlash('Statut diaporama modifié.', 'success');
        }
        $this->redirect('/admin/parametres?tab=actualites');
    }
}
