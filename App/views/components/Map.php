<?php
require_once __DIR__ . '/Component.php';

class Map extends Component
{
    private ?string $mapUrl;

    public function __construct(?string $mapUrl)
    {
        $this->mapUrl = $mapUrl;
    }

    public function render(): void
    {
        $rawMap = !empty($this->mapUrl) ? $this->mapUrl : '';
        $cleanMapUrl = trim(htmlspecialchars_decode($rawMap));

        if (empty($cleanMapUrl)) return;
?>
        <div class="mt-12 max-w-6xl mx-auto">
            <div class="bg-gray-200 rounded-xl overflow-hidden h-64 border border-gray-300 relative shadow-inner">
                <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="<?= htmlspecialchars($cleanMapUrl) ?>"></iframe>
            </div>
        </div>
<?php
    }
}
