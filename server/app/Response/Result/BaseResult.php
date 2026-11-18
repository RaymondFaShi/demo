<?php
declare( strict_types = 1 );
namespace App\Response\Result;

use App\DTO\ResultDTO;
use App\Response\Contracts\ResultInterface;
use Illuminate\Support\Facades\Lang;
use Override;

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
     * @param string $languagePack 语言包
     */
    public function setStatus( string $code, ?string $languagePack = null, array $replace = [] ): static {
        // 设置状态码
        $this->status = $code;

        // 查看语言包
        if( $languagePack ) {
            // 语言key
            $languageKey = $languagePack. '.'. $code;

            // 寻找对应的message
            if( Lang::has( $languageKey ) ) {
                $this->message = trans( $languageKey, $replace );
            }
        }

        return $this;
    }

    /**
     * 设置消息
     * @param string $content 消息内容
     */
    public function setMessage( string $content ): static {
        $this->message = $content;

        return $this;
    }

    /**
     * 设置数据
     * @param array $data 数据
     */
    public function setData( array $data ): static {
        $this->data = $data;

        return $this;
    }

    /**
     * 设置追加数据
     * @param array $appendData 追加数据
     */
    public function setAppendData( array $appendData ): static {
        $this->appendData = $appendData;

        return $this;
    }

    /**
     * 成功
     */
    #[Override] public function ok(): ResultDTO {
        // status
        $this->status = $this->status !== ''? $this->status: '00000';

        // 返回
        return $this;
    }

    /**
     * 失败
     */
    #[Override] public function fail(): static {
        // status
        $result[ 'status' ] = $this->status !== ''? $this->status: '00001';

        // 返回
        return $this;
    }

    /**
     * 转换数组
     */
    #[Override] public function toArray(): array {
        // 初始化返回数据
        $result = $this->appendData;

        $result[ 'status' ] = $this->status;
        if( !empty( $this->message ) ) $result[ 'message' ] = $this->message;
        if( !empty( $this->data ) ) $result[ 'data' ] = $this->data;

        return $result;
    }

    public function __get( mixed $name ) {
        return $this->$name;
    }
}