<?php
declare( strict_types = 1 );
namespace App\Response\Result;

use App\DTO\ResultDTO;
use App\Response\Interfaces\ResultInterface;
use BackedEnum;

abstract class BaseResult implements ResultInterface {
    
    /**
     * status 状态
     */
    protected string $status = '';

    /**
     * message 消息
     */
    protected string $message = '';
    
    /**
     * data 数据
     */
    protected array $data = [];

    /**
     * appendData 追加数据
     */
    protected array $appendData = [];
    
    /**
     * 设置状态
     * @param string $code 状态码
     * @param array $replace 语言替换
     */
    public function setStatus( BackedEnum| string $code, array $replace = [] ): static {
        // 设置状态码
        $this->status = $code;

        // 如果是enum
        if( $code instanceof BackedEnum ) {
            $this->message = $code->getMessage( $replace );
        }

        return $this;
    }

    /**
     * 设置消息
     * @param string $message 消息内容
     */
    public function setMessage( string $message ): static {
        // 设置消息
        $this->message = $message;

        return $this;
    }

    /**
     * 设置数据
     * @param array $data 数据
     */
    public function setData( array $data ): static {
        // 设置数据
        $this->data = $data;

        return $this;
    }

    /**
     * 设置追加数据
     * @param array $appendData 追加数据
     */
    public function setAppendData( array $appendData ): static {
        // 设置追加数据
        $this->appendData = $appendData;

        return $this;
    }

    // /**
    //  * 成功
    //  */
    // #[Override] public function ok(): ResultDTO {
    //     // status
    //     $status = $this->status !== ''? $this->status: '00000';

    //     // message 
        

    // }

    // /**
    //  * 失败
    //  */
    // #[Override] public function fail(): ResultDTO {
    //     // status
    //     $result[ 'status' ] = $this->status !== ''? $this->status: '00001';

    // }
}