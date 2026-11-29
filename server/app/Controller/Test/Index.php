<?php
declare( strict_types = 1 );
namespace App\Controller\Test;

use App\Response\Constants\SystemConstant;

class Index {
    public function Index() {
        $code = SystemConstant::SUCCESS->getMessage();

        devLog( $code );
    }
}