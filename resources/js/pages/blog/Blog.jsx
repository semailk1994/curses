import React, { useEffect, useState, useMemo } from 'react';
import { Link } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useTheme } from '../../context/ThemeContext';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

const BLOG_IMAGES = [
    'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&q=80',
    'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&q=80',
    'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=800&q=80',
    'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80',
    'https://images.unsplash.com/photo-1550439062-609e1531270e?w=800&q=80',
    'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=800&q=80',
    'https://images.unsplash.com/photo-1537432376149-e84978e1b9ce?w=800&q=80',
    'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=800&q=80',
    'https://images.unsplash.com/photo-1515879218367-8466d910auj2?w=800&q=80',
    'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=800&q=80',
];

const CATEGORIES = [
    { id: 'all', label: { az: 'Hamısı', ru: 'Все', en: 'All' }, icon: '📋' },
    { id: 'javascript', label: { az: 'JavaScript', ru: 'JavaScript', en: 'JavaScript' }, icon: '⚡' },
    { id: 'python', label: { az: 'Python', ru: 'Python', en: 'Python' }, icon: '🐍' },
    { id: 'php', label: { az: 'PHP', ru: 'PHP', en: 'PHP' }, icon: '🐘' },
    { id: 'laravel', label: { az: 'Laravel', ru: 'Laravel', en: 'Laravel' }, icon: '🎯' },
    { id: 'react', label: { az: 'React', ru: 'React', en: 'React' }, icon: '⚛️' },
    { id: 'career', label: { az: 'Karyera', ru: 'Карьера', en: 'Career' }, icon: '🚀' },
    { id: 'tips', label: { az: 'Məsləhətlər', ru: 'Советы', en: 'Tips' }, icon: '💡' },
];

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

function estimateReadingTime(content) {
    if (!content) return 3;
    const words = content.split(/\s+/).length;
    return Math.max(1, Math.ceil(words / 200));
}

function getCategoryForPost(post, index) {
    const tags = parseTags(post.tags);
    const title = (post.title || '').toLowerCase();
    if (tags.length > 0) {
        const tag = tags[0].toLowerCase();
        const found = CATEGORIES.find(c => c.id !== 'all' && tag.includes(c.id));
        if (found) return found.id;
    }
    for (const cat of CATEGORIES) {
        if (cat.id !== 'all' && title.includes(cat.id)) return cat.id;
    }
    return CATEGORIES[(index % (CATEGORIES.length - 1)) + 1].id;
}

export default function Blog() {
    const [posts, setPosts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [searchQuery, setSearchQuery] = useState('');
    const [activeCategory, setActiveCategory] = useState('all');
    const { t, i18n } = useTranslation();
    const { isMatrix } = useTheme();
    const lang = i18n.language || 'az';

    useEffect(() => {
        api.get('/blog/posts').then(({ data }) => {
            setPosts(data.data || data);
            setLoading(false);
        }).catch(() => setLoading(false));
    }, []);

    const enrichedPosts = useMemo(() => {
        return posts.map((post, i) => ({
            ...post,
            tags: parseTags(post.tags),
            _image: getPostImage(post, i),
            _readTime: estimateReadingTime(post.content),
            _category: getCategoryForPost(post, i),
        }));
    }, [posts]);

    const filteredPosts = useMemo(() => {
        return enrichedPosts.filter(post => {
            const matchesCategory = activeCategory === 'all' || post._category === activeCategory;
            const matchesSearch = !searchQuery ||
                post.title?.toLowerCase().includes(searchQuery.toLowerCase()) ||
                post.excerpt?.toLowerCase().includes(searchQuery.toLowerCase()) ||
                (post.tags || []).some(tag => tag.toLowerCase().includes(searchQuery.toLowerCase()));
            return matchesCategory && matchesSearch;
        });
    }, [enrichedPosts, activeCategory, searchQuery]);

    const featuredPost = filteredPosts[0];
    const gridPosts = filteredPosts.slice(1);

    if (loading) {
        return (
            <div className="flex flex-col items-center justify-center py-32">
                <div className="relative">
                    <div className="w-16 h-16 border-2 border-matrix-green/20 border-t-matrix-green rounded-full animate-spin"></div>
                    <div className="absolute inset-0 w-16 h-16 border-2 border-neon-blue/20 border-b-neon-blue rounded-full animate-spin" style={{ animationDirection: 'reverse', animationDuration: '1.5s' }}></div>
                </div>
                <p className="mt-4 text-matrix-green/60 font-mono text-sm animate-pulse">{'>'} Loading blog data...</p>
            </div>
        );
    }

    return (
        <div className={`min-h-screen ${isMatrix ? 'matrix-grid' : ''}`}>
            {/* Hero Section */}
            <section className={`relative overflow-hidden ${isMatrix ? 'bg-matrix-darker scan-lines' : 'bg-gradient-to-br from-indigo-600 via-purple-600 to-cyan-500'}`}>
                {isMatrix && (
                    <>
                        <div className="absolute inset-0 opacity-10">
                            <div className="absolute inset-0" style={{
                                backgroundImage: 'radial-gradient(circle at 25% 25%, rgba(0,255,65,0.15) 1px, transparent 1px)',
                                backgroundSize: '24px 24px'
                            }}></div>
                        </div>
                        <div className="absolute top-0 right-0 w-[500px] h-[500px] bg-matrix-green/5 rounded-full mix-blend-screen filter blur-[120px]"></div>
                        <div className="absolute bottom-0 left-0 w-[400px] h-[400px] bg-neon-blue/5 rounded-full mix-blend-screen filter blur-[100px]"></div>
                    </>
                )}

                <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
                    <div className="text-center max-w-3xl mx-auto">
                        {isMatrix ? (
                            <div className="inline-flex items-center px-4 py-2 mb-6 border border-matrix-green/40 bg-matrix-green/5 animate-matrix-flicker">
                                <span className="w-2 h-2 bg-matrix-green rounded-full mr-2 animate-pulse"></span>
                                <span className="text-xs font-bold text-matrix-green tracking-[0.2em] uppercase">DevAcademy Blog</span>
                            </div>
                        ) : (
                            <div className="inline-flex items-center px-4 py-2 mb-6 bg-white/20 rounded-full backdrop-blur-sm">
                                <span className="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                                <span className="text-xs font-bold text-white tracking-[0.2em] uppercase">DevAcademy Blog</span>
                            </div>
                        )}

                        <h1 className={`text-4xl md:text-6xl font-bold mb-6 leading-tight ${isMatrix ? 'text-matrix-green' : 'text-white'}`}>
                            {isMatrix ? (
                                <>
                                    <GlitchText tag="span">{t('blog.hero.title1')}</GlitchText>{' '}
                                    <span className="neon-glow">{t('blog.hero.title2')}</span>
                                </>
                            ) : (
                                <>
                                    {t('blog.hero.title1')}{' '}
                                    <span className="text-cyan-200">{t('blog.hero.title2')}</span>
                                </>
                            )}
                        </h1>

                        <p className={`text-lg md:text-xl mb-10 max-w-2xl mx-auto leading-relaxed ${isMatrix ? 'text-matrix-green/60' : 'text-white/80'}`}>
                            {t('blog.hero.subtitle')}
                        </p>

                        {/* Search Bar */}
                        <div className="max-w-xl mx-auto relative">
                            <div className={`flex items-center ${isMatrix ? 'border-2 border-matrix-green/50 bg-matrix-darker/80 focus-within:border-matrix-green focus-within:shadow-[0_0_20px_rgba(0,255,65,0.2)]' : 'border-2 border-white/30 bg-white/10 backdrop-blur-sm focus-within:border-white/60 focus-within:bg-white/15'} transition-all duration-300`}>
                                <svg className={`w-5 h-5 ml-4 flex-shrink-0 ${isMatrix ? 'text-matrix-green/50' : 'text-white/60'}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input
                                    type="text"
                                    placeholder={t('blog.search.placeholder')}
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.target.value)}
                                    className={`w-full px-4 py-4 bg-transparent outline-none font-mono text-sm ${isMatrix ? 'text-matrix-green placeholder:text-matrix-green/40' : 'text-white placeholder:text-white/50'}`}
                                />
                                {searchQuery && (
                                    <button
                                        onClick={() => setSearchQuery('')}
                                        className={`mr-4 p-1 transition-colors ${isMatrix ? 'text-matrix-green/50 hover:text-matrix-green' : 'text-white/50 hover:text-white'}`}
                                    >
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                )}
                            </div>
                        </div>
                    </div>
                </div>

                {isMatrix ? (
                    <div className="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-matrix-green/50 to-transparent"></div>
                ) : (
                    <div className="absolute bottom-0 left-0 right-0">
                        <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-full">
                            <path d="M0 80L60 73C120 67 240 53 360 47C480 40 600 40 720 43C840 47 960 53 1080 57C1200 60 1320 60 1380 60L1440 60V80H0Z" fill="var(--bg-secondary, #050505)"/>
                        </svg>
                    </div>
                )}
            </section>

            {/* Categories */}
            <section className={`${isMatrix ? 'bg-matrix-darker/80' : 'bg-[var(--bg-secondary)]'} relative z-10`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div className="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-hide">
                        {CATEGORIES.map((cat) => (
                            <button
                                key={cat.id}
                                onClick={() => setActiveCategory(cat.id)}
                                className={`flex items-center gap-2 px-4 py-2.5 whitespace-nowrap text-sm font-semibold transition-all duration-300 ${
                                    isMatrix
                                        ? activeCategory === cat.id
                                            ? 'border border-matrix-green bg-matrix-green/10 text-matrix-green shadow-[0_0_15px_rgba(0,255,65,0.2)]'
                                            : 'border border-matrix-green/20 text-matrix-green/50 hover:border-matrix-green/40 hover:text-matrix-green/70 hover:bg-matrix-green/5'
                                        : activeCategory === cat.id
                                            ? 'bg-[var(--accent)] text-white shadow-md'
                                            : 'bg-white text-[var(--text-secondary)] hover:bg-[var(--bg-tertiary)] hover:text-[var(--text-primary)] border border-[var(--border-color)]'
                                }`}
                            >
                                <span>{cat.icon}</span>
                                <span>{cat.label[lang]}</span>
                            </button>
                        ))}
                    </div>
                </div>
            </section>

            {/* Content */}
            <section className={`${isMatrix ? 'bg-matrix-darker/50' : 'bg-[var(--bg-secondary)]'} relative z-10`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
                    {filteredPosts.length === 0 ? (
                        <div className="text-center py-20">
                            <div className={`text-6xl mb-4 ${isMatrix ? 'animate-matrix-flicker' : ''}`}>📭</div>
                            <h3 className={`text-xl font-bold mb-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{t('blog.empty')}</h3>
                            <p className={`${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-secondary)]'}`}>{t('blog.emptyDesc')}</p>
                            <button
                                onClick={() => { setActiveCategory('all'); setSearchQuery(''); }}
                                className={`mt-6 btn-matrix text-sm`}
                            >
                                {t('blog.showAll')}
                            </button>
                        </div>
                    ) : (
                        <>
                            {/* Featured Post */}
                            {featuredPost && (
                                <Link
                                    to={`/blog/${featuredPost.slug}`}
                                    className="block group mb-12 animate-matrix-fade-in"
                                >
                                    <div className={`relative overflow-hidden ${isMatrix ? 'border border-matrix-green/30 hover:border-matrix-green' : 'rounded-2xl border border-[var(--border-color)] hover:border-[var(--accent)]'} transition-all duration-500 hover:shadow-2xl ${isMatrix ? 'hover:shadow-[0_0_40px_rgba(0,255,65,0.15)]' : 'hover:shadow-[var(--shadow-lg)]'}`}>
                                        <div className="grid md:grid-cols-2 gap-0">
                                            {/* Image */}
                                            <div className={`relative h-64 md:h-96 ${isMatrix ? 'border-b md:border-b-0 md:border-r border-matrix-green/20' : ''}`}>
                                                <img
                                                    src={featuredPost._image}
                                                    alt={featuredPost.title}
                                                    className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                                    loading="lazy"
                                                />
                                                <div className={`absolute inset-0 ${isMatrix ? 'bg-gradient-to-t from-matrix-darker via-matrix-darker/50 to-transparent' : 'bg-gradient-to-t from-black/60 via-black/20 to-transparent'}`}></div>

                                                {/* Featured badge */}
                                                <div className="absolute top-4 left-4">
                                                    <span className={`inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold uppercase tracking-wider ${
                                                        isMatrix
                                                            ? 'bg-matrix-green text-black border border-matrix-green shadow-[0_0_15px_rgba(0,255,65,0.5)]'
                                                            : 'bg-white text-[var(--accent)] rounded-full shadow-lg'
                                                    }`}>
                                                        <svg className="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                        </svg>
                                                        {t('blog.featured')}
                                                    </span>
                                                </div>

                                                {/* Reading time */}
                                                <div className="absolute bottom-4 right-4">
                                                    <span className={`inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold ${
                                                        isMatrix
                                                            ? 'bg-matrix-darker/80 border border-matrix-green/30 text-matrix-green'
                                                            : 'bg-black/40 backdrop-blur-sm text-white rounded-full'
                                                    }`}>
                                                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        {featuredPost._readTime} {t('blog.minRead')}
                                                    </span>
                                                </div>
                                            </div>

                                            {/* Content */}
                                            <div className={`p-6 md:p-10 flex flex-col justify-center ${isMatrix ? 'bg-matrix-darker/40' : 'bg-[var(--bg-card)]'}`}>
                                                <div className="flex items-center gap-3 mb-4">
                                                    <span className={`badge-matrix text-xs`}>
                                                        {CATEGORIES.find(c => c.id === featuredPost._category)?.icon}{' '}
                                                        {CATEGORIES.find(c => c.id === featuredPost._category)?.label[lang]}
                                                    </span>
                                                    <span className={`text-xs ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                                                        {new Date(featuredPost.published_at).toLocaleDateString(lang === 'az' ? 'az-AZ' : lang === 'ru' ? 'ru-RU' : 'en-US', { year: 'numeric', month: 'long', day: 'numeric' })}
                                                    </span>
                                                </div>

                                                <h2 className={`text-2xl md:text-3xl font-bold mb-4 leading-tight transition-all ${
                                                    isMatrix ? 'text-matrix-green group-hover:neon-glow' : 'text-[var(--text-primary)] group-hover:text-[var(--accent)]'
                                                }`}>
                                                    {featuredPost.title}
                                                </h2>

                                                <p className={`text-base mb-6 leading-relaxed line-clamp-3 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                                                    {featuredPost.excerpt}
                                                </p>

                                                <div className="flex items-center justify-between">
                                                    <div className="flex items-center gap-3">
                                                        <div className={`w-10 h-10 flex items-center justify-center font-bold text-sm ${
                                                            isMatrix
                                                                ? 'border border-matrix-green text-matrix-green bg-matrix-green/10'
                                                                : 'bg-[var(--accent)] text-white rounded-full'
                                                        }`}>
                                                            {featuredPost.author?.name?.[0]?.toUpperCase() || 'D'}
                                                        </div>
                                                        <div>
                                                            <p className={`text-sm font-semibold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                                                {featuredPost.author?.name || 'DevAcademy'}
                                                            </p>
                                                            <p className={`text-xs ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                                                                {featuredPost.views || 0} {t('blog.views')}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <span className={`flex items-center gap-2 text-sm font-semibold transition-all group-hover:gap-3 ${
                                                        isMatrix ? 'text-matrix-green' : 'text-[var(--accent)]'
                                                    }`}>
                                                        {t('blog.readMore')}
                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </Link>
                            )}

                            {/* Results count */}
                            <div className={`flex items-center justify-between mb-8 ${isMatrix ? 'border-b border-matrix-green/10 pb-4' : 'border-b border-[var(--border-color)] pb-4'}`}>
                                <p className={`text-sm ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-secondary)]'}`}>
                                    {filteredPosts.length} {t('blog.articles')}
                                    {searchQuery && (
                                        <span className={`ml-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--accent)]'}`}>
                                            "{searchQuery}"
                                        </span>
                                    )}
                                </p>
                            </div>

                            {/* Post Grid */}
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                                {gridPosts.map((post, index) => (
                                    <Link
                                        key={post.id}
                                        to={`/blog/${post.slug}`}
                                        className="group animate-matrix-fade-in"
                                        style={{ animationDelay: `${index * 0.08}s` }}
                                    >
                                        <div className={`h-full flex flex-col ${isMatrix ? 'border border-matrix-green/20 hover:border-matrix-green bg-matrix-darker/60 hover:shadow-[0_0_30px_rgba(0,255,65,0.1)]' : 'border border-[var(--border-color)] hover:border-[var(--accent)] bg-[var(--bg-card)] hover:shadow-[var(--shadow-lg)] rounded-2xl overflow-hidden'} transition-all duration-500 hover:-translate-y-1`}>
                                            {/* Image */}
                                            <div className="relative h-48 overflow-hidden">
                                                <img
                                                    src={post._image}
                                                    alt={post.title}
                                                    className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                                    loading="lazy"
                                                />
                                                <div className={`absolute inset-0 ${isMatrix ? 'bg-gradient-to-t from-matrix-darker/90 via-transparent to-transparent' : 'bg-gradient-to-t from-black/40 to-transparent'}`}></div>

                                                {/* Category pill */}
                                                <div className="absolute top-3 left-3">
                                                    <span className={`inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold ${
                                                        isMatrix
                                                            ? 'bg-matrix-darker/80 border border-matrix-green/40 text-matrix-green'
                                                            : 'bg-white/90 backdrop-blur-sm text-[var(--accent)] rounded-full shadow-sm'
                                                    }`}>
                                                        {CATEGORIES.find(c => c.id === post._category)?.icon}{' '}
                                                        {CATEGORIES.find(c => c.id === post._category)?.label[lang]}
                                                    </span>
                                                </div>

                                                {/* Reading time */}
                                                <div className="absolute bottom-3 right-3">
                                                    <span className={`inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold ${
                                                        isMatrix
                                                            ? 'bg-matrix-darker/80 border border-matrix-green/20 text-matrix-green/70'
                                                            : 'bg-black/40 backdrop-blur-sm text-white/90 rounded-full'
                                                    }`}>
                                                        <svg className="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        {post._readTime} {t('blog.min')}
                                                    </span>
                                                </div>
                                            </div>

                                            {/* Content */}
                                            <div className="p-5 flex flex-col flex-1">
                                                <div className="flex items-center gap-2 mb-3">
                                                    <span className={`text-xs ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                                                        {new Date(post.published_at).toLocaleDateString(lang === 'az' ? 'az-AZ' : lang === 'ru' ? 'ru-RU' : 'en-US', { month: 'short', day: 'numeric', year: 'numeric' })}
                                                    </span>
                                                    {post.tags && post.tags.slice(0, 2).map(tag => (
                                                        <span key={tag} className={`text-xs ${isMatrix ? 'text-matrix-green/30' : 'text-[var(--text-muted)]'}`}>
                                                            #{tag}
                                                        </span>
                                                    ))}
                                                </div>

                                                <h3 className={`font-bold text-lg mb-3 line-clamp-2 leading-snug transition-all ${
                                                    isMatrix ? 'text-matrix-green group-hover:text-neon-green' : 'text-[var(--text-primary)] group-hover:text-[var(--accent)]'
                                                }`}>
                                                    {post.title}
                                                </h3>

                                                <p className={`text-sm mb-4 line-clamp-2 flex-1 ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-secondary)]'}`}>
                                                    {post.excerpt}
                                                </p>

                                                <div className={`flex items-center justify-between pt-4 ${isMatrix ? 'border-t border-matrix-green/10' : 'border-t border-[var(--border-color)]'}`}>
                                                    <div className="flex items-center gap-2">
                                                        <div className={`w-7 h-7 flex items-center justify-center text-xs font-bold ${
                                                            isMatrix
                                                                ? 'border border-matrix-green/40 text-matrix-green bg-matrix-green/5'
                                                                : 'bg-[var(--accent-light)] text-[var(--accent)] rounded-full'
                                                        }`}>
                                                            {post.author?.name?.[0]?.toUpperCase() || 'D'}
                                                        </div>
                                                        <span className={`text-xs font-medium ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                                                            {post.author?.name || 'DevAcademy'}
                                                        </span>
                                                    </div>
                                                    <div className="flex items-center gap-1">
                                                        <svg className={`w-3.5 h-3.5 ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                        <span className={`text-xs ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                                                            {post.views || 0}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        </>
                    )}
                </div>
            </section>

            {/* Newsletter CTA */}
            <section className={`relative overflow-hidden ${isMatrix ? 'bg-matrix-darker border-t border-matrix-green/20' : 'bg-gradient-to-r from-indigo-600 via-purple-600 to-cyan-600'}`}>
                {isMatrix && (
                    <div className="absolute inset-0 opacity-10">
                        <div className="absolute inset-0" style={{
                            backgroundImage: 'radial-gradient(circle at 50% 50%, rgba(0,255,65,0.1) 1px, transparent 1px)',
                            backgroundSize: '20px 20px'
                        }}></div>
                    </div>
                )}
                <div className="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 text-center">
                    <div className={`inline-flex items-center gap-2 px-4 py-2 mb-6 text-sm font-bold ${
                        isMatrix
                            ? 'border border-matrix-green/40 text-matrix-green bg-matrix-green/5'
                            : 'bg-white/20 text-white rounded-full backdrop-blur-sm'
                    }`}>
                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        {t('blog.newsletter.badge')}
                    </div>

                    <h2 className={`text-3xl md:text-4xl font-bold mb-4 ${isMatrix ? 'text-matrix-green neon-glow' : 'text-white'}`}>
                        {isMatrix ? <GlitchText>{t('blog.newsletter.title')}</GlitchText> : t('blog.newsletter.title')}
                    </h2>
                    <p className={`text-lg mb-8 max-w-xl mx-auto ${isMatrix ? 'text-matrix-green/60' : 'text-white/80'}`}>
                        {t('blog.newsletter.desc')}
                    </p>

                    <div className="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                        <input
                            type="email"
                            placeholder={t('blog.newsletter.placeholder')}
                            className={`flex-1 px-4 py-3 font-mono text-sm ${
                                isMatrix
                                    ? 'bg-matrix-darker/80 border-2 border-matrix-green/40 text-matrix-green placeholder:text-matrix-green/30 focus:border-matrix-green focus:shadow-[0_0_15px_rgba(0,255,65,0.2)]'
                                    : 'bg-white/10 border-2 border-white/30 text-white placeholder:text-white/50 focus:border-white/60 rounded-xl backdrop-blur-sm'
                            } outline-none transition-all`}
                        />
                        <button className="btn-matrix text-sm whitespace-nowrap">
                            {t('blog.newsletter.subscribe')}
                        </button>
                    </div>
                </div>
            </section>
        </div>
    );
}
