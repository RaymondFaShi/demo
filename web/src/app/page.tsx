'use client'

// react
import React from "react";

// navigation
import { notFound } from "next/navigation";

// interface
export default function RootPage() {
    // construct
    React.useEffect( () => {
        notFound();
    } );

    // render
    return (
        <></>
    );
}