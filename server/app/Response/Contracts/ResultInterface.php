<?php
declare( strict_types = 1 );
namespace App\Response\Contracts;

use App\DTO\ResultDTO;
use stdClass;

/**
 * 响应数据结构
 */
interface ResultInterface {
    /**
     * 成功
     */
    public function ok(): ResultDTO;

    /**
     * 失败
     */
    public function fail(): ResultDTO;
}