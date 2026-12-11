<?php
declare( strict_types = 1 );    // 严格模式

use App\Response\AppResponse;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Router\Router;

// default
Router::get( '/', [ \App\Controller\Index::class, 'index' ] );

/**
 * web路由
 */
// test
Router::addGroup( '/test', function() {
    Router::get( '', [ \App\Controller\Test\Index::class, 'index' ] );
} );