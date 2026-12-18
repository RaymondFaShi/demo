// trace proxy

// next
import { NextRequest } from "next/server";

// 链式追踪key
const REQUEST_ID_KEY    = 'x-request-id';   // request id
const SESSION_ID_KEY    = 'x-session-id';  // session id
const CLIENT_ID_KEY     = 'x-client-id';  // client id

// interface
interface TraceResult {
    requestId: string| null;
    sessionId: string;
    clientId: string;
}

const traceProxy: Middleware.Proxy<TraceResult> = async ( request: NextRequest ) => {
    // 获取requestId
    const requestId = request.headers.get( CLIENT_ID_KEY );

    // 获取sessionId
    let sessionId = request.cookies.get( SESSION_ID_KEY )?.value;  // 从cookie获取sessionId
    if( !sessionId ) {
        sessionId = crypto.randomUUID();
    }

    // 获取clientId
    let clientId = request.headers.get( CLIENT_ID_KEY );    // 从报头获取clientId
    if( !clientId ) {   // 如果没有自行生成clientId
        clientId = crypto.randomUUID();
    }

    return {
        requestId,
        clientId,
        sessionId,
    };
};

export default traceProxy;
export {
    REQUEST_ID_KEY,
    SESSION_ID_KEY,
    CLIENT_ID_KEY,
}