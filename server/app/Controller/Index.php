<?php
declare( strict_types = 1 );
namespace App\Controller;

use App\Controller\BaseController;
use App\Response\AppResponse;
use DateTime;
use DateTimeZone;

class Index extends BaseController {

    public function __construct() {}

    public function Index() {
        // 初始化返回数据
        $data = [];

        // 定义时区
        $timezones = [
            'CN' => 'Asia/Shanghai',
            'KR' => 'Asia/Seoul',
            'JP' => 'Asia/Tokyo',
            'GB' => 'Europe/London',
            'FR' => 'Europe/Paris',
            'US' => 'America/New_York',
        ];

        // 获取时区时间
        foreach ( $timezones as $countryCode => $timezone ) {
            // 时间格式
            $dateFormat = 'Y-m-d H:i:s';

            // 时区时间
            $date = ( new DateTime( 'now', new DateTimeZone( $timezone ) ) )->format( 'Y-m-d H:i:s' );

            $data[ $countryCode ] = $date;
        }

        // 响应
        return AppResponse::ok( 'timezones', $data );
    }
}