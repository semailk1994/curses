import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

export default function Blog() {
    const [posts, setPosts] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get('/blog/posts').then(({ data }) => {
            setPosts(data.data || data);
            setLoading(false);
        }).catch(() => setLoading(false));
    }, []);

    if (loading) return (
        <div className="flex justify-center py-12">
            <div className="w-12 h-12 border-2 border-matrix-green/30 border-t-matrix-green rounded-full animate-spin"></div>
        </div>
    );

    return (
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 className="text-3xl font-bold text-matrix-green mb-8">
                <GlitchText>BLOQ</GlitchText>
            </h1>
            <div className="space-y-6">
                {posts.map((post, index) => (
                    <Link 
                        key={post.id} 
                        to={`/blog/${post.slug}`} 
                        className="card-matrix block group animate-matrix-fade-in"
                        style={{ animationDelay: `${index * 0.1}s` }}
                    >
                        <h2 className="text-xl font-bold text-matrix-green mb-2 group-hover:neon-glow transition-all">{post.title}</h2>
                        <p className="text-matrix-green/60 mb-4">{post.excerpt}</p>
                        <div className="flex items-center text-sm text-matrix-green/60">
                            <span>👤 {post.author?.name}</span>
                            <span className="mx-2">•</span>
                            <span>📅 {new Date(post.published_at).toLocaleDateString('az')}</span>
                            {post.tags && post.tags.map(tag => (
                                <span key={tag} className="ml-2 badge-matrix">{tag}</span>
                            ))}
                        </div>
                    </Link>
                ))}
            </div>
        </div>
    );
}
