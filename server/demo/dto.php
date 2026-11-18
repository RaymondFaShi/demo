<?php
declare( strict_types = 1 );
namespace App\DTO;

/**
 * dto
 */
final readonly class DTO {
    
    /**
     * construct
     * @param string $test 
     */
    public function __construct(
        public string $test,
    ) {}
}