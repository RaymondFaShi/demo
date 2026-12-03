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
     * @param list<string, ResultInterface> $results 业务数据集合
     */
    public function success(
        ?array $results = null,
    ): MessageResponseInterface;

    /**
     * 失败
     * @param list<string, ResultInterface> $result 业务数据集合
     */
    public function error(
        ?array $result = null,
    ): MessageResponseInterface;
}