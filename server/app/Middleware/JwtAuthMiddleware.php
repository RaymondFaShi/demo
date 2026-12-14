<?php
declare( strict_types = 1 );
namespace App\Middleware;

use App\Response\AppResponse;
use App\Response\Constants\SystemCode;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Hyperf\Context\Context;
use Psr\Http\Server\RequestHandlerInterface;
use Hyperf\Contract\ConfigInterface;
use Hyperf\Redis\Redis;

/**
 * jwt鉴权
 */
class JwtAuthMiddleware implements MiddlewareInterface {
    /** jwt配置信息 */
    private readonly array $jwtConfig;

    /**
     * construct
     * @param Redis $redis redis句柄
     * @param ConfigInterface $config 配置
     */
    public function __construct(
        private Redis $redis,
        private ConfigInterface $config,
    ) {
        $this->jwtConfig = $config->get( 'custom.jwt', [] );
    }

    /** handler */
    public function process( ServerRequestInterface $request, RequestHandlerInterface $handler ): ResponseInterface {
        // 获取报头beartToken
        $authorization = substr( $request->getHeaderLine( 'Authorization' ), 7 );
        if( !$authorization ) {
            return AppResponse::error( SystemCode::NO_LOGIN );
        }

        // 验证token
        try {
            // 生成密钥key
            $secretKey = new Key( $this->jwtConfig[ 'secret' ], $this->jwtConfig[ 'alg' ] );

            // 解密jwt
            $payload = JWT::decode( $authorization, $secretKey );

            // 获取数据
            // $sessionId = $payload->jti; // jwt标识
            $userId = $payload->sub; // userId

            // 从redis拉取授权信息
            $authKey = 'jwtAuth:user:'. $userId;
            $user = $this->redis->hGetAll( $authKey );

            // 如果没有用户登录信息说明登录失效
            if( !$user ) {
                return AppResponse::error( SystemCode::NO_LOGIN );
            }

            // 单点登录
            // if( !$sessionId || !$user->sessionId || ( $sessionId !== $user[ 'sessionId' ] ) ) {
            //     return $this->response->error( SystemCode::NO_LOGIN );
            // }

            // userId加入到上下文
            Context::set( 'userId', $user[ 'userId' ] );
        }

        catch ( \Throwable $ex ) {
            return AppResponse::error( SystemCode::NO_LOGIN );
        }

        // next
        return $handler->handle( $request );
    }
}