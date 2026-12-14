<?php
declare( strict_types = 1 );

return [
    // 默认响应协议版本
    'defaultVersion' => '1.0',

    // 允许跨域域名列表
    'allowDomain' => [
        'http://localhost:9527',
    ],

    // 跨域缓存时间
    'allowCorsMaxAge' => 1800,

    // 允许排除在csrf token的资源列表
    'allowCsrfTokenExceptUri' => [
        
    ],
];