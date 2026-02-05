<?php
require_once __DIR__ . '/../VueGenerale.php';
require_once __DIR__ . '/../components/FlashMessage.php'; 
require_once __DIR__ . '/../components/LoginForm.php';

class VueLogin extends VueGenerale
{
    private ?FlashMessage $notification = null;
    private LoginForm $loginForm;

    public function __construct(array $data)
    {
        parent::__construct($data);

        if (!empty($this->data['error'])) {
            $this->notification = new FlashMessage($this->data['error'], 'error');
        }

        elseif (!empty($this->data['success'])) {
            $this->notification = new FlashMessage($this->data['success'], 'success');
        }

        $this->loginForm = new LoginForm($this->data['old_username'] ?? '');
    }

    protected function afficher_corps()
    {
?>
        <main class="min-h-[80vh] bg-gray-50 flex items-center justify-center py-12 px-4">
            <div class="max-w-md w-full bg-white p-10 rounded-2xl shadow-xl border border-gray-100">

                <?php

                if ($this->notification) $this->notification->render();
                $this->loginForm->render();

                ?>

            </div>
        </main>
<?php
    }
}
