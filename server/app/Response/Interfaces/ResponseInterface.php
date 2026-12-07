<?php
declare( strict_types = 1 );
namespace App\Response\Interfaces;

use App\Response\DTO\ErrorResultDTO;
use App\Response\DTO\FailResultDTO;
use App\Response\DTO\OkResultDTO;

/**
 * 响应数据结构
 */
interface ResponseInterface {
    /**
     * 设置数据
     * @param string $name 数据名
     * @param OkResultDTO|FailResultDTO $resultDto 返回数据dto
     */
    public function setData( string $name, OkResultDTO| FailResultDTO $resultDto ): static;

    /**
     * 添加错误
     * @param ErrorResultDTO $resultDto 返回数据dto
     */
    public function addError( ErrorResultDTO $resultDto ): static;

    /**
     * 构建扩展
     */
    public function buildExtensions(): array;

    /**
     * 构建response
     */
    public function build();
}