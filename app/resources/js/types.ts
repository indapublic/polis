export type Comment = {
    id: number;
    author: string | null;
    content: string;
    created_at: string | null;
};

export type Article = {
    id: number;
    title: string;
    body: string;
    created_at: string | null;
    comments?: Comment[];
    comments_count?: number;
    links?: {
        self: string;
        comments: string;
    };
};
