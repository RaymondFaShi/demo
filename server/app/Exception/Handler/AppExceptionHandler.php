<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */

namespace App\Exception\Handler;

use App\Response\AppResponse;
use Hyperf\Contract\StdoutLoggerInterface;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

use function Hyperf\Support\env;

class AppExceptionHandler extends ExceptionHandler
{
    // public function __construct(protected StdoutLoggerInterface $logger) {}

    /**
     * construct
     */
    public function __construct( 
        protected StdoutLoggerInterface $console,
        protected LoggerInterface $logger,
        protected AppResponse $response 
    ) {}

    /**
     * app ex
     */
    public function handle( Throwable $throwable, ResponseInterface $response ) {
        devLog( 456 );
        // 阻止冒泡
        $this->stopPropagation();

        // 控制台信息
        $this->console->error( sprintf( '[ Code:%s ] [ Message:%s ] [ File:%s ] [ Line:%s ] [ Ex:%s ]', $throwable->getCode(), $throwable->getMessage(), $throwable->getLine(), $throwable->getFile(), $throwable::class ) );

        // dev追加trace
        if( env( 'APP_ENV', 'dev' ) ) {
            $this->console->error( $throwable->getTraceAsString() );
        }

        // 记录日志
        $this->logger->error( sprintf( 
            '[%s] %s[%s, %s]',
            $throwable->getMessage(),
            $throwable->getFile(),
            $throwable->getCode(),
            $throwable->getLine(), 
        ) );

        // 响应
        $this->response->error();
    }

    /**
     * 兜底
     */
    public function isValid( Throwable $throwable ): bool {
        return true;
    }
}
