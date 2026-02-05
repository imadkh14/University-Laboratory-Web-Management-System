<?php
require_once __DIR__ . '/Component.php';

class ContactForm extends Component
{
    private $old;

    public function __construct(array $old = [])
    {
        $this->old = $old;
    }

    public function render(): void
    {
?>
        <form action="contact" method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Nom complet <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-user"></i></div>
                        <input type="text" name="nom" required value="<?= $this->e($this->old['sender_name'] ?? '') ?>" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition" placeholder="Votre nom">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Email <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-at"></i></div>
                        <input type="email" name="email" required value="<?= $this->e($this->old['sender_email'] ?? '') ?>" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition" placeholder="votre@email.com">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Sujet</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-tag"></i></div>
                    <input type="text" name="sujet" value="<?= $this->e($this->old['subject'] ?? '') ?>" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition" placeholder="Proposition de partenariat, Renseignement...">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Message <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute top-3 left-3 flex items-start pointer-events-none text-gray-400"><i class="fas fa-comment-alt"></i></div>
                    <textarea name="message" required rows="6" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:bg-white transition" placeholder="Écrivez votre message ici..."><?= $this->e($this->old['message'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="text-right">
                <button type="submit" class="inline-flex items-center bg-secondary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary transition shadow-md transform hover:-translate-y-0.5">
                    <span>Envoyer le message</span>
                    <i class="fas fa-paper-plane ml-2"></i>
                </button>
            </div>
        </form>
<?php
    }
}
