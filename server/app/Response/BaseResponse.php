<?php
declare( strict_types = 1 );
namespace App\Response;

use App\Response\DTO\ErrorResultDTO;
use App\Response\DTO\OkResultDTO;
use App\Response\DTO\FailResultDTO;
use App\Response\Interfaces\ResponseInterface;
use Override;

use function Hyperf\Support\env;

abstract class BaseResponse implements ResponseInterface {
    
    /**
     * data
     */
    private array $data = [];
    
    /**
     * errors
     * @var array<ErrorResultDTO>
     */
    private array $errors = [];

    #[Override] public function setData( string $name, OkResultDTO|FailResultDTO $resultDto ): static {
        $this->data[ $name ] = $resultDto;
        return $this;
    }

    #[Override] public function addError( ErrorResultDTO $resultDto ): static {
        $this->errors[] = $resultDto;
        return $this;
    }

    #[Override] public function buildExtensions(): array {
        return [];
    }

    #[Override] public function build() {
        // 获取响应数据
        $responseData = $this->generateResponseData();
        return $responseData;
    }

    /**
     * 生成响应数据
     */
    private function generateResponseData(): array {
        // 初始化响应数据
        $responseData = [];

        // 构建data
        if( !empty( $this->data ) ) {
            foreach ( $this->data as $name => $resultDto ) {
                // data数据
                $data = [];

                // ok
                if( $resultDto instanceof OkResultDTO ) {
                    if( !empty( $resultDto->data ) ) $data = $resultDto->data;
                }

                // fail
                if( $resultDto instanceof FailResultDTO ) {
                    // code
                    if( !empty( $resultDto->code ) ) $data[ 'code' ] = $resultDto->code;

                    // message
                    if( !empty( $resultDto->message ) ) $data[ 'message' ] = $resultDto->message;

                    // details
                    if( !empty( $resultDto->details ) ) $data[ 'details' ] = $resultDto->details;
                }

                if( !empty( $data ) ) {
                    if( !isset( $responseData[ 'data' ] ) ) {
                        $responseData[ 'data' ] = [];
                    }
                    $responseData[ 'data' ][ $name ] = $data;
                }
            }
        }

        // 构建error
        if( !empty( $this->errors ) ) {
            // 初始化errors
            $responseData[ 'errors' ] = [];

            // 获取当前domain
            $domain = env( 'APP_DOMAIN' );

            foreach ( $this->errors as $resultDto ) {
                // error数据
                $error = [];

                // reason
                $error[ 'reason' ] = $resultDto->reason;

                // domain
                if( $domain !== null ) $error[ 'domain' ] = $domain;

                // description
                if( !empty( $resultDto->description ) ) $error[ 'description' ] = $resultDto->description;

                // metadata
                if( !empty( $resultDto->metadata ) ) $error[ 'metadata' ] = $resultDto->metadata;

                $responseData[ 'errors' ][] = $error;
            }
        }

        // 构建extensions
        $extensions = $this->buildExtensions();
        if( !empty( $extensions ) ) {
            $responseData[ 'extensions' ] = $extensions;
        }

        // 返回响应数据
        return $responseData;
    }
}