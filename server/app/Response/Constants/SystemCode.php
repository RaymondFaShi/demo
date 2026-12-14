<?php
declare( strict_types = 1 );
namespace App\Response\Constants;

use App\Response\Interfaces\ConstantInterface;
use Override;

enum SystemCode: string implements ConstantInterface {
    /** success */
    case SUCCESS = 'success';

    /** ducoment not found */
    case DOCUMENT_NOT_FOUND = 'ducoment not found';

    /** 500 error */
    case INTERNAL_SERVER_ERROR = 'internal server error';

    /** 错误的数据 */
    case INVALID_DATA = 'invalid data';

    /** 没有登录 */
    case NO_LOGIN = 'no login';

    /** 权限不足 */
    case PERMISSION_DENIED = 'permission denied';

    /** csrfToken不匹配 */
    case CSRFTOKEN_MISMATCH = 'csrf token mismatch';

    #[Override]
    public function getCode(): string {
        return $this->name;
    }

    #[Override]
    public function getMessage( array $replace = [] ): string {
        return $this->value;
    }
}