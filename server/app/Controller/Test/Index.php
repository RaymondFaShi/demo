<?php
declare( strict_types = 1 );
namespace App\Controller\Test;

use App\Controller\AppController;
use App\Response\Constants\SystemCode;
use App\Response\Result\AppResult;

class Index extends AppController {

    public function Index() {
        $result1 = new AppResult;
        // $result1->setData( [ 'authCode' => 132 ] );
        // $result1->setReason( 'fuck' );

        $response = $this->response()
        ->setVersion( '1.0.1' )
        ->addError( $result1->error() );

        return $response->build();
    }
}