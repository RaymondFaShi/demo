<?php
declare( strict_types = 1 );
namespace App\Response\DTO;

use App\Response\Interfaces\ResultDTOInterface;
use Override;

/**
 * result dto
 */
final readonly class DataOkResultDTO implements ResultDTOInterface {
    
    /**
     * construct
     * @param array $data 数据
     */
    public function __construct(
        public array $data = [],
    ) {}

    /**
     * 是否成功
     */
    #[Override] public function isOk(): bool {
        return true;
    }

    /**
     * 是否成功
     */
    #[Override] public function isFail(): bool {
        return false;
    }
}