import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import ReactMarkdown from 'react-markdown';
import api from '../../utils/api';

export default function LessonView() {
    const { slug } = useParams();
    const [lesson, setLesson] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get(`/lessons/${slug}`).then(({ data }) => {
            setLesson(data);
            setLoading(false);
        }).catch(() => setLoading(false));
    }, [slug]);

    const handleComplete = async () => {
        try {
            await api.post(`/lessons/${slug}/complete`);
            if (lesson.next) {
                window.location.href = `/lessons/${lesson.next.slug}`;
            }
        } catch (err) {}
    };

    if (loading) return <div className="flex justify-center py-20"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div></div>;
    if (!lesson) return <div className="text-center py-20">Dərs tapılmadı</div>;

    return (
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            {/* Breadcrumb */}
            <div className="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <Link to="/courses" className="hover:text-indigo-600">Kurslar</Link>
                <span>/</span>
                <Link to={`/courses/${lesson.course?.slug}`} className="hover:text-indigo-600">{lesson.course?.title}</Link>
                <span>/</span>
                <span className="text-gray-700 dark:text-gray-300">{lesson.title}</span>
            </div>

            {/* Video Player */}
            {lesson.video_url && (
                <div className="aspect-video bg-black rounded-xl mb-8 overflow-hidden">
                    <iframe
                        src={lesson.video_url.replace('watch?v=', 'embed/')}
                        className="w-full h-full"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowFullScreen
                    ></iframe>
                </div>
            )}

            {/* Content */}
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">{lesson.title}</h1>

            <div className="card mb-8">
                <div className="prose dark:prose-invert max-w-none">
                    <ReactMarkdown
                        components={{
                            code({ node, className, children, ...props }) {
                                const match = /language-(\w+)/.exec(className || '');
                                if (match) {
                                    return (
                                        <pre className="bg-gray-100 dark:bg-gray-900 rounded-lg p-4 overflow-x-auto my-4 text-sm">
                                            <code className={className} {...props}>
                                                {children}
                                            </code>
                                        </pre>
                                    );
                                }
                                return <code className="bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 rounded text-sm text-indigo-600 dark:text-indigo-400" {...props}>{children}</code>;
                            },
                            pre({ children }) {
                                return <div className="my-4">{children}</div>;
                            },
                            h2({ children }) {
                                return <h2 className="text-xl font-semibold mt-6 mb-3 text-gray-900 dark:text-gray-100">{children}</h2>;
                            },
                            h3({ children }) {
                                return <h3 className="text-lg font-semibold mt-4 mb-2 text-gray-900 dark:text-gray-100">{children}</h3>;
                            },
                            p({ children }) {
                                return <p className="text-gray-600 dark:text-gray-400 mb-3 leading-relaxed">{children}</p>;
                            },
                            ul({ children }) {
                                return <ul className="list-disc pl-5 mb-3 space-y-1 text-gray-600 dark:text-gray-400">{children}</ul>;
                            },
                            ol({ children }) {
                                return <ol className="list-decimal pl-5 mb-3 space-y-1 text-gray-600 dark:text-gray-400">{children}</ol>;
                            },
                            li({ children }) {
                                return <li className="text-gray-600 dark:text-gray-400">{children}</li>;
                            },
                            strong({ children }) {
                                return <strong className="font-semibold text-gray-900 dark:text-gray-100">{children}</strong>;
                            },
                            a({ href, children }) {
                                return <a href={href} className="text-indigo-600 dark:text-indigo-400 hover:underline" target="_blank" rel="noreferrer">{children}</a>;
                            },
                        }}
                    >
                        {lesson.content}
                    </ReactMarkdown>
                </div>
            </div>

            {/* Resources */}
            {lesson.resources?.length > 0 && (
                <div className="card mb-8">
                    <h3 className="font-semibold mb-3">Resurslar</h3>
                    <div className="space-y-2">
                        {lesson.resources.map((r) => (
                            <a key={r.id} href={r.path} className="flex items-center text-sm text-indigo-600 hover:underline">
                                📎 {r.title}
                            </a>
                        ))}
                    </div>
                </div>
            )}

            {/* Navigation */}
            <div className="flex items-center justify-between">
                <div>
                    {lesson.previous && (
                        <Link to={`/lessons/${lesson.previous.slug}`} className="btn-outline">
                            ← Əvvəlki dərs
                        </Link>
                    )}
                </div>
                <div className="flex space-x-3">
                    <button onClick={handleComplete} className="btn-primary">
                        {lesson.next ? 'Dərsi Tamamla və Davam Et →' : 'Dərsi Tamamla'}
                    </button>
                </div>
            </div>
        </div>
    );
}
