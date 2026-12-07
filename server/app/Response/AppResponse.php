<?php
declare( strict_types = 1 );
namespace App\Response;

use Psr\Http\Message\ResponseInterface;
use Hyperf\Context\Context;
use Hyperf\HttpMessage\Stream\SwooleStream;
use function Hyperf\Config\config;
use function Hyperf\Support\env;
use Override;

class AppResponse extends BaseResponse {

    /**
     * version
     */
    private string $version = '';

    /**
     * header 强制报头
     */
    private array $forceHeaders = [ // 强制报头
        'Content-Type' => 'application/json',   // 返回json格式
    ];

    /**
     * header 自定义报头
     */
    public array $customHeaders = [];

    #[Override] public function buildExtensions(): array {
        // 初始化扩展信息
        $extensions = [];

        // 获取应用id
        $appId = env( 'APP_ID' );
        $extensions[ 'application' ] = $appId;

        // 获取版本
        $version = $this->version;
        if( empty( $version ) ) {
            $version = config( 'custom.response.defaultVersion' );
        }
        $extensions[ 'version' ] = $version;

        return $extensions;
    }

    #[Override] public function build(): ResponseInterface {
        // 获取response data
        $responseData = parent::build();

        // 返回json
        return $this->json( $responseData );
    }

    public function setVersion( string $version ): static {
        $this->version = $version;
        return $this;
    }

    /**
     * 返回json数据
     */
    private function json( array $data ): ResponseInterface {
        // 创建响应
        $response = $this->response();

        // header
        $headers = array_merge( $this->customHeaders, $this->forceHeaders );
        foreach( $headers as $headerName => $headerValue ) $response = $response->withHeader( $headerName, $headerValue );

        // body
        $bodyStream = new SwooleStream( json_encode( $data, JSON_UNESCAPED_UNICODE ) );
        $response = $response->withBody( $bodyStream );

        return $response;
    }

    /**
     * 获取当前请求 Response
     */
    private function response(): ResponseInterface {
        // 创建响应
        $response = Context::get( ResponseInterface::class );

        // 修改server报头
        $response = $response->withoutHeader( 'Server' );
        $response = $response->withHeader( 'Server', 'alpha' );

        return $response;
    }
}