<?php
declare( strict_types = 1 );
namespace App\Response\DTO;

use App\Response\Interfaces\ResultDTOInterface;
use Override;

/**
 * 成功result data
 */
final readonly class OkResultDTO implements ResultDTOInterface {
    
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
    #[Override] public function isSuccess(): bool {
        return true;
    }
}