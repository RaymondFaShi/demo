<?php
declare( strict_types = 1 );
namespace App\Response;

use App\Response\Interfaces\ResponseInterface;
use App\Response\Interfaces\ResultInterface;
use Psr\Http\Message\ResponseInterface as MessageResponseInterface;
use Override;

abstract class BaseResponse implements ResponseInterface {
    

    #[Override]
    public function success( ?ResultInterface $result = null, ?array $appendData = null ): MessageResponseInterface {
        
    }
}