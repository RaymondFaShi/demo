import type { NextConfig } from "next";

const nextConfig: NextConfig = {
    /* config options here */
    cacheComponents: true,
    partialPrefetching: true,
    turbopack: {
        rules: {
            "*.css": {
                loaders: [ "@tailwindcss/turbopack" ],
                as: "*.css",
            },
        },
    },

    // 严格模式
    reactStrictMode: false,
};

export default nextConfig;