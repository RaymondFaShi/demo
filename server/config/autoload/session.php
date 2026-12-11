<?php
declare( strict_types = 1 );

use Hyperf\Session\Handler;

return [
    'handler' => Handler\FileHandler::class,
    'options' => [
        'connection' => 'default',
        'path' => BASE_PATH . '/runtime/session',
        'gc_maxlifetime' => 1200,
        'session_name' => 'vape_session',
        'domain' => null,
        'cookie_lifetime' => 24 * 60 * 60,
        'cookie_same_site' => 'lax',
    ],
];
