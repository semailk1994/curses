import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import api from '../../utils/api';

export default function Blog() {
    const [posts, setPosts] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get('/blog/posts').then(({ data }) => {
            setPosts(data.data || data);
            setLoading(false);
        }).catch(() => setLoading(false));
    }, []);

    if (loading) return <div className="flex justify-center py-12"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div></div>;

    return (
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 className="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-8">Bloq</h1>
            <div className="space-y-6">
                {posts.map((post) => (
                    <Link key={post.id} to={`/blog/${post.slug}`} className="card-hover block">
                        <h2 className="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">{post.title}</h2>
                        <p className="text-gray-600 dark:text-gray-400 mb-4">{post.excerpt}</p>
                        <div className="flex items-center text-sm text-gray-500">
                            <span>👤 {post.author?.name}</span>
                            <span className="mx-2">•</span>
                            <span>📅 {new Date(post.published_at).toLocaleDateString('az')}</span>
                            {post.tags && post.tags.map(tag => (
                                <span key={tag} className="ml-2 badge-primary">{tag}</span>
                            ))}
                        </div>
                    </Link>
                ))}
            </div>
        </div>
    );
}
