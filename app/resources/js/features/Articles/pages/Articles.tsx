import { Calendar, Loader2, MessageCircle } from "lucide-react";
import { ReactElement } from "react";
import { Link } from "react-router-dom";
import { useArticles } from "../hooks";
import { formatDate, truncateText } from "./utils";

export function Articles(): ReactElement {
    const { articles, error, isLoading, fetchNextPage, hasNextPage } =
        useArticles();

    return (
        <main className="min-h-screen bg-background">
            <div className="container mx-auto px-4 py-8">
                <header className="mb-12 text-center">
                    <h1 className="text-4xl font-bold text-foreground mb-4 text-balance">
                        Последние статьи
                    </h1>
                    <p className="text-lg text-muted-foreground max-w-2xl mx-auto text-pretty">
                        Найдите информативные статьи, истории и мысли от нашего
                        сообщества писателей.
                    </p>
                </header>
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {articles.map((article) => (
                        <Link
                            key={article.id}
                            className="group cursor-pointer transition-all duration-200 hover:shadow-lg hover:-translate-y-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg min-h-[280px] flex flex-col"
                            to={`/articles/${article.id}`}
                        >
                            <div className="p-6 pb-3">
                                <h2 className="text-xl font-bold text-gray-900 dark:text-gray-100 group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors duration-200 text-balance leading-tight">
                                    {article.title}
                                </h2>
                            </div>

                            <div className="px-6 pb-6 flex-1 flex flex-col justify-between">
                                <div className="mb-4">
                                    <p className="text-gray-600 dark:text-gray-400 leading-relaxed text-pretty">
                                        {truncateText(article.body, 150)}
                                    </p>
                                </div>

                                <div className="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <div className="flex items-center gap-1">
                                        <Calendar className="w-4 h-4" />
                                        <span>
                                            {formatDate(article.created_at)}
                                        </span>
                                    </div>

                                    {article.comments_count && (
                                        <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                            <MessageCircle className="w-3 h-3" />
                                            <span>
                                                {article.comments_count}
                                            </span>
                                        </span>
                                    )}
                                </div>
                            </div>
                        </Link>
                    ))}
                </div>
            </div>

            {hasNextPage && (
                <div className="flex justify-center">
                    <button
                        onClick={fetchNextPage}
                        disabled={isLoading}
                        className="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 disabled:bg-green-400 text-white font-medium rounded-lg transition-colors duration-200 disabled:cursor-not-allowed"
                    >
                        {isLoading ? (
                            <>
                                <Loader2 className="w-4 h-4 animate-spin" />
                                Загрузка...
                            </>
                        ) : (
                            "Загрузить больше статей"
                        )}
                    </button>
                </div>
            )}

            {!hasNextPage && articles.length > 10 && (
                <div className="text-center text-gray-500 dark:text-gray-400">
                    <p>Вы достигли конца списка статей.</p>
                </div>
            )}
        </main>
    );
}
