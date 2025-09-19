import { useQuery } from "@tanstack/react-query";
import { sdk } from "../../../api";
import { Article } from "../../../types";

type UseArticleParams = {
    id: number;
};

type UseArticleReturn = {
    article: Article | null;
    error: Error | null;
    isLoading: boolean;
    isRefetching: boolean;
    refetch: () => void;
};

export function useArticle({ id }: UseArticleParams): UseArticleReturn {
    const { data, error, isLoading, isRefetching, refetch } = useQuery({
        queryKey: ["article", id],
        queryFn: () => sdk.getArticle(id),
    });

    return {
        article: data ?? null,
        error,
        isLoading,
        isRefetching,
        refetch,
    };
}
