<?php
declare( strict_types = 1 );
namespace App\DTO;

/**
 * result dto
 */
final readonly class OkResultDTO {
    
    /**
     * construct
     * @param string $code 代码
     * @param string $message 消息
     * @param array $details 详情集合
     * @param array $data 数据
     */
    public function __construct(
        public string $code = '',
        public string $message = '',
        public array $details = [],
        public array $data = [],
    ) {}
}