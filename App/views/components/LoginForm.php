<?php
require_once __DIR__ . '/Component.php';

class LoginForm extends Component
{
    private string $oldUsername;

    public function __construct(string $oldUsername = '')
    {
        $this->oldUsername = $oldUsername;
    }

    public function render(): void
    {
?>
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-secondary/10 rounded-full flex items-center justify-center text-secondary mb-4 shadow-inner">
                <i class="fas fa-user-lock text-3xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-gray-900 font-serif">Connexion</h2>
            <p class="mt-2 text-sm text-gray-500">Accédez à votre espace membre</p>
        </div>

        <form class="space-y-6" action="login" method="POST">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nom d'utilisateur</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-user text-xs"></i>
                        </span>
                        <input name="username" type="text" required
                            value="<?= htmlspecialchars($this->oldUsername) ?>"
                            placeholder="votre_nom"
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all outline-none text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Mot de passe</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fas fa-key text-xs"></i>
                        </span>
                        <input name="password" type="password" required
                            placeholder="••••••••"
                            class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary transition-all outline-none text-sm">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-secondary hover:bg-primary shadow-md hover:shadow-lg transition-all focus:outline-none">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Se connecter
            </button>
        </form>
<?php
    }
}
