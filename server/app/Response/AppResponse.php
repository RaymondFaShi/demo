<?php
declare( strict_types = 1 );
namespace App\Response;

use App\Response\Constants\SystemCode;
use App\Response\Interfaces\ConstantInterface;
use App\Response\Result\AppResult;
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

    /**
     * 设置版本
     * @param string $version 版本号
     */
    public function setVersion( string $version ): static {
        $this->version = $version;
        return $this;
    }

    /**
     * 单例成功
     * @param string $name 数据名
     * @param array $data 成功数据
     */
    public static function ok( string $name, array $data ) {
        // 创建app result
        $result = new AppResult;
        $result->setData( $data );

        // 返回响应
        return ( new static )->setData( $name, $result->ok() )->build();
    }

    /**
     * 单例失败
     * @param string $name 数据名
     * @param ConstantInterface $code 失败代码
     */
    public static function fail( string $name, ConstantInterface $code, ?array $details = null ): ResponseInterface {
        // 创建app result
        $result = new AppResult;
        $result->setCode( $code );

        // details
        if( $details !== null ) $result->setDetails( $details );

        // 返回响应
        return ( new static )->setData( $name, $result->fail() )->build();
    }

    /**
     * 单例错误
     * @param ConstantInterface $reason 错误原因
     */
    public static function error( ConstantInterface $reason, ?array $metadata = null ): ResponseInterface {
        // 创建app result
        $result = new AppResult;
        $result->setReason( $reason );

        // metadata
        if( $metadata !== null ) $result->setMetadata( $metadata );

        // 返回响应
        return ( new static )->addError( $result->error() )->build();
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

        // 修改报头server
        $response = $response->withoutHeader( 'Server' );
        $response = $response->withHeader( 'Server', 'alpha' );

        return $response;
    }
}