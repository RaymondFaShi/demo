/**
 * server端测试工具
 */

// utils
import { devLog } from "@/utils/global";

// register全局注册
export async function register() {
    // 开发日志注册
    globalThis.devLog = devLog;
}