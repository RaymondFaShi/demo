<?php
declare( strict_types = 1 );
namespace App\Response\DTO;

use App\Response\Interfaces\ResultDTOInterface;
use Override;

/**
 * 错误result dto
 */
final readonly class ErrorResultDTO implements ResultDTOInterface {
    
    /**
     * construct
     * @param string $reason 原因代码
     * @param string $description 简单描述
     * @param array $metadata 元数据
     */
    public function __construct(
        public string $reason = '',
        public string $description = '',
        public array $metadata = [],
    ) {}

    /**
     * 是否成功
     */
    #[Override] public function isSuccess(): bool {
        return false;
    }
}