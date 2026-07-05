import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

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

    if (loading) return (
        <div className="flex justify-center py-20">
            <div className="w-12 h-12 border-2 border-matrix-green/30 border-t-matrix-green rounded-full animate-spin"></div>
        </div>
    );
    if (!post) return <div className="text-center py-20 text-matrix-green/60">MƏQALƏ TAPILMADI</div>;

    return (
        <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <Link to="/blog" className="text-sm text-matrix-green hover:neon-glow mb-4 inline-block font-bold">← BLOQA QAYIT</Link>
            <h1 className="text-3xl font-bold text-matrix-green mb-4">
                <GlitchText>{post.title}</GlitchText>
            </h1>
            <div className="flex items-center text-sm text-matrix-green/60 mb-8">
                <span>👤 {post.author?.name}</span>
                <span className="mx-2">•</span>
                <span>📅 {new Date(post.published_at).toLocaleDateString('az')}</span>
                <span className="mx-2">•</span>
                <span>👁️ {post.views} baxış</span>
            </div>
            <div className="card-matrix">
                <div className="text-matrix-green/80 leading-relaxed">
                    {post.content?.split('\n').map((line, i) => {
                        if (!line.trim()) return <br key={i} />;
                        return <p key={i} className="mb-3">{line}</p>;
                    })}
                </div>
            </div>
        </div>
    );
}
