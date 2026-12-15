<?php
declare( strict_types = 1 );

use function Hyperf\Support\env;

return [
    // 允许排除在csrf token的资源列表
    'allowCsrfTokenExceptUri' => [
        
    ],

    // api登录
    'apiAuth' => [
        // 生命周期
        'lifetime' => 7 * 24 * 60 * 60, // 默认7天，0为不限制

        // 短语口令
        'passphrase' => env( 'API_AUTH_PASSPHRASE' ),

        // 存储前缀
        'loginKeyPrefix' => 'apiAuth:user',
    ],

    // session登录
    'sessionAuth' => [
        // 记住登录生命周期
        'rememberLifetime' => 7 * 24 * 60 * 60, // 记住登录，默认7天

        // 记住登录短语口令
        'passphrase' => env( 'SESSION_AUTH_REMEMBER_PASSPHRASE' ),   // 短语口令

        // 存储前缀
        'loginKeyPrefix' => 'sessionAuth:member',

        // 登录uri
        'redirectLoginUri' => '/user/login',    // 重定向登录地址
    ],

    // jwt登录
    'jwtAuth' => [
        // 密钥
        'secret' => env( 'JWT_AUTH_SECRET' ),

        // 签发人
        'iss' => env( 'APP_ID' ),

        // 接收人
        'aud' => '',

        // 加密方式
        'alg' => 'HS256',

        // 生命周期
        'lifetime' => 7 * 24 * 60 * 60, // 默认7天，0为不限制

        // 存储前缀
        'loginKeyPrefix' => 'jwtAuth:user',
    ],
];