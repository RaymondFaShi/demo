<?php
declare( strict_types = 1 );
namespace App\Response\Interfaces;

use App\Response\DTO\FailResultDTO;
use App\Response\DTO\OkResultDTO;

/**
 * 返回数据结构
 */
interface ResultInterface {
    /**
     * 成功
     */
    public function ok(): ResultDTOInterface;

    /**
     * 失败
     */
    public function fail(): ResultDTOInterface;

    /**
     * 错误
     */
    public function error(): ResultDTOInterface;
}