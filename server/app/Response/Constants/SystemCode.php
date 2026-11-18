<?php

declare(strict_types=1);

namespace App\Response\Constants;

use Hyperf\Constants\Annotation\Constants;
use Hyperf\Constants\Annotation\Message;
use Hyperf\Constants\EnumConstantsTrait;

#[Constants]
enum SystemCode: string {
    use EnumConstantsTrait;

    #[Message( "success" )]
    case SUCCESS = 'SYS10000';
}