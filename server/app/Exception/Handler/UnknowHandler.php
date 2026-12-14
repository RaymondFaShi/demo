<?php
declare( strict_types = 1 );
namespace App\Exception\Handler;

use App\Response\AppResponse;
use App\Response\Constants\SystemCode;
use Hyperf\Contract\StdoutLoggerInterface;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Hyperf\Logger\LoggerFactory;
use Psr\Http\Message\ResponseInterface;
use Throwable;

use function Hyperf\Support\env;

class UnknowHandler extends ExceptionHandler {

    /**
     * construct
     */
    public function __construct( 
        protected StdoutLoggerInterface $console,
        protected LoggerFactory $logger,
    ) {}

    /**
     * 兜底ex
     */
    public function handle( Throwable $throwable, ResponseInterface $response ) {
        // 阻止冒泡
        $this->stopPropagation();

        // 错误信息
        $errorCode = $throwable->getCode();  // 错误代码
        $errorMessage = $throwable->getMessage();
        $errorFile = $throwable->getFile();
        $errorLine = $throwable->getLine();
        
        // 控制台信息
        if( env( 'APP_ENV', 'dev' ) ) {
            $this->console->error( sprintf( 
                '[ Code:%s ] [ Message:%s ] [ File:%s ] [ Line:%s ] [ Ex:%s ] [ Trace:%s ]', 
                $errorCode,  $errorMessage, $errorFile,  $errorLine, $throwable::class, $throwable->getTraceAsString(),
            ) );
        }

        // 记录日志
        $logger = $this->logger->get( 'exception', 'unknow' );
        $logger->error( $errorMessage, [ $errorCode, $errorFile, $errorLine ] );

        // 响应数据
        return AppResponse::error( SystemCode::INTERNAL_SERVER_ERROR );
    }

    /**
     * 验证
     */
    public function isValid( Throwable $throwable ): bool {
        return true;
    }
}