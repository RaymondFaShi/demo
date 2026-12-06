<?php
declare( strict_types = 1 );
namespace App\Controller;

use App\Controller\BaseController;
use App\Response\AppResponse;
use Hyperf\Di\Annotation\Inject;

abstract class AppController extends BaseController {

    /** app响应 */
    #[Inject] protected AppResponse $appResponse;
}