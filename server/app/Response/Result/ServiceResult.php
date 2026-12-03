<?php
declare( strict_types = 1 );
namespace App\Response\Result;

use App\Response\Interfaces\ConstantInterface;
use Override;

class ServiceResult extends BaseResult {

    /**
     * 成功状态
     */
    protected bool $success = false;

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

    
}