<?php
declare( strict_types = 1 );
namespace App\Exception;

use Hyperf\Server\Exception\ServerException;
use Throwable;

/**
 * 未知异常处理类
 */
class UnknowException extends ServerException {
    /**
     * 初始化异常
     * @param string $message 错误信息
     */
    public function __construct( string $message, ?Throwable $previous = null ) {
        // 父类初始化
        parent::__construct( $message, 0, $previous );
    }
}