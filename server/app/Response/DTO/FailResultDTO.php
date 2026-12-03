<?php
declare( strict_types = 1 );
namespace App\DTO;

/**
 * result dto
 */
final readonly class FailResultDTO {
    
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
}