<?php
declare( strict_types = 1 );
namespace App\Log\Processor;

use App\Middleware\TraceMiddleware;
use Hyperf\Context\Context;
use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;

class TraceProcessor implements ProcessorInterface {

    public function __invoke( array|LogRecord $record ) {
        // requestId
        $record[ 'extra' ][] = Context::get( TraceMiddleware::REQUEST_ID_KEY );

        // 返回日志
        return $record;
    }
}