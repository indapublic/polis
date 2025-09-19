import { Theme } from "@radix-ui/themes";
import React from "react";
import ReactDOM from "react-dom/client";
import { createBrowserRouter, RouterProvider } from "react-router-dom";
import "../css/app.css";
import { QueryProvider } from "./containers";
import { Article, Articles } from "./features";

const router = createBrowserRouter([
    { path: "/", element: <Articles /> },
    { path: "/articles/:id", element: <Article /> },
]);

ReactDOM.createRoot(document.getElementById("app")!).render(
    <React.StrictMode>
        <QueryProvider>
            <Theme>
                <RouterProvider router={router} />
            </Theme>
        </QueryProvider>
    </React.StrictMode>
);
