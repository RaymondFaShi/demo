<?php
declare( strict_types = 1 );
namespace App\Response;

use App\Response\Interfaces\ResponseInterface;
use App\Response\Interfaces\ResultInterface;
use Hyperf\Context\Context;
use Hyperf\HttpMessage\Stream\SwooleStream;
use Psr\Http\Message\ResponseInterface as MessageResponseInterface;
use Override;

abstract class BaseResponse implements ResponseInterface {

    /**
     * 强制报头
     */
    private array $forceHeaders = [
        'Content-Type' => 'application/json',   // 返回json格式
    ];
    
    /**
     * 自定义报头
     */
    public array $headers = [];

    #[Override] public function success( ?array $results = null ): MessageResponseInterface {
        // 初始化返回数据
        $responseData = [];

        // 构建返回数据
        
        // 响应
        return $this->json( $responseData );
    }

    #[Override] public function error( ?array $results = null ): MessageResponseInterface {
        // 初始化返回数据
        $responseData = [];

        // 构建返回数据
        if( $results ) {
            foreach ( $results as $moduleName => $result ) {
                $responseData = $this->buildResponseData( $result );
            }
        }

        devLog( $responseData );
        
        // 响应
        return $this->json( $responseData );
    }

    /**
     * json响应
     * @param array $data 数据
     */
    private function json( array $data ) {
        // 创建响应
        $response = $this->response();

        // header
        $headers = array_merge( $this->headers, $this->forceHeaders );
        foreach( $headers as $headerName => $headerValue ) $response = $response->withHeader( $headerName, $headerValue );

        // body
        $bodyStream = new SwooleStream( json_encode( $data, JSON_UNESCAPED_UNICODE ) );
        $response = $response->withBody( $bodyStream );

        // 返回响应
        return $response;
    }

    /**
     * 构建返回数据
     */
    private function buildResponseData( ResultInterface $result ): array {
        // 初始化返回数据
        $result = [];

        return $result;
    }

    /**
     * 获取当前请求 Response
     */
    final protected function response(): MessageResponseInterface {
        // 从上下文获取响应
        $response = Context::get( MessageResponseInterface::class );

        // 修改server报头
        $response = $response->withoutHeader( 'Server' );
        $response = $response->withHeader( 'Server', 'alpha' );

        // 返回响应
        return $response;
    }
}