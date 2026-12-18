/* router modules */
import dashboardRouter from './modules/dashboard';

/**
 * 静态路由
 */
const constantRoutes: Router.BaseRoute[] = [];

/** 异步路由 */
const asyncRoutes: Router.BaseRoute[] = [
    dashboardRouter,    // dashboard
    
];

// router
const router = [ ...constantRoutes, ...asyncRoutes ];

export default router;