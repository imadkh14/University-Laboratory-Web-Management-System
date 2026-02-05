<?php
require_once __DIR__ . '/Component.php';

class TableAdmin extends Component
{
    private array $headers;
    private array $items;
    private $rowRenderer;
    private string $footerText;

    public function __construct(array $headers, array $items, callable $rowRenderer, string $footerText = "")
    {
        $this->headers = $headers;
        $this->items = $items;
        $this->rowRenderer = $rowRenderer;
        $this->footerText = $footerText;
    }

    public function render(): void
    {
?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-bold tracking-wider">
                            <?php foreach ($this->headers as $label => $class): ?>
                                <th class="px-6 py-4 <?= $class ?>"><?= $this->e($label) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($this->items)): ?>
                            <tr>
                                <td colspan="<?= count($this->headers) ?>" class="px-6 py-8 text-center text-gray-500 italic">
                                    Aucun élément trouvé.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($this->items as $item): ?>
                                <tr class="hover:bg-gray-50 transition group">
                                    <?php call_user_func($this->rowRenderer, $item); ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($this->footerText): ?>
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500">
                    <?= $this->e($this->footerText) ?>
                </div>
            <?php endif; ?>
        </div>
<?php
    }
}
