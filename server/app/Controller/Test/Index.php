<?php
declare( strict_types = 1 );
namespace App\Controller\Test;

use App\Controller\AppController;
use App\Response\Result\ServiceResult;

class Index extends AppController {
    public function Index() {
        $result = new ServiceResult;

        $a = [
            'data' => [
                'a' => 1
            ]
        ];

        $b = [
            'data' => [
                'b' => 2
            ]
        ];

        devLog( array_replace_recursive( $a, $b ) );

        return $this->appResponse->error();  
    }
}