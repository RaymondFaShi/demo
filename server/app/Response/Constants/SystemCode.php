<?php

declare(strict_types=1);

namespace App\Response\Constants;

use Hyperf\Constants\Annotation\Constants;
use Hyperf\Constants\Annotation\Message;
use Hyperf\Constants\EnumConstantsTrait;

#[Constants]
enum SystemCode: string {
    use EnumConstantsTrait;

    /** success */
    #[Message( "success" )]
    case SUCCESS = 'SYS10000';

    /** ducoment not found */
    #[Message( "ducoment not found" )]
    case DOCUMENT_NOT_FOUND = 'SYS10001';

    /** 500 error */
    #[Message( "internal server error" )]
    case INTERNAL_SERVER_ERROR = 'SYS10002';
    
    /** 错误的数据 */
    #[Message( "invalid data" )]
    case INVALID_DATA = 'SYS10003';

    /** 没有登录 */
    #[Message( "no login" )]
    case NO_LOGIN = 'SYS1004';

    /** 权限不足 */
    #[Message( "permission denied" )]
    case PERMISSION_DENIED = 'SYS10005';
}