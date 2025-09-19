import { useInfiniteQuery } from "@tanstack/react-query";
import { useMemo } from "react";
import { sdk } from "../../../api";
import { Articles } from "../../../api/types";

type UseArticlesReturn = {
    articles: Articles;
    error: Error | null;
    isLoading: boolean;
    isRefetching: boolean;
    isFetchingNextPage: boolean;
    fetchNextPage: () => void;
    hasNextPage: boolean;
    refetch: () => void;
};

export function useArticles(): UseArticlesReturn {
    const {
        data,
        error,
        isLoading,
        isRefetching,
        isFetchingNextPage,
        fetchNextPage,
        hasNextPage,
        refetch,
    } = useInfiniteQuery({
        queryKey: ["articles"],
        queryFn: ({ queryKey, pageParam }) => {
            return sdk.getArticles(pageParam);
        },
        initialPageParam: 1,
        getNextPageParam: (lastPage, allPages) => {
            const resultsLoaded = allPages.reduce(
                (sum, p) => sum + p.data.length,
                0
            );
            if (
                lastPage.data.length === 0 ||
                resultsLoaded >= lastPage.meta.total
            ) {
                return undefined;
            }

            return allPages.length + 1;
        },
    });

    const articles = useMemo((): Articles => {
        return data?.pages.flatMap((page) => page.data) ?? [];
    }, [data]);

    return {
        articles,
        error,
        isLoading,
        isRefetching,
        isFetchingNextPage,
        fetchNextPage,
        hasNextPage,
        refetch,
    };
}
