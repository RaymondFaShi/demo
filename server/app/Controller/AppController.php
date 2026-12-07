<?php
declare( strict_types = 1 );
namespace App\Controller;

use App\Controller\BaseController;
use App\Response\AppResponse;
use function Hyperf\Support\make;

abstract class AppController extends BaseController {

    /**
     * response
     */
    public function response() {
        return make( AppResponse::class );
    }
}