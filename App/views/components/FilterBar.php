<?php
require_once __DIR__ . '/Component.php';

class FilterBar extends Component {
    private $action;
    private $fields;
    private $sortConfig;
    private $resetUrl;

    public function __construct($action, $fields, $sortConfig, $resetUrl) {
        $this->action = $action;
        $this->fields = $fields;
        $this->sortConfig = $sortConfig;
        $this->resetUrl = $resetUrl;
    }

    public function render(): void {
        $hasSort = !empty($this->sortConfig['options']);
        ?>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8 z-30">
            <form action="<?= $this->e($this->action) ?>" method="GET" id="filterForm">
                <div class="flex flex-wrap items-end justify-center gap-4">
                    
                    <?php foreach ($this->fields as $field): ?>
                        <?php 
                            // Logique de largeur : La recherche est plus grande que les selects
                            $isSearch = ($field['type'] === 'text');
                            $widthClass = $isSearch ? 'flex-[2] min-w-[300px] max-w-[500px]' : 'flex-1 min-w-[180px] max-w-[250px]';
                        ?>
                        
                        <div class="<?= $widthClass ?>">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">
                                <?= $this->e($field['label']) ?>
                            </label>
                            
                            <?php if ($field['type'] === 'text'): ?>
                                <div class="relative">
                                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" name="<?= $field['name'] ?>" 
                                           value="<?= $this->e($field['value']) ?>"
                                           placeholder="<?= $this->e($field['placeholder'] ?? 'Rechercher...') ?>"
                                           class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary transition"
                                           onchange="this.form.submit()">
                                </div>

                            <?php elseif ($field['type'] === 'select'): ?>
                                <select name="<?= $field['name'] ?>" 
                                        class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary cursor-pointer" 
                                        onchange="this.form.submit()">
                                    <option value=""><?= $this->e($field['empty_label'] ?? 'Tous') ?></option>
                                    <?php foreach ($field['options'] as $val => $label): ?>
                                        <option value="<?= $this->e($val) ?>" <?= ($field['value'] == $val) ? 'selected' : '' ?>>
                                            <?= $this->e($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="flex items-end gap-2 flex-none">
                        <?php if ($hasSort): ?>
                            <div class="w-[180px]">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Trier par</label>
                                <select name="sort" class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-secondary cursor-pointer" onchange="this.form.submit()">
                                    <?php foreach ($this->sortConfig['options'] as $val => $label): ?>
                                        <option value="<?= $this->e($val) ?>" <?= ($this->sortConfig['value'] == $val) ? 'selected' : '' ?>>
                                            <?= $this->e($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <div>
                            <?php if (!$hasSort): ?>
                                <label class="block text-xs font-bold text-transparent mb-1">&nbsp;</label>
                            <?php endif; ?>
                            <a href="<?= $this->e($this->resetUrl) ?>" 
                               class="py-2 px-4 h-[38px] border border-gray-300 rounded-lg hover:bg-gray-100 text-gray-500 transition flex items-center justify-center whitespace-nowrap" 
                               title="Réinitialiser">
                                <i class="fas fa-undo mr-2"></i> Reset
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        <?php
    }
}