<?php
declare( strict_types = 1 );
namespace App\Response\Interfaces;

/**
 * 返回dto结构
 */
interface ResultDTOInterface {
    
    /**
     * 是否成功
     */
    public function isOk(): bool;

    /**
     * 是否失败
     */
    public function isFail(): bool;
}