<?php
declare( strict_types = 1 );
namespace App\Controller\Test;

use App\Response\Constants\SystemCode;
use Hyperf\Contract\TranslatorInterface;
use Hyperf\Di\Annotation\Inject;

class Index {
    public function Index() {
        devLog( SystemCode::SUCCESS->getMessage() );
    }
}