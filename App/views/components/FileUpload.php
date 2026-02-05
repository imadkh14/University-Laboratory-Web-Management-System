<?php
require_once __DIR__ . '/Component.php';

class FileUpload extends Component
{
    private string $name;
    private string $label;
    private string $accept;

    public function __construct(string $name, string $label = "Fichier joint (PDF)", string $accept = ".pdf")
    {
        $this->name = $name;
        $this->label = $label;
        $this->accept = $accept;
    }

    public function render(): void
    {
?>
        <div class="pt-6 border-t border-gray-100">
            <label class="block text-sm font-bold text-gray-700 mb-4"><?= $this->label ?></label>
            <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 border-dashed hover:border-secondary transition relative">
                <input type="file" name="<?= $this->name ?>" id="doc_upload" class="hidden" accept="<?= $this->accept ?>" onchange="updateFileName(this)">
                <label for="doc_upload" class="flex flex-col items-center justify-center w-full h-24 cursor-pointer">
                    <i id="upload-icon" class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                    <p class="text-sm text-gray-500 font-medium" id="file-name">Cliquez pour déposer</p>
                </label>
            </div>
            <script>
                function updateFileName(input) {
                    const text = document.getElementById('file-name');
                    const icon = document.getElementById('upload-icon');
                    if (input.files.length > 0) {
                        text.textContent = input.files[0].name;
                        text.classList.add('text-green-600', 'font-bold');
                        icon.className = "fas fa-check-circle text-green-500 text-3xl mb-2";
                    }
                }
            </script>
        </div>
<?php
    }
}
