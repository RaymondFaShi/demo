<?php
declare( strict_types = 1 );
namespace App\Response\Interfaces;

use App\DTO\ResultDTO;

/**
 * 响应数据结构
 */
interface ResultInterface {
    /**
     * 设置状态
     * @param string $code 状态码
     */
    public function setStatus( string $code ): static;

    /**
     * 设置消息
     * @param string $content 状态码
     */
    public function setMessage( string $content ): static;

    /**
     * 设置数据
     * @param array $data 状态码
     */
    public function setData( array $data ): static;

    /**
     * 设置追加数据
     * @param array $appendData 追加数据
     */
    public function setAppendData( array $appendData ): static;

    /**
     * 成功
     */
    public function ok(): ResultDTO;

    /**
     * 失败
     */
    public function fail(): ResultDTO;
}