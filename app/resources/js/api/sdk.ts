import { Article } from "../types";
import { ApiClient } from "./client";
import { Articles, Comment } from "./types";

export class ApiSdk {
    private readonly apiClient: ApiClient;

    constructor() {
        this.apiClient = new ApiClient("http://localhost:8000/api/v1", {
            headers: {},
        });
    }

    /**
     * @returns {Promise<Articles>}
     */
    getArticles = async (
        page: number = 1
    ): Promise<{
        data: Articles;
        links: {
            [key: string]: string;
        };
        meta: {
            current_page: number;
            from: number;
            last_page: number;
            links: {
                active: boolean;
                label: string;
                page: number;
                url: string;
            }[];
            path: string;
            per_page: number;
            to: number;
            total: number;
        };
    }> => {
        try {
            const params: Record<string, string | number | undefined> = {
                page,
                pageSize: 10,
            };

            const response = await this.apiClient.get("/articles", {
                params,
            });

            console.debug("API Response:", response);

            return response.data;
        } catch (error: any) {
            console.error(
                "Error fetching articles:",
                error.response?.data || error
            );

            throw error;
        }
    };

    /**
     * @param id
     * @returns
     */
    getArticle = async (id: number): Promise<Article> => {
        try {
            const response = await this.apiClient.get(`/articles/${id}`);

            console.debug("API Response:", response);

            return response.data.data;
        } catch (error: any) {
            console.error("Error fetching article:", error);

            throw error;
        }
    };

    createComment = async (
        id: number,
        data: Partial<Comment>
    ): Promise<Comment> => {
        try {
            const response = await this.apiClient.post(
                `/articles/${id}/comments`,
                data
            );

            return response.data.data;
        } catch (error: any) {
            console.error("Error creating comment:", error);

            throw error;
        }
    };
}
