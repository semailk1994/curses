import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import api from '../../utils/api';

export default function BlogPost() {
    const { slug } = useParams();
    const [post, setPost] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get(`/blog/posts/${slug}`).then(({ data }) => {
            setPost(data);
            setLoading(false);
        }).catch(() => setLoading(false));
    }, [slug]);

    if (loading) return <div className="flex justify-center py-20"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div></div>;
    if (!post) return <div className="text-center py-20">Məqalə tapılmadı</div>;

    return (
        <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <Link to="/blog" className="text-sm text-indigo-600 hover:underline mb-4 inline-block">← Bloqa qayıt</Link>
            <h1 className="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">{post.title}</h1>
            <div className="flex items-center text-sm text-gray-500 mb-8">
                <span>👤 {post.author?.name}</span>
                <span className="mx-2">•</span>
                <span>📅 {new Date(post.published_at).toLocaleDateString('az')}</span>
                <span className="mx-2">•</span>
                <span>👁️ {post.views} baxış</span>
            </div>
            <div className="card">
                <div className="prose dark:prose-invert max-w-none">
                    {post.content?.split('\n').map((line, i) => {
                        if (!line.trim()) return <br key={i} />;
                        return <p key={i} className="mb-3 text-gray-700 dark:text-gray-300">{line}</p>;
                    })}
                </div>
            </div>
        </div>
    );
}
