<?php
declare( strict_types = 1 );
namespace App\Middleware;

use App\Exception\UnknowException;
use App\Response\AppResponse;
use App\Response\Constants\SystemCode;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Hyperf\Context\Context;
use Psr\Http\Server\RequestHandlerInterface;
use Hyperf\Contract\ConfigInterface;
use Hyperf\Redis\Redis;

/**
 * api鉴权
 */
class ApiAuthMiddleware implements MiddlewareInterface {
    /** apiAuth配置信息 */
    private readonly array $apiAuthConfig;

    /** 加密算法 */
    private string $algorithm = 'aes-256-gcm';

    /**
     * construct
     * @param Redis $redis server响应
     */
    public function __construct(
        private Redis $redis,
        private ConfigInterface $config,
    ) {
        $this->apiAuthConfig = $config->get( 'custom.auth.apiAuth' );
    }

    /** handler */
    public function process( ServerRequestInterface $request, RequestHandlerInterface $handler ): ResponseInterface {
        // 获取报头bearToken
        $authorization = $request->getHeaderLine( 'Authorization' );
        if( !preg_match( '/^Bearer\s+(\S+)$/i', $authorization, $matches ) ) {
            return AppResponse::error( SystemCode::NO_LOGIN );
        }
        $authorization = $matches[ 1 ];

        // 短语口令
        $passphrase = base64_decode( $this->apiAuthConfig[ 'passphrase' ], true );
        if( !$passphrase ) return AppResponse::error( SystemCode::NO_LOGIN );

        // 解密bearToken
        try {
            // bearToken解密
            $bearToken = aesDecrypt( $this->algorithm, $authorization, $passphrase );

            // 解码数据
            $payload = json_decode( $bearToken, flags: JSON_THROW_ON_ERROR );
            if( $payload && !empty( $payload->sessionId ) && !empty( $payload->loginTime ) ) {
                // 获取数据
                $sessionId = $payload->sessionId;   // session id
                $loginTime = $payload->loginTime;   // 该token登录时间节点

                // 从redis拉取授权信息
                $authKey = $this->apiAuthConfig[ 'loginKeyPrefix' ]. ':'. $sessionId;
                $user = $this->redis->hGetAll( $authKey );
                
                // 如果没有用户登录信息说明登录失效
                if( !$user ) {
                    return AppResponse::error( SystemCode::NO_LOGIN );
                }

                // 单点登录
                // if( !$loginTime || !$user[ 'loginTime' ] || ( strtotime( $loginTime ) < strtotime( $user[ 'loginTime' ] ) ) ) {
                //     return AppResponse::error( SystemCode::NO_LOGIN );
                // }

                // userId加入到上下文
                Context::set( 'auth.userId', $user[ 'userId' ] );
            }
        }
        catch( \Throwable $ex ) {
            throw new UnknowException( $ex->getMessage() );
        }

        // next
        return $handler->handle( $request );
    }
}