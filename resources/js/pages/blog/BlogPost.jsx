import React, { useEffect, useState, useMemo } from 'react';
import { useParams, Link } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useTheme } from '../../context/ThemeContext';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

const BLOG_IMAGES = [
    'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1200&q=80',
    'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=1200&q=80',
    'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=1200&q=80',
    'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&q=80',
    'https://images.unsplash.com/photo-1550439062-609e1531270e?w=1200&q=80',
    'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=1200&q=80',
];

const CATEGORIES = {
    javascript: { label: { az: 'JavaScript', ru: 'JavaScript', en: 'JavaScript' }, icon: '⚡' },
    python: { label: { az: 'Python', ru: 'Python', en: 'Python' }, icon: '🐍' },
    php: { label: { az: 'PHP', ru: 'PHP', en: 'PHP' }, icon: '🐘' },
    laravel: { label: { az: 'Laravel', ru: 'Laravel', en: 'Laravel' }, icon: '🎯' },
    react: { label: { az: 'React', ru: 'React', en: 'React' }, icon: '⚛️' },
    career: { label: { az: 'Karyera', ru: 'Карьера', en: 'Career' }, icon: '🚀' },
    tips: { label: { az: 'Məsləhətlər', ru: 'Советы', en: 'Tips' }, icon: '💡' },
};

function estimateReadingTime(content) {
    if (!content) return 3;
    const words = content.split(/\s+/).length;
    return Math.max(1, Math.ceil(words / 200));
}

function parseTags(tags) {
    if (Array.isArray(tags)) return tags;
    if (typeof tags === 'string') {
        try { return JSON.parse(tags); } catch { return []; }
    }
    return [];
}

function getPostImage(post, index) {
    if (post.featured_image) return post.featured_image;
    return BLOG_IMAGES[index % BLOG_IMAGES.length];
}

function extractHeadings(content) {
    if (!content) return [];
    const lines = content.split('\n');
    const headings = [];
    lines.forEach((line, i) => {
        const trimmed = line.trim();
        if (trimmed.startsWith('## ') || trimmed.startsWith('### ')) {
            const level = trimmed.startsWith('## ') ? 2 : 3;
            const text = trimmed.replace(/^#{2,3}\s+/, '');
            const id = text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
            headings.push({ level, text, id, lineIndex: i });
        }
    });
    return headings;
}

function renderContent(content, isMatrix) {
    if (!content) return null;

    const lines = content.split('\n');
    const elements = [];
    let inCodeBlock = false;
    let codeLines = [];
    let codeLanguage = '';
    let key = 0;

    lines.forEach((line) => {
        if (line.trim().startsWith('```')) {
            if (inCodeBlock) {
                elements.push(
                    <div key={key++} className={`my-6 ${isMatrix ? 'border border-matrix-green/20' : 'border border-[var(--border-color)] rounded-xl'} overflow-hidden`}>
                        <div className={`flex items-center justify-between px-4 py-2 ${isMatrix ? 'bg-matrix-green/5 border-b border-matrix-green/20' : 'bg-[var(--bg-tertiary)] border-b border-[var(--border-color)]'}`}>
                            <div className="flex items-center gap-2">
                                <div className="flex gap-1.5">
                                    <div className="w-3 h-3 rounded-full bg-cyber-pink"></div>
                                    <div className="w-3 h-3 rounded-full bg-warning"></div>
                                    <div className="w-3 h-3 rounded-full bg-matrix-green"></div>
                                </div>
                                {codeLanguage && (
                                    <span className={`text-xs font-bold uppercase tracking-wider ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>
                                        {codeLanguage}
                                    </span>
                                )}
                            </div>
                        </div>
                        <pre className={`p-4 overflow-x-auto text-sm leading-relaxed ${isMatrix ? 'bg-matrix-darker/80 text-matrix-green' : 'bg-[var(--bg-tertiary)] text-[var(--text-primary)]'}`}>
                            <code>{codeLines.join('\n')}</code>
                        </pre>
                    </div>
                );
                codeLines = [];
                codeLanguage = '';
                inCodeBlock = false;
            } else {
                inCodeBlock = true;
                codeLanguage = line.trim().replace('```', '').trim();
            }
            return;
        }

        if (inCodeBlock) {
            codeLines.push(line);
            return;
        }

        const trimmed = line.trim();
        if (!trimmed) {
            elements.push(<div key={key++} className="h-3"></div>);
            return;
        }

        if (trimmed.startsWith('## ')) {
            const text = trimmed.replace(/^##\s+/, '');
            const id = text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
            elements.push(
                <h2 key={key++} id={id} className={`text-2xl font-bold mt-10 mb-4 scroll-mt-24 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                    {text}
                </h2>
            );
        } else if (trimmed.startsWith('### ')) {
            const text = trimmed.replace(/^###\s+/, '');
            const id = text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
            elements.push(
                <h3 key={key++} id={id} className={`text-xl font-bold mt-8 mb-3 scroll-mt-24 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                    {text}
                </h3>
            );
        } else if (trimmed.startsWith('- ') || trimmed.startsWith('* ')) {
            const text = trimmed.replace(/^[-*]\s+/, '');
            elements.push(
                <div key={key++} className={`flex items-start gap-3 mb-2 ml-4 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>
                    <span className={`mt-2 w-1.5 h-1.5 flex-shrink-0 ${isMatrix ? 'bg-matrix-green' : 'bg-[var(--accent)]'} rounded-full`}></span>
                    <span className="leading-relaxed">{text}</span>
                </div>
            );
        } else if (/^\d+\.\s/.test(trimmed)) {
            const match = trimmed.match(/^(\d+)\.\s+(.*)/);
            if (match) {
                elements.push(
                    <div key={key++} className={`flex items-start gap-3 mb-2 ml-4 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>
                        <span className={`flex-shrink-0 w-6 h-6 flex items-center justify-center text-xs font-bold mt-0.5 ${isMatrix ? 'border border-matrix-green/40 text-matrix-green bg-matrix-green/5' : 'bg-[var(--accent-light)] text-[var(--accent)] rounded-full'}`}>
                            {match[1]}
                        </span>
                        <span className="leading-relaxed">{match[2]}</span>
                    </div>
                );
            }
        } else if (trimmed.startsWith('> ')) {
            const text = trimmed.replace(/^>\s+/, '');
            elements.push(
                <div key={key++} className={`my-4 px-5 py-4 border-l-4 ${isMatrix ? 'border-matrix-green bg-matrix-green/5 text-matrix-green/80' : 'border-[var(--accent)] bg-[var(--accent-light)] text-[var(--text-secondary)]'}`}>
                    {text}
                </div>
            );
        } else {
            elements.push(
                <p key={key++} className={`mb-4 leading-relaxed ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>
                    {trimmed}
                </p>
            );
        }
    });

    if (inCodeBlock && codeLines.length > 0) {
        elements.push(
            <pre key={key++} className={`my-6 p-4 overflow-x-auto text-sm ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/80 text-matrix-green' : 'border border-[var(--border-color)] bg-[var(--bg-tertiary)] text-[var(--text-primary)] rounded-xl'}`}>
                <code>{codeLines.join('\n')}</code>
            </pre>
        );
    }

    return elements;
}

export default function BlogPost() {
    const { slug } = useParams();
    const [post, setPost] = useState(null);
    const [loading, setLoading] = useState(true);
    const [allPosts, setAllPosts] = useState([]);
    const { t, i18n } = useTranslation();
    const { isMatrix } = useTheme();
    const lang = i18n.language || 'az';

    useEffect(() => {
        setLoading(true);
        Promise.all([
            api.get(`/blog/posts/${slug}`),
            api.get('/blog/posts')
        ]).then(([postRes, postsRes]) => {
            const postData = { ...postRes.data, tags: parseTags(postRes.data.tags) };
            setPost(postData);
            const posts = (postsRes.data.data || postsRes.data).map(p => ({ ...p, tags: parseTags(p.tags) }));
            setAllPosts(posts.filter(p => p.slug !== slug));
            setLoading(false);
        }).catch(() => setLoading(false));
    }, [slug]);

    const headings = useMemo(() => {
        if (!post?.content) return [];
        return extractHeadings(post.content);
    }, [post]);

    const relatedPosts = useMemo(() => {
        return allPosts.slice(0, 3);
    }, [allPosts]);

    const readTime = useMemo(() => {
        return estimateReadingTime(post?.content);
    }, [post]);

    const shareUrl = typeof window !== 'undefined' ? window.location.href : '';
    const shareTitle = post?.title || '';

    if (loading) {
        return (
            <div className="flex flex-col items-center justify-center py-32">
                <div className="relative">
                    <div className="w-16 h-16 border-2 border-matrix-green/20 border-t-matrix-green rounded-full animate-spin"></div>
                    <div className="absolute inset-0 w-16 h-16 border-2 border-neon-blue/20 border-b-neon-blue rounded-full animate-spin" style={{ animationDirection: 'reverse', animationDuration: '1.5s' }}></div>
                </div>
                <p className="mt-4 text-matrix-green/60 font-mono text-sm animate-pulse">{'>'} Loading article...</p>
            </div>
        );
    }

    if (!post) {
        return (
            <div className="text-center py-20 max-w-4xl mx-auto px-4">
                <div className="text-6xl mb-4">📭</div>
                <h2 className={`text-2xl font-bold mb-4 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{t('blog.notFound')}</h2>
                <p className={`mb-8 ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-secondary)]'}`}>{t('blog.notFoundDesc')}</p>
                <Link to="/blog" className="btn-matrix text-sm">
                    {t('blog.back')}
                </Link>
            </div>
        );
    }

    const postImage = getPostImage(post, 0);

    return (
        <div className={`min-h-screen ${isMatrix ? 'matrix-grid' : ''}`}>
            {/* Hero */}
            <section className={`relative overflow-hidden ${isMatrix ? 'bg-matrix-darker' : 'bg-gradient-to-br from-indigo-900 via-purple-900 to-cyan-900'}`}>
                {isMatrix && (
                    <>
                        <div className="absolute inset-0 opacity-10">
                            <div className="absolute inset-0" style={{
                                backgroundImage: 'radial-gradient(circle at 25% 25%, rgba(0,255,65,0.15) 1px, transparent 1px)',
                                backgroundSize: '24px 24px'
                            }}></div>
                        </div>
                        <div className="absolute top-0 right-0 w-[500px] h-[500px] bg-matrix-green/5 rounded-full mix-blend-screen filter blur-[120px]"></div>
                    </>
                )}

                <div className="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
                    {/* Back link */}
                    <Link
                        to="/blog"
                        className={`inline-flex items-center gap-2 mb-8 text-sm font-semibold transition-all group ${
                            isMatrix
                                ? 'text-matrix-green/60 hover:text-matrix-green hover:gap-3'
                                : 'text-white/60 hover:text-white hover:gap-3'
                        }`}
                    >
                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                        </svg>
                        {t('blog.backToList')}
                    </Link>

                    {/* Tags */}
                    <div className="flex flex-wrap items-center gap-2 mb-6">
                        {post.tags && post.tags.map(tag => (
                            <span key={tag} className={`inline-flex items-center gap-1 px-3 py-1 text-xs font-bold uppercase tracking-wider ${
                                isMatrix
                                    ? 'border border-matrix-green/40 text-matrix-green bg-matrix-green/5'
                                    : 'bg-white/10 text-white/80 rounded-full backdrop-blur-sm'
                            }`}>
                                #{tag}
                            </span>
                        ))}
                    </div>

                    {/* Title */}
                    <h1 className={`text-3xl md:text-5xl font-bold mb-6 leading-tight ${isMatrix ? 'text-matrix-green' : 'text-white'}`}>
                        {isMatrix ? <GlitchText tag="span">{post.title}</GlitchText> : post.title}
                    </h1>

                    {/* Meta */}
                    <div className={`flex flex-wrap items-center gap-4 text-sm ${isMatrix ? 'text-matrix-green/50' : 'text-white/60'}`}>
                        <div className="flex items-center gap-3">
                            <div className={`w-10 h-10 flex items-center justify-center font-bold text-sm ${
                                isMatrix
                                    ? 'border border-matrix-green text-matrix-green bg-matrix-green/10'
                                    : 'bg-white/20 text-white rounded-full'
                            }`}>
                                {post.author?.name?.[0]?.toUpperCase() || 'D'}
                            </div>
                            <div>
                                <p className={`font-semibold ${isMatrix ? 'text-matrix-green' : 'text-white'}`}>{post.author?.name || 'DevAcademy'}</p>
                                <p className="text-xs">{t('blog.author')}</p>
                            </div>
                        </div>

                        <span className={isMatrix ? 'text-matrix-green/20' : 'text-white/30'}>|</span>

                        <span className="flex items-center gap-1.5">
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {new Date(post.published_at).toLocaleDateString(lang === 'az' ? 'az-AZ' : lang === 'ru' ? 'ru-RU' : 'en-US', { year: 'numeric', month: 'long', day: 'numeric' })}
                        </span>

                        <span className={isMatrix ? 'text-matrix-green/20' : 'text-white/30'}>|</span>

                        <span className="flex items-center gap-1.5">
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {readTime} {t('blog.minRead')}
                        </span>

                        <span className={isMatrix ? 'text-matrix-green/20' : 'text-white/30'}>|</span>

                        <span className="flex items-center gap-1.5">
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            {post.views || 0} {t('blog.views')}
                        </span>
                    </div>
                </div>

                {isMatrix ? (
                    <div className="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-matrix-green/50 to-transparent"></div>
                ) : (
                    <div className="absolute bottom-0 left-0 right-0">
                        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-full">
                            <path d="M0 60L60 55C120 50 240 40 360 35C480 30 600 30 720 33C840 37 960 43 1080 47C1200 50 1320 50 1380 50L1440 50V60H0Z" fill="var(--bg-secondary, #050505)"/>
                        </svg>
                    </div>
                )}
            </section>

            {/* Content + Sidebar */}
            <section className={`${isMatrix ? 'bg-matrix-darker/50' : 'bg-[var(--bg-secondary)]'} relative z-10`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
                    <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
                        {/* Main Content */}
                        <div className="lg:col-span-8">
                            {/* Featured Image */}
                            <div className={`mb-8 overflow-hidden ${isMatrix ? 'border border-matrix-green/20' : 'rounded-2xl border border-[var(--border-color)]'}`}>
                                <img
                                    src={postImage}
                                    alt={post.title}
                                    className="w-full h-auto max-h-[500px] object-cover"
                                    loading="lazy"
                                />
                            </div>

                            {/* Article Body */}
                            <article className={`prose max-w-none ${isMatrix ? 'text-matrix-green/80' : ''}`}>
                                {renderContent(post.content, isMatrix)}
                            </article>

                            {/* Share Section */}
                            <div className={`mt-12 pt-8 ${isMatrix ? 'border-t border-matrix-green/20' : 'border-t border-[var(--border-color)]'}`}>
                                <h3 className={`text-lg font-bold mb-4 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{t('blog.share')}</h3>
                                <div className="flex flex-wrap gap-3">
                                    <a
                                        href={`https://twitter.com/intent/tweet?url=${encodeURIComponent(shareUrl)}&text=${encodeURIComponent(shareTitle)}`}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className={`inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold transition-all ${
                                            isMatrix
                                                ? 'border border-matrix-green/30 text-matrix-green hover:bg-matrix-green/10 hover:border-matrix-green'
                                                : 'bg-[var(--bg-tertiary)] text-[var(--text-secondary)] hover:bg-[var(--accent-light)] hover:text-[var(--accent)] rounded-xl border border-[var(--border-color)]'
                                        }`}
                                    >
                                        <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                        </svg>
                                        Twitter
                                    </a>
                                    <a
                                        href={`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl)}`}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className={`inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold transition-all ${
                                            isMatrix
                                                ? 'border border-matrix-green/30 text-matrix-green hover:bg-matrix-green/10 hover:border-matrix-green'
                                                : 'bg-[var(--bg-tertiary)] text-[var(--text-secondary)] hover:bg-[var(--accent-light)] hover:text-[var(--accent)] rounded-xl border border-[var(--border-color)]'
                                        }`}
                                    >
                                        <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                        </svg>
                                        Facebook
                                    </a>
                                    <a
                                        href={`https://t.me/share/url?url=${encodeURIComponent(shareUrl)}&text=${encodeURIComponent(shareTitle)}`}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className={`inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold transition-all ${
                                            isMatrix
                                                ? 'border border-matrix-green/30 text-matrix-green hover:bg-matrix-green/10 hover:border-matrix-green'
                                                : 'bg-[var(--bg-tertiary)] text-[var(--text-secondary)] hover:bg-[var(--accent-light)] hover:text-[var(--accent)] rounded-xl border border-[var(--border-color)]'
                                        }`}
                                    >
                                        <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.479.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                                        </svg>
                                        Telegram
                                    </a>
                                    <button
                                        onClick={() => {
                                            navigator.clipboard.writeText(shareUrl);
                                        }}
                                        className={`inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold transition-all ${
                                            isMatrix
                                                ? 'border border-matrix-green/30 text-matrix-green hover:bg-matrix-green/10 hover:border-matrix-green'
                                                : 'bg-[var(--bg-tertiary)] text-[var(--text-secondary)] hover:bg-[var(--accent-light)] hover:text-[var(--accent)] rounded-xl border border-[var(--border-color)]'
                                        }`}
                                    >
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                        </svg>
                                        {t('blog.copyLink')}
                                    </button>
                                </div>
                            </div>

                            {/* Author Card */}
                            <div className={`mt-10 p-6 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/40' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-2xl'}`}>
                                <div className="flex items-start gap-4">
                                    <div className={`w-16 h-16 flex items-center justify-center text-xl font-bold flex-shrink-0 ${
                                        isMatrix
                                            ? 'border-2 border-matrix-green text-matrix-green bg-matrix-green/10'
                                            : 'bg-[var(--accent)] text-white rounded-2xl'
                                    }`}>
                                        {post.author?.name?.[0]?.toUpperCase() || 'D'}
                                    </div>
                                    <div>
                                        <p className={`text-xs uppercase tracking-wider mb-1 ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                                            {t('blog.writtenBy')}
                                        </p>
                                        <h4 className={`text-lg font-bold mb-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                            {post.author?.name || 'DevAcademy'}
                                        </h4>
                                        <p className={`text-sm leading-relaxed ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                                            {t('blog.authorDesc')}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Sidebar */}
                        <aside className="lg:col-span-4 space-y-8">
                            {/* Table of Contents */}
                            {headings.length > 0 && (
                                <div className={`sticky top-24 p-6 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/60' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-2xl'}`}>
                                    <h3 className={`text-sm font-bold uppercase tracking-wider mb-4 flex items-center gap-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                        </svg>
                                        {t('blog.toc')}
                                    </h3>
                                    <nav className="space-y-1">
                                        {headings.map((heading, i) => (
                                            <a
                                                key={i}
                                                href={`#${heading.id}`}
                                                onClick={(e) => {
                                                    e.preventDefault();
                                                    document.getElementById(heading.id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                                }}
                                                className={`block text-sm py-1.5 transition-all ${
                                                    heading.level === 3 ? 'pl-4' : 'pl-0'
                                                } ${isMatrix
                                                    ? 'text-matrix-green/50 hover:text-matrix-green hover:pl-2'
                                                    : 'text-[var(--text-secondary)] hover:text-[var(--accent)] hover:pl-2'
                                                }`}
                                            >
                                                {heading.text}
                                            </a>
                                        ))}
                                    </nav>
                                </div>
                            )}

                            {/* Tags */}
                            {post.tags && post.tags.length > 0 && (
                                <div className={`p-6 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/60' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-2xl'}`}>
                                    <h3 className={`text-sm font-bold uppercase tracking-wider mb-4 flex items-center gap-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        {t('blog.tags')}
                                    </h3>
                                    <div className="flex flex-wrap gap-2">
                                        {post.tags.map(tag => (
                                            <span key={tag} className={`px-3 py-1.5 text-xs font-semibold ${
                                                isMatrix
                                                    ? 'border border-matrix-green/30 text-matrix-green/70 bg-matrix-green/5 hover:bg-matrix-green/10'
                                                    : 'bg-[var(--bg-tertiary)] text-[var(--text-secondary)] rounded-full hover:bg-[var(--accent-light)] hover:text-[var(--accent)]'
                                            } transition-colors cursor-pointer`}>
                                                #{tag}
                                            </span>
                                        ))}
                                    </div>
                                </div>
                            )}

                            {/* Related Posts */}
                            {relatedPosts.length > 0 && (
                                <div className={`p-6 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/60' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-2xl'}`}>
                                    <h3 className={`text-sm font-bold uppercase tracking-wider mb-4 flex items-center gap-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        {t('blog.related')}
                                    </h3>
                                    <div className="space-y-4">
                                        {relatedPosts.map((rPost, i) => (
                                            <Link
                                                key={rPost.id}
                                                to={`/blog/${rPost.slug}`}
                                                className={`group flex gap-3 p-3 transition-all ${isMatrix ? 'hover:bg-matrix-green/5' : 'hover:bg-[var(--bg-tertiary)] rounded-xl'}`}
                                            >
                                                <img
                                                    src={getPostImage(rPost, i + 1)}
                                                    alt={rPost.title}
                                                    className={`w-20 h-16 object-cover flex-shrink-0 ${isMatrix ? 'border border-matrix-green/20' : 'rounded-lg border border-[var(--border-color)]'}`}
                                                    loading="lazy"
                                                />
                                                <div className="flex-1 min-w-0">
                                                    <h4 className={`text-sm font-semibold line-clamp-2 mb-1 transition-colors ${isMatrix ? 'text-matrix-green group-hover:text-neon-green' : 'text-[var(--text-primary)] group-hover:text-[var(--accent)]'}`}>
                                                        {rPost.title}
                                                    </h4>
                                                    <p className={`text-xs ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                                                        {new Date(rPost.published_at).toLocaleDateString(lang === 'az' ? 'az-AZ' : lang === 'ru' ? 'ru-RU' : 'en-US', { month: 'short', day: 'numeric' })}
                                                    </p>
                                                </div>
                                            </Link>
                                        ))}
                                    </div>
                                </div>
                            )}
                        </aside>
                    </div>
                </div>
            </section>
        </div>
    );
}
