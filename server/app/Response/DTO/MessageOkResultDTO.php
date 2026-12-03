<?php
declare( strict_types = 1 );
namespace App\Response\DTO;

use App\Response\Interfaces\ResultDTOInterface;
use Override;

/**
 * result dto
 */
final readonly class MessageOkResultDTO implements ResultDTOInterface {
    
    /**
     * construct
     * @param string $code 代码
     * @param string $message 消息
     * @param array $details 详情集合
     */
    public function __construct(
        public string $code = '',
        public string $message = '',
        public array $details = [],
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