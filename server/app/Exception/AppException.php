<?php
declare( strict_types = 1 );
namespace App\Exception;

use App\Response\Interfaces\ConstantInterface;
use Throwable;

/**
 * app异常处理类
 */
class AppException extends BaseException {
    /**
     * 用户错误码
     */
    protected readonly string $userCode;

    /**
     * 初始化异常
     * @param ConstantInterface $constant 错误信息
     */
    public function __construct( ConstantInterface $constant, ?array $replace = [], ?Throwable $previous = null ) {
        // 获取code
        $code = $constant->getCode();

        // 获取message
        $message = $constant->getMessage( $replace );

        // 父类初始化
        parent::__construct( $message, $code, $previous );
    }
}