<?php
declare( strict_types = 1 );
namespace App\Response\Result;

use App\Response\Interfaces\ConstantInterface;
use Override;

class AppResult extends BaseResult {

    /**
     * 设置code
     */
    #[Override] public function setCode( string|ConstantInterface $code ): void {
        // 如果是constatnt
        if( $code instanceof ConstantInterface ) {
            // 设置code
            parent::setCode( $code->getCode() );

            // 设置message
            parent::setMessage( $code->getMessage() );
        }

        else {
            parent::setCode( $code );
        }
    }

    /**
     * 设置reason
     */
    #[Override] public function setReason( string|ConstantInterface $reason ): void {
        // 如果是constatnt
        if( $reason instanceof ConstantInterface ) {
            // 设置code
            parent::setReason( $reason->getCode() );

            // 设置message
            parent::setDescription( $reason->getMessage() );
        }

        else {
            parent::setReason( $reason );
        }
    }
}