<?php
declare( strict_types = 1 );
namespace App\Middleware;

use App\Annotation\Scene;
use App\Annotation\Validator;
use App\Response\AppResponse;
use App\Response\Constants\SystemCode;
use App\Response\Result\ServerResult;
use Hyperf\Di\Annotation\AnnotationCollector;
use Hyperf\HttpServer\Router\Dispatched;
use Hyperf\Validation\Contract\ValidatorFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * 请求验证器
 */
class ValidatorMiddleware implements MiddlewareInterface {

    /**
     * construct
     * @param ValidatorFactoryInterface $validationFactory 验证工厂
     */
    public function __construct( 
        private ValidatorFactoryInterface $validationFactory,
    ) {}

    /** handler */
    public function process( ServerRequestInterface $request, RequestHandlerInterface $handler ): ResponseInterface {

        // 获取当前请求属性
        $dispatched = $request->getAttribute( Dispatched::class );
        if( $dispatched && $dispatched->handler ) {
            $callback = $dispatched->handler->callback;
            
            // 获取 控制器 & 方法
            $controllerClassName = null;
            $methodName = null;
            if( is_string( $callback ) ) {  // 如果是字符串
                if( str_contains( $callback, '@' ) ) {
                    [ $controllerClassName, $methodName ] = explode( '@', $callback, 2 );
                }

                else if( str_contains( $callback, '::' ) ) {
                    [ $controllerClassName, $methodName ] = explode( '::', $callback, 2 );
                }
            }

            if( is_array( $callback ) && isset( $callback[ 0 ], $callback[ 1 ] ) ) {    // 如果是数组
                [ $controllerClassName, $methodName ] = $callback;
            }

            // 执行验证
            if( $controllerClassName && $methodName ) {

                // 获取 类注解& 方法注解
                $validatorAnnotation = AnnotationCollector::getClassAnnotation( // 验证器
                    $controllerClassName,
                    Validator::class
                );

                $sceneAnnotation = AnnotationCollector::getClassMethodAnnotation(   // 场景
                    $controllerClassName,
                    $methodName
                );

                // 如果有控制器注解
                if( $validatorAnnotation && class_exists( $validatorAnnotation->validatorClassName ) ) {
                    // 初始化验证器
                    $validator = new $validatorAnnotation->validatorClassName;

                    // 获取验证场景
                    $scene = $methodName;   // 场景默认取方法名
                    if( $sceneAnnotation && isset( $sceneAnnotation[ Scene::class ] ) ) {
                        $scene = $sceneAnnotation[ Scene::class ]->scene;
                    }

                    // 如果存在场景则执行验证
                    if( $validator->hasScene( $scene ) ) {
                        // 获取请求数据
                        $requestData = array_merge( $request->getQueryParams(), ( array ) $request->getParsedBody() );

                        // 获取验证规则
                        $rules = $validator->getSceneRules( $scene, $requestData );
                        
                        // 验证信息
                        $messages = $validator->messages();

                        // 执行验证
                        $validation = $this->validationFactory->make( $requestData, $rules, $messages );

                        // 验证结果
                        if( $validation->fails() ) {
                            return AppResponse::error( SystemCode::INVALID_DATA, $validation->errors()->all() );
                        }
                    }
                }
            }
        }

        // 响应
        $response = $handler->handle( $request );
        
        // next
        return $response;
    }
}