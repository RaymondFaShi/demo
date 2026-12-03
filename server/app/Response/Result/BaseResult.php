<?php
declare( strict_types = 1 );
namespace App\Response\Result;

use App\Response\DTO\DataOkResultDTO;
use App\Response\DTO\FailResultDTO;
use App\Response\DTO\MessageOkResultDTO;
use App\Response\Interfaces\ResultDTOInterface;
use App\Response\Interfaces\ResultInterface;
use Override;

abstract class BaseResult implements ResultInterface {

    /**
     * 业务代码
     */
    protected string $code = '';

    /**
     * 业务消息
     */
    protected string $message = '';

    /**
     * 业务详情
     */
    protected array $details = [];

    /**
     * 业务数据
     */
    protected array $data = [];

    /**
     * 错误原因
     */
    protected string $reason = '';

    /**
     * 错误简短描述
     */
    protected string $description = '';

    /**
     * 错误元数据
     */
    protected array $metadata = [];
    
    /**
     * 设置code
     */
    protected function setCode( string $code ): void {
        $this->code = $code;
    }

    /**
     * 设置message
     */
    public function setMessage( string $message ): void {
        $this->message = $message;
    }

    /**
     * 设置details
     */
    public function setDetails( array $details ): void {
        $this->details = $details;
    }

    /**
     * 设置data
     */
    public function setData( array $data ): void {
        $this->data = $data;
    }

    /**
     * 设置reason
     */
    public function setReason( string $reason ): void {
        $this->reason = $reason;
    }

    /**
     * 设置description
     */
    public function setDescription( string $description ): void {
        $this->description = $description;
    }
    
    /**
     * 设置metadata
     */
    public function setMetadata( array $metadata ): void {
        $this->metadata = $metadata;
    }

    /**
     * 成功
     */
    #[Override] public function ok(): ResultDTOInterface {
        // 消息格式
        if( !empty( $this->code ) ) {
            return new MessageOkResultDTO(
                code: $this->code,
                message: $this->message,
                details: $this->details
            );
        }

        // 自定义格式
        else {
            return new DataOkResultDTO( data: $this->data );
        }
    }

    /**
     * 失败
     */
    #[Override] public function fail(): ResultDTOInterface {
        return new FailResultDTO(
            reason: $this->reason,
            description: $this->description,
            metadata: $this->metadata
        );
    }
}