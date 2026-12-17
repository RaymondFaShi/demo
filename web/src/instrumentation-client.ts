/**
 * client端测试工具
 */

// utils
import { devLog } from "@/utils/global";

// 全局注册
if ( typeof window !== 'undefined' ) {
    // 开发日志注册
    window.devLog = devLog;
}