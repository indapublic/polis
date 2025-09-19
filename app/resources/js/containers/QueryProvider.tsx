import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import { PropsWithChildren, ReactElement } from "react";

const queryClient = new QueryClient();

/**
 * @param {PropsWithChildren} children
 *
 * @returns {ReactElement<PropsWithChildren>}
 */
export function QueryProvider({
    children,
}: PropsWithChildren): ReactElement<PropsWithChildren> {
    return (
        <QueryClientProvider client={queryClient}>
            {children}
        </QueryClientProvider>
    );
}
