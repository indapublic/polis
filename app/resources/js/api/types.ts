export type ArticleData = {
    id: number;
    title: string;
    body: string;
    created_at: string;
    comments: Comments;
    comments_count: number;
};

export type Articles = ArticleData[];

export type Comment = {
    id: number;
    article_id: number;
    author: string | null;
    content: string;
    created_at: string;
};

export type Comments = Comment[];
