import { useFormik } from "formik";
import { ArrowLeft, Calendar, MessageCircle, User } from "lucide-react";
import { ReactElement } from "react";
import { useNavigate, useParams } from "react-router-dom";
import * as Yup from "yup";
import { sdk } from "../../../api";
import { useBoolean } from "../../../hooks";
import { useArticle } from "../hooks/useArticle";
import { formatDate, formatDateTime } from "./utils";

export function Article(): ReactElement {
    const { id } = useParams();
    const { article, error, isLoading, refetch } = useArticle({
        id: Number(id),
    });
    const submitting = useBoolean(false);

    const navigate = useNavigate();

    const formik = useFormik({
        initialValues: {
            author: "",
            content: "",
        },
        validationSchema: Yup.object({
            author: Yup.string().required("Не может быть пустым"),
            content: Yup.string().required("Не может быть пустым"),
        }),
        onSubmit: async (values): Promise<void> => {
            if (!article) return;

            try {
                submitting.setTrue();
                await sdk.createComment(article.id, {
                    author: values.author,
                    content: values.content,
                });
                formik.resetForm();
                refetch();
            } catch (error) {
                alert(error);
            } finally {
                submitting.setFalse();
            }
        },
    });

    if (isLoading) return <div>Loading…</div>;
    if (error) return <div>Error: {error.message}</div>;
    if (!article) return <div>Not found</div>;

    return (
        <div className="max-w-4xl mx-auto space-y-8">
            <button
                onClick={() => navigate(-1)}
                className="inline-flex items-center gap-2 text-green-600 hover:text-green-700 dark:text-green-400 dark:hover:text-green-300 transition-colors duration-200"
            >
                <ArrowLeft className="w-4 h-4" />
                Back to Articles
            </button>

            <article className="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                <div className="p-8">
                    <header className="mb-6">
                        <h1 className="text-3xl font-bold text-gray-900 dark:text-gray-100 text-balance leading-tight mb-4">
                            {article.title}
                        </h1>
                        <div className="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                            <div className="flex items-center gap-1">
                                <Calendar className="w-4 h-4" />
                                <span>{formatDate(article.created_at)}</span>
                            </div>

                            {article.comments?.length && (
                                <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                    <MessageCircle className="w-3 h-3" />
                                    <span>
                                        {article.comments?.length} comments
                                    </span>
                                </span>
                            )}
                        </div>
                    </header>

                    <div className="prose prose-gray dark:prose-invert max-w-none">
                        {article.body.split("\n\n").map((paragraph, index) => {
                            if (paragraph.startsWith("## ")) {
                                return (
                                    <h2
                                        key={index}
                                        className="text-xl font-bold text-gray-900 dark:text-gray-100 mt-8 mb-4"
                                    >
                                        {paragraph.replace("## ", "")}
                                    </h2>
                                );
                            }
                            if (
                                paragraph.startsWith("- **") ||
                                paragraph.startsWith("1. **")
                            ) {
                                const items = paragraph.split("\n");
                                return (
                                    <ul
                                        key={index}
                                        className="list-disc list-inside space-y-2 mb-6"
                                    >
                                        {items.map((item, itemIndex) => (
                                            <li
                                                key={itemIndex}
                                                className="text-gray-600 dark:text-gray-400 leading-relaxed"
                                            >
                                                {item
                                                    .replace(
                                                        /^[0-9]+\.\s|-\s/,
                                                        ""
                                                    )
                                                    .replace(
                                                        /\*\*(.*?)\*\*/g,
                                                        "<strong>$1</strong>"
                                                    )
                                                    .split("<strong>")
                                                    .map((part, partIndex) => {
                                                        if (
                                                            partIndex % 2 ===
                                                            1
                                                        ) {
                                                            const [bold, rest] =
                                                                part.split(
                                                                    "</strong>"
                                                                );
                                                            return (
                                                                <span
                                                                    key={
                                                                        partIndex
                                                                    }
                                                                >
                                                                    <strong className="font-semibold text-gray-900 dark:text-gray-100">
                                                                        {bold}
                                                                    </strong>
                                                                    {rest}
                                                                </span>
                                                            );
                                                        }
                                                        return part;
                                                    })}
                                            </li>
                                        ))}
                                    </ul>
                                );
                            }
                            return (
                                <p
                                    key={index}
                                    className="text-gray-600 dark:text-gray-400 leading-relaxed mb-6 text-pretty"
                                >
                                    {paragraph}
                                </p>
                            );
                        })}
                    </div>
                </div>
            </article>

            <section className="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                <div className="p-8">
                    <h2 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">
                        Comments ({article.comments?.length})
                    </h2>

                    <div className="space-y-6 mb-8">
                        {(article.comments || []).map((comment) => (
                            <div
                                key={comment.id}
                                className="border-b border-gray-200 dark:border-gray-700 pb-6 last:border-b-0 last:pb-0"
                            >
                                <div className="flex items-center gap-2 mb-3">
                                    <div className="w-8 h-8 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                                        <User className="w-4 h-4 text-green-600 dark:text-green-400" />
                                    </div>
                                    <div>
                                        <p className="font-medium text-gray-900 dark:text-gray-100">
                                            {comment.author}
                                        </p>
                                        {comment.created_at && (
                                            <p className="text-sm text-gray-500 dark:text-gray-400">
                                                {formatDateTime(
                                                    comment.created_at
                                                )}
                                            </p>
                                        )}
                                    </div>
                                </div>
                                <p className="text-gray-600 dark:text-gray-400 leading-relaxed ml-10">
                                    {comment.content}
                                </p>
                            </div>
                        ))}
                    </div>

                    <form onSubmit={() => {}} className="space-y-4">
                        <h3 className="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            Add a Comment
                        </h3>

                        <div>
                            <label
                                htmlFor="author"
                                className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Your Name
                            </label>
                            <input
                                type="text"
                                id="author"
                                name="author"
                                value={formik.values.author}
                                onChange={formik.handleChange}
                                className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-100 transition-colors duration-200"
                                placeholder="Enter your name"
                                required
                            />
                        </div>

                        <div>
                            <label
                                htmlFor="content"
                                className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Comment
                            </label>
                            <textarea
                                id="content"
                                name="content"
                                value={formik.values.content}
                                onChange={formik.handleChange}
                                rows={4}
                                className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-100 transition-colors duration-200 resize-none"
                                placeholder="Share your thoughts..."
                                required
                            />
                        </div>
                        <button
                            type="submit"
                            disabled={
                                submitting.isTrue ||
                                !formik.values.author.trim() ||
                                !formik.values.content.trim()
                            }
                            className="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 disabled:bg-green-400 text-white font-medium rounded-lg transition-colors duration-200 disabled:cursor-not-allowed"
                            onClick={() => formik.handleSubmit()}
                        >
                            {submitting.isTrue ? "Posting..." : "Post Comment"}
                        </button>
                    </form>
                </div>
            </section>
        </div>
    );
}
