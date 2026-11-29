<?php
declare( strict_types = 1 );
namespace App\Response\Interfaces;

use Psr\Http\Message\ResponseInterface as MessageResponseInterface;

/**
 * 响应数据结构
 */
interface ResponseInterface {
    /**
     * 成功
     * @param ResultInterface $result 业务数据
     */
    public function success(
        ?ResultInterface $result = null,
    ): MessageResponseInterface;

    /**
     * 失败
     * @param ResultInterface $result 业务数据
     */
    public function error(
        ?ResultInterface $result = null,
    ): MessageResponseInterface;

}