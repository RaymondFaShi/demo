<?php
declare( strict_types = 1 );
namespace App\Controller\Test;

use App\Annotation\Scene;
use App\Annotation\Validator;
use App\Controller\AppController;
use App\Validator\Test\IndexValidator;

#[Validator( IndexValidator::class )]
class Index extends AppController {

    #[Scene( 'index' )]
    public function Index() {
        $pass = bin2hex( random_bytes( 32 ) );
        devLog( $pass, mb_strlen( $pass ) );
        
    }
}