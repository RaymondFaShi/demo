<?php
declare( strict_types = 1 );
namespace App\Validator;

/**
 * 基础验证器
 */
abstract class BaseValidator implements ValidatorInterface {
    
    /** 验证规则 */
    abstract public function rules( array $allData ): array;

    /** 验证信息 */
    abstract public function messages(): array;

    /** 验证场景 */
    abstract public function scene(): array;

    /**
     * 是否存在场景
     * @param string $sceneName 场景名
     */
    public function hasScene( string $sceneName ) {
        return isset( $this->scene()[ $sceneName ] );
    }

    /**
     * 获取场景下验证规则集合
     * @param string $sceneName 场景名
     * @param array $rawData 原始数据
     */
    public function getSceneRules( string $sceneName, array $rawData ): ?array {
        // 如果场景存在
        if( $this->hasScene( $sceneName ) ) {
            // 获取场景规则名集合
            $sceneRuleNames = $this->scene()[ $sceneName ];

            // 获取全部验证规则
            $allRules = $this->rules( $rawData );

            // 符合的规则返回
            return array_filter( $allRules, function ( $key ) use ( $sceneRuleNames ) {
                return in_array( $key, $sceneRuleNames )? true: false;
            }, ARRAY_FILTER_USE_KEY );
        }

        return null;
    }
}