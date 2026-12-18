'use client'

// react
import React from "react";

// interface
interface Props {
    error: Error;
    retry: () => void;
}

export default function RootErrorPage( props: Props ) {
    const { error, retry } = props;

    // 错误监听
    React.useEffect( () => {
        
    }, [ error, retry ] );


    return (
        <>internal server error</>
    );
}