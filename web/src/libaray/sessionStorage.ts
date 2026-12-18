/**
 * sessionStorage 封装(client)
 * @Version 1.0.0
 */

// interface

class SessionStorage {
    /**
     * 是否客户端
     */
    private static get isClient(): boolean {
        return typeof window !== 'undefined' 
            && typeof window.sessionStorage !== 'undefined';
    }

    /**
     * 获取数据
     * @param sessionName session名
     */
    public static get( sessionName: string ): string| null {
        // 是否客户端
        if( !this.isClient ) return null;

        try {
            // 拉取数据
            const sessionValue = window.sessionStorage.getItem( sessionName );

            return sessionValue;
        }
        catch {
            return null;
        }
    }

    /**
     * 设置数据
     * @param sessionName session名
     * @param sessionValue session值
     */
    public static set( sessionName: string, sessionValue: string ): boolean {
        // 是否客户端
        if( !this.isClient ) return false;

        try {
            // 设置数据
            window.sessionStorage.setItem( sessionName, sessionValue );

            return true;
        }

        catch {
            return false;
        }
    }

    /**
     * 删除数据
     * @param sessionName session名
     */
    public static remove( sessionName: string ): boolean {
        // 是否客户端
        if( !this.isClient ) return false;

        try {
            // 删除数据
            window.sessionStorage.removeItem( sessionName );

            return true;
        }
        catch {
            return false;
        }
    }

    /**
     * 清空数据
     */
    public static clear(): boolean {
        // 是否客户端
        if( !this.isClient ) return false;

        try {
            // 删除数据
            window.sessionStorage.clear();

            return true;
        }
        catch {
            return false;
        }
    }
}

export default SessionStorage;