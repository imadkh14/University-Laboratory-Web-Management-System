<?php

require_once __DIR__ . '/Component.php';

class PageHead extends Component
{
    private $titre;
    private $primaryColor;
    private $secondaryColor;
    private $fontSans;
    private $fontSerif;
    private $fontSansUrl;
    private $fontSerifUrl;

    public function __construct($data)
    {
        $p = $data['parametres'] ?? [];
        $this->titre = $data['titre'] ?? 'Laboratoire TDW';
        $this->primaryColor = $p['theme_primary'] ?? '#193366';
        $this->secondaryColor = $p['theme_secondary'] ?? '#24a89d';
        $this->fontSans = $p['font_sans'] ?? 'Source Sans 3';
        $this->fontSerif = $p['font_serif'] ?? 'Playfair Display';

        // Préparation des URLs pour Google Fonts
        $this->fontSansUrl = str_replace(' ', '+', $this->fontSans);
        $this->fontSerifUrl = str_replace(' ', '+', $this->fontSerif);
    }

    public function render(): void
    {
?>
        <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= $this->e($this->titre) ?></title>
            <link href="https://fonts.googleapis.com/css2?family=<?= $this->fontSerifUrl ?>:wght@400;700&family=<?= $this->fontSansUrl ?>:wght@300;400;600;700&display=swap" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
            <style type="text/tailwindcss">
                @theme {
                    --font-sans: "<?= $this->fontSans ?>", sans-serif;
                    --font-serif: "<?= $this->fontSerif ?>", serif;
                    --color-primary: <?= $this->primaryColor ?>;
                    --color-secondary: <?= $this->secondaryColor ?>;
                }
            </style>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <!-- Alpine.js pour les interactions -->
            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        </head>

        <body class="font-sans bg-gray-50 text-slate-800 flex flex-col min-h-screen">
    <?php
    }
}
