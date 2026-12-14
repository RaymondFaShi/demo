<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Response\AppResponse;
use App\Response\Constants\SystemCode;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Container\ContainerInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Override;

/**
 * 重构核心中间件
 */
class CoreMiddleware extends \Hyperf\HttpServer\CoreMiddleware {
    /**
     * construct
     */
    public function __construct( ContainerInterface $container, string $serverName ) {
        return parent::__construct( $container, $serverName );
    }

    /** handler处理器 */
    #[Override] public function process( ServerRequestInterface $request, RequestHandlerInterface $handler ): ResponseInterface {
        // 获取响应
        $response = parent::process( $request, $handler);

        // 修改server报头
        $response = $response->withoutHeader( 'Server' );
        $response = $response->withHeader( 'Server', 'alpha' );

        // 响应
        return $response;
    }

    // /** 
    //  * 路由找不到
    //  */
    // #[Override] protected function handleNotFound( ServerRequestInterface $request ): ResponseInterface {
    //     // 响应
    //     // return AppResponse::error( SystemCode::DOCUMENT_NOT_FOUND );
    // }

    // /**
    //  * 方法非公有
    //  */
    // #[Override] protected function handleMethodNotAllowed( array $methods, ServerRequestInterface $request ): ResponseInterface {
    //     // 响应
    //     return AppResponse::error( SystemCode::DOCUMENT_NOT_FOUND );
    // }
}