// nextjs
import type { Metadata } from "next";

// tailwindcss
import './globals.css';

// head
export const metadata: Metadata = {
    title: "React管理系统模板框架",
    description: "React+nextjs+redux管理系统通用模板框架",
};

// root layout
export default function RootLayout( { children }: LayoutProps<"/"> ) {
    return (
        <html lang="zh-CN">
            <body>
                {children}
            </body>
        </html>
    );
}