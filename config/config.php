<?php
/**
 * Configurações gerais do sistema
 */

// Informações básicas do sistema
define('SYSTEM_NAME', 'Juros Simples');
define('SYSTEM_VERSION', '1.0.0');
define('SYSTEM_DESCRIPTION', 'Sistema de Gestão Financeira');

// URLs do sistema
define('BASE_URL', 'http://localhost/juros_simple_php');
define('ASSETS_URL', BASE_URL . '/assets');

// Configurações de diretórios
define('ROOT_DIR', dirname(__DIR__));
define('TEMPLATES_DIR', ROOT_DIR . '/templates');
define('PAGES_DIR', ROOT_DIR . '/pages');
define('UPLOADS_DIR', ROOT_DIR . '/uploads');

// Configurações de tema
define('DEFAULT_THEME', 'dark');
define('AVAILABLE_THEMES', ['light', 'dark', 'blue']);

// Configurações de data e hora
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'portuguese');

// Configurações de exibição de erros (desativar em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configurações PWA
define('PWA_NAME', 'Juros Simples');
define('PWA_SHORT_NAME', 'JSimples');
define('PWA_DESCRIPTION', 'Sistema de Gestão Financeira');
define('PWA_THEME_COLOR', '#7E57C2');
define('PWA_BACKGROUND_COLOR', '#1E1E2E');
define('PWA_DISPLAY', 'standalone');
define('PWA_START_URL', '/index.php');
define('PWA_ICONS', [
    [
        'src' => ASSETS_URL . '/img/icons/icon-72x72.png',
        'sizes' => '72x72',
        'type' => 'image/png'
    ],
    [
        'src' => ASSETS_URL . '/img/icons/icon-96x96.png',
        'sizes' => '96x96',
        'type' => 'image/png'
    ],
    [
        'src' => ASSETS_URL . '/img/icons/icon-128x128.png',
        'sizes' => '128x128',
        'type' => 'image/png'
    ],
    [
        'src' => ASSETS_URL . '/img/icons/icon-144x144.png',
        'sizes' => '144x144',
        'type' => 'image/png'
    ],
    [
        'src' => ASSETS_URL . '/img/icons/icon-152x152.png',
        'sizes' => '152x152',
        'type' => 'image/png'
    ],
    [
        'src' => ASSETS_URL . '/img/icons/icon-192x192.png',
        'sizes' => '192x192',
        'type' => 'image/png'
    ],
    [
        'src' => ASSETS_URL . '/img/icons/icon-384x384.png',
        'sizes' => '384x384',
        'type' => 'image/png'
    ],
    [
        'src' => ASSETS_URL . '/img/icons/icon-512x512.png',
        'sizes' => '512x512',
        'type' => 'image/png'
    ]
]);
?>