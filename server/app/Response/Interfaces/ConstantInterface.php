<?php
declare( strict_types = 1 );
namespace App\Response\Interfaces;

use Psr\Http\Message\ResponseInterface as MessageResponseInterface;

/**
 * 响应数据结构
 */
interface ConstantInterface {
    /**
     * 获取代码
     */
    public function getCode(): string;

    /**
     * 获取消息
     * @param array $replace 替换数据
     */
    public function getMessage( array $replace = [] ): string;
}