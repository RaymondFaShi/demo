<?php
declare( strict_types = 1 );
namespace App\Controller\Test;

class Index {
    public function Index() {
        $a = [
            'errors' => [
                'a' => 1
            ]
        ];
        $b = [
            'errors' => [
                'b' => 1
            ]
        ];

        devLog( array_merge( $a, $b ) );
    }
}