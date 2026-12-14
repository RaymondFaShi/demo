<?php
declare( strict_types = 1 );
namespace App\Exception\Handler;

use App\Middleware\TraceMiddleware;
use App\Response\AppResponse;
use App\Response\Constants\SystemCode;
use DateTime;
use DateTimeZone;
use Hyperf\Context\Context;
use Hyperf\Context\RequestContext;
use Hyperf\Contract\StdoutLoggerInterface;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Hyperf\HttpMessage\Exception\NotFoundHttpException;
use Psr\Http\Message\ResponseInterface;
use Hyperf\Logger\LoggerFactory;
use Swow\Psr7\Message\ServerRequestPlusInterface;
use Throwable;

class HttpNotFoundHandler extends ExceptionHandler {
    /**
     * construct
     */
    public function __construct( 
        protected StdoutLoggerInterface $console, 
        protected LoggerFactory $logger,
    ) {}

    /**
     * http路由找不到
     */
    public function handle( Throwable $throwable, ResponseInterface $response ) {
        // 阻止冒泡
        $this->stopPropagation();

        // 获取当前请求
        $request = RequestContext::get();

        // 获取写入数据
        $uri = ( string ) $request->getUri();

        // 记录日志
        $logger = $this->logger->get( 'exception', 'httpNotFound' );
        $logger->warning( $uri );

        // 响应数据
        return AppResponse::error( SystemCode::DOCUMENT_NOT_FOUND );
    }

    /**
     * 验证
     */
    public function isValid( Throwable $throwable ): bool {
        return $throwable instanceof NotFoundHttpException;
    }
}