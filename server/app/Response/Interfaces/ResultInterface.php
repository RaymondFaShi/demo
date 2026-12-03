<?php
declare( strict_types = 1 );
namespace App\Response\Interfaces;

use App\DTO\FailResultDTO;
use App\DTO\OkResultDTO;

/**
 * 响应数据结构
 */
interface ResultInterface {
    /**
     * 成功
     */
    public function ok(): OkResultDTO;

    /**
     * 失败
     */
    public function fail(): FailResultDTO;
}