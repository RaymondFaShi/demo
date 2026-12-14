<?php
declare( strict_types = 1 );

use App\Middleware\AllowCorsDomainMiddleware;
use App\Middleware\TraceMiddleware;
use App\Middleware\ValidatorMiddleware;

return [
    'http' => [
        // session
        // \Hyperf\Session\Middleware\SessionMiddleware::class,

        // 跨域
        AllowCorsDomainMiddleware::class,

        // trace
        TraceMiddleware::class,

        // 验证器
        ValidatorMiddleware::class,
    ],
];
