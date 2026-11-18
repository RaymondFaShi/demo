<?php
declare( strict_types = 1 );
namespace App\DTO;

/**
 * result dto
 */
final readonly class ResultDTO {
    
    /**
     * construct
     * @param string $status 
     */
    public function __construct(
        public string $status = '',
        public string $message = '',
        public array $data = [],
        public array $appendData = [],
    ) {}
}