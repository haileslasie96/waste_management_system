<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'am'], true)) {
    $_SESSION['language'] = $_GET['lang'];
}

$activeLanguage = $_SESSION['language'] ?? 'en';
$scriptDirectory = basename(dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$assetPrefix = in_array($scriptDirectory, ['admin', 'auth', 'resident', 'worker'], true)
    ? '../assets/'
    : 'assets/';

ob_start(static function ($html) use ($activeLanguage, $assetPrefix) {
    if (stripos($html, '<html') === false || stripos($html, '<body') === false) {
        return $html;
    }

    $html = preg_replace_callback('/<html\b([^>]*)>/i', static function ($match) use ($activeLanguage) {
        $attributes = preg_replace('/\s+lang=("|\').*?\1/i', '', $match[1]);
        return '<html' . $attributes . ' lang="' . $activeLanguage . '">';
    }, $html, 1);

    $styles = '<link rel="stylesheet" href="' . $assetPrefix . 'language.css">';
    if (stripos($html, '</head>') !== false) {
        $html = preg_replace('/<\/head>/i', $styles . "\n</head>", $html, 1);
    }

    $nextLanguage = $activeLanguage === 'en' ? 'am' : 'en';
    $languageLabel = $activeLanguage === 'en' ? 'አማርኛ' : 'English';
    $selector = '<button class="language-picker" id="language-toggle" type="button"'
        . ' data-language="' . $nextLanguage . '" aria-label="Switch language">'
        . '<i class="fas fa-globe" aria-hidden="true"></i> '
        . '<span>' . $languageLabel . '</span></button>';
    $html = preg_replace('/(<body\b[^>]*>)/i', '$1' . $selector, $html, 1);

    $script = '<script src="' . $assetPrefix . 'i18n.js" defer></script>';
    if (stripos($html, '</body>') !== false) {
        $html = preg_replace('/<\/body>/i', $script . "\n</body>", $html, 1);
    }

    return $html;
});


