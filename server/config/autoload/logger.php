<?php
declare( strict_types = 1 );

use App\Log\Processor\TraceProcessor;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Level;

return [
    'default' => 'unknow',
    'channels' => [
        // unknow
        'unknow' => [
            'handler' => [
                'class' => StreamHandler::class,
                'constructor' => [
                    'stream' => BASE_PATH . '/runtime/logs/unknow.log',
                    'level' => Level::Error,
                ],
            ],
            'formatter' => [
                'class' => LineFormatter::class,
                'constructor' => [
                    'format' => "[%datetime%] %message% %context% %extra%\n",
                    'dateFormat' => 'Y-m-d H:i:s',
                    'allowInlineLineBreaks' => true,
                ],
            ],
            'processors' => [
                [ 'class' => TraceProcessor::class ]
            ]
        ],

        // app
        'app' => [
            'handler' => [
                'class' => StreamHandler::class,
                'constructor' => [
                    'stream' => BASE_PATH . '/runtime/logs/app.log',
                    'level' => Level::Error,
                ],
            ],
            'formatter' => [
                'class' => LineFormatter::class,
                'constructor' => [
                    'format' => "[%datetime%] %message% %context% %extra%\n",
                    'dateFormat' => 'Y-m-d H:i:s',
                    'allowInlineLineBreaks' => true,
                ],
            ],
            'processors' => [
                [ 'class' => TraceProcessor::class ]
            ]
        ],

        // http not found
        'httpNotFound' => [
            'handler' => [
                'class' => StreamHandler::class,
                'constructor' => [
                    'stream' => BASE_PATH . '/runtime/logs/httpNotFound.log',
                    'level' => Level::Warning,
                ],
            ],
            'formatter' => [
                'class' => LineFormatter::class,
                'constructor' => [
                    'format' => "[%datetime%] %extra%\n",
                    'dateFormat' => 'Y-m-d H:i:s',
                    'allowInlineLineBreaks' => true,
                ],
            ],
            'processors' => [
                [ 'class' => TraceProcessor::class ]
            ]
        ],
    ],
];
