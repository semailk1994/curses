import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useTheme } from '../context/ThemeContext';
import api from '../utils/api';
import GlitchText from '../components/GlitchText';
import CodeTypingAnimation from '../components/CodeTypingAnimation';

export default function Home() {
    const [courses, setCourses] = useState([]);
    const [posts, setPosts] = useState([]);
    const [stats, setStats] = useState({});
    const { t, i18n } = useTranslation();
    const { isMatrix } = useTheme();

    useEffect(() => {
        api.get('/courses?sort=rating&order=desc&per_page=6').then(({ data }) => setCourses(data.data || data));
        api.get('/blog/posts?per_page=3').then(({ data }) => setPosts(data.data || data));
        setStats({ students: 1500, courses: 50, lessons: 300, instructors: 15 });
    }, []);

    return (
        <div className={isMatrix ? 'matrix-grid' : ''}>
            {/* Hero Section */}
            <section className={`relative overflow-hidden ${isMatrix ? 'bg-matrix-darker scan-lines' : 'bg-gradient-to-br from-[var(--accent)] to-indigo-700'}`}>
                {/* Background effects */}
                {isMatrix && (
                    <>
                        <div className="absolute inset-0 opacity-20">
                            <div className="absolute inset-0" style={{
                                backgroundImage: 'radial-gradient(circle at 25% 25%, rgba(0,255,65,0.1) 1px, transparent 1px)',
                                backgroundSize: '30px 30px'
                            }}></div>
                        </div>
                        <div className="absolute top-0 left-0 w-96 h-96 bg-matrix-green/10 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-pulse"></div>
                        <div className="absolute bottom-0 right-0 w-96 h-96 bg-neon-blue/10 rounded-full mix-blend-screen filter blur-3xl opacity-20 animate-pulse" style={{ animationDelay: '2s' }}></div>
                    </>
                )}

                <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-32">
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                        {/* Left: Text content */}
                        <div className="text-center lg:text-left">
                            <div className={`inline-flex items-center px-4 py-2 text-sm font-bold mb-8 ${
                                isMatrix
                                    ? 'border border-matrix-green/50 text-matrix-green bg-matrix-green/5 animate-matrix-flicker'
                                    : 'bg-white/20 text-white rounded-full backdrop-blur-sm'
                            }`}>
                                <span className={`w-2 h-2 rounded-full mr-2 animate-pulse ${isMatrix ? 'bg-matrix-green' : 'bg-white'}`}></span>
                                {t('home.badge')}
                            </div>

                            <h1 className={`text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight ${
                                isMatrix ? 'text-matrix-green' : 'text-white'
                            }`}>
                                {isMatrix ? (
                                    <>
                                        <GlitchText tag="span">{t('home.hero.title1')}</GlitchText>{' '}
                                        <span className="neon-glow">{t('home.hero.title2')}</span>,<br />
                                        <span className="text-neon-blue neon-glow">{t('home.hero.title3')}</span>
                                    </>
                                ) : (
                                    <>
                                        {t('home.hero.title1')}{' '}
                                        <span className="text-cyan-200">{t('home.hero.title2')}</span>,<br />
                                        <span className="text-amber-200">{t('home.hero.title3')}</span>
                                    </>
                                )}
                            </h1>

                            <p className={`text-lg md:text-xl mb-10 max-w-xl leading-relaxed ${
                                isMatrix ? 'text-matrix-green/70' : 'text-white/80'
                            }`}>
                                {t('home.hero.subtitle')}
                            </p>

                            <div className="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                                <Link to="/courses" className="btn-matrix group">
                                    {t('home.hero.start')}
                                    <svg className="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </Link>
                                <Link to="/register" className="btn-matrix group">
                                    {t('home.hero.register')}
                                </Link>
                            </div>

                            {/* Trust badges */}
                            <div className={`mt-10 flex flex-wrap items-center justify-center lg:justify-start gap-5 text-sm ${
                                isMatrix ? 'text-matrix-green/60' : 'text-white/70'
                            }`}>
                                {[t('home.trust.free'), t('home.trust.cert'), t('home.trust.support')].map((text, i) => (
                                    <div key={i} className="flex items-center">
                                        <svg className={`w-5 h-5 mr-2 ${isMatrix ? 'text-matrix-green' : 'text-cyan-300'}`} fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                        </svg>
                                        {text}
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Right: Code animation */}
                        <div className="hidden lg:flex justify-center">
                            <CodeTypingAnimation className="animate-matrix-fade-in" style={{ animationDelay: '0.3s' }} />
                        </div>
                    </div>
                </div>

                {/* Divider */}
                {isMatrix ? (
                    <div className="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-matrix-green to-transparent"></div>
                ) : (
                    <div className="absolute bottom-0 left-0 right-0">
                        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-full">
                            <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="var(--bg-secondary)"/>
                        </svg>
                    </div>
                )}
            </section>

            {/* Stats */}
            <section className={`${isMatrix ? 'bg-matrix-darker/80' : 'bg-[var(--bg-secondary)]'} relative z-10`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
                        {[
                            { value: stats.students, label: t('home.stats.students'), icon: 'users', color: isMatrix ? 'text-matrix-green' : 'text-[var(--accent)]' },
                            { value: stats.courses, label: t('home.stats.courses'), icon: 'courses', color: isMatrix ? 'text-neon-blue' : 'text-[var(--info)]' },
                            { value: stats.lessons, label: t('home.stats.lessons'), icon: 'lessons', color: isMatrix ? 'text-neon-purple' : 'text-purple-500' },
                            { value: stats.instructors, label: t('home.stats.instructors'), icon: 'instructors', color: isMatrix ? 'text-cyber-pink' : 'text-[var(--error)]' },
                        ].map((s, i) => (
                            <div key={i} className={`card-matrix text-center animate-matrix-fade-in`} style={{ animationDelay: `${i * 0.1}s` }}>
                                <div className={`text-3xl md:text-4xl font-bold ${s.color} ${isMatrix ? 'neon-glow' : ''}`}>
                                    {s.value}+
                                </div>
                                <div className={`text-sm mt-2 font-medium ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>{s.label}</div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Featured Courses */}
            <section className={`${isMatrix ? 'bg-matrix-darker/50' : 'bg-white'} relative z-10`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                    <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10">
                        <div>
                            <h2 className={`text-2xl md:text-3xl font-bold mb-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                {isMatrix ? <GlitchText>{t('home.popular')}</GlitchText> : t('home.popular')}
                            </h2>
                            <p className={isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}>{t('home.popular.desc')}</p>
                        </div>
                        <Link to="/courses" className={`mt-4 sm:mt-0 inline-flex items-center font-semibold group ${isMatrix ? 'text-matrix-green hover:text-matrix-green' : 'text-[var(--accent)] hover:text-[var(--accent-hover)]'}`}>
                            {t('home.viewAll')}
                            <svg className="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                            </svg>
                        </Link>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {courses.map((course, index) => (
                            <Link key={course.id} to={`/courses/${course.slug}`} className="card-matrix group animate-matrix-fade-in overflow-hidden transition-all duration-300 hover:-translate-y-1" style={{ animationDelay: `${index * 0.1}s` }}>
                                {/* Course Thumbnail */}
                                <div className="h-52 -mx-6 -mt-6 mb-4 relative overflow-hidden">
                                    {course.featured_image ? (
                                        <img 
                                            src={course.featured_image} 
                                            alt={course.title}
                                            className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                            loading="lazy"
                                        />
                                    ) : (
                                        <div className="w-full h-full flex items-center justify-center bg-matrix-green/5">
                                            <span className={`text-4xl font-bold ${isMatrix ? 'text-matrix-green/20' : 'text-[var(--text-muted)]/20'}`}>
                                                {course.title?.charAt(0)}
                                            </span>
                                        </div>
                                    )}
                                    <div className="absolute inset-0 bg-gradient-to-t from-matrix-darker/90 via-matrix-darker/20 to-transparent"></div>
                                    {course.price === 0 && (
                                        <div className="absolute top-3 right-3">
                                            <span className="badge-matrix text-xs">{t('courses.free', 'PULSUZ')}</span>
                                        </div>
                                    )}
                                </div>
                                <div className="flex items-center justify-between mb-4">
                                    <span className="badge-matrix">
                                        {course.level === 'beginner' ? t('courses.beginner') : course.level === 'intermediate' ? t('courses.intermediate') : t('courses.advanced')}
                                    </span>
                                    {course.price > 0 ? (
                                        <span className={`text-lg font-bold ${isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'}`}>{course.price} AZN</span>
                                    ) : (
                                        <span className="badge-matrix">{t('courses.free')}</span>
                                    )}
                                </div>
                                <h3 className={`font-bold text-lg mb-3 line-clamp-2 transition-all ${isMatrix ? 'text-matrix-green group-hover:neon-glow' : 'text-[var(--text-primary)] group-hover:text-[var(--accent)]'}`}>
                                    {course.title}
                                </h3>
                                <p className={`text-sm mb-4 line-clamp-2 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>{course.description}</p>
                                <div className={`flex items-center justify-between text-sm pt-4 border-t ${isMatrix ? 'text-matrix-green/60 border-matrix-green/20' : 'text-[var(--text-muted)] border-[var(--border-color)]'}`}>
                                    <span className="flex items-center">
                                        <svg className="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        {course.lessons_count} {t('lessons')}
                                    </span>
                                    <span className="flex items-center">
                                        <svg className={`w-4 h-4 mr-1.5 ${isMatrix ? 'text-matrix-green' : 'text-amber-400'}`} fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        {Number(course.rating).toFixed(1)}
                                    </span>
                                </div>
                            </Link>
                        ))}
                    </div>
                </div>
            </section>

            {/* Features Section */}
            <section className={`${isMatrix ? 'bg-matrix-darker' : 'bg-[var(--bg-secondary)]'} relative z-10`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                    <div className="text-center mb-12">
                        <h2 className={`text-2xl md:text-3xl font-bold mb-4 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                            {isMatrix ? <GlitchText>{t('home.features.title')}</GlitchText> : t('home.features.title')}
                        </h2>
                        <p className={isMatrix ? 'text-matrix-green/60 max-w-2xl mx-auto' : 'text-[var(--text-secondary)] max-w-2xl mx-auto'}>
                            {t('home.features.desc')}
                        </p>
                    </div>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                        {[
                            { titleKey: 'home.feature1.title', descKey: 'home.feature1.desc' },
                            { titleKey: 'home.feature2.title', descKey: 'home.feature2.desc' },
                            { titleKey: 'home.feature3.title', descKey: 'home.feature3.desc' },
                        ].map((feature, i) => (
                            <div key={i} className="card-matrix hover:animate-border-glow transition-all animate-matrix-fade-in" style={{ animationDelay: `${i * 0.15}s` }}>
                                <div className={`w-14 h-14 flex items-center justify-center text-2xl mb-5 ${
                                    isMatrix ? 'border-2 border-matrix-green bg-matrix-green/10' : 'bg-[var(--accent-light)] rounded-2xl'
                                }`}>
                                    <span className={`text-lg font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--accent)]'}`}>{String(i + 1).padStart(2, '0')}</span>
                                </div>
                                <h3 className={`text-lg font-bold mb-3 ${isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'}`}>{t(feature.titleKey)}</h3>
                                <p className={`text-sm leading-relaxed ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>{t(feature.descKey)}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Blog */}
            {posts.length > 0 && (
                <section className={`${isMatrix ? 'bg-matrix-darker/80' : 'bg-white'} relative z-10`}>
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                        <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10">
                            <div>
                                <h2 className={`text-2xl md:text-3xl font-bold mb-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                    {isMatrix ? <GlitchText>{t('home.blog')}</GlitchText> : t('home.blog')}
                                </h2>
                                <p className={isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}>{t('home.blog.desc')}</p>
                            </div>
                            <Link to="/blog" className={`mt-4 sm:mt-0 inline-flex items-center font-semibold group ${isMatrix ? 'text-matrix-green' : 'text-[var(--accent)]'}`}>
                                {t('home.viewAll')}
                                <svg className="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {posts.map((post, index) => (
                                <Link key={post.id} to={`/blog/${post.slug}`} className="card-matrix group animate-matrix-fade-in overflow-hidden" style={{ animationDelay: `${index * 0.1}s` }}>
                                    <div className={`h-40 mb-4 flex items-center justify-center ${isMatrix ? 'bg-matrix-green/5 border border-matrix-green/20' : 'bg-[var(--accent-light)]'}`}>
                                        <span className="text-4xl">✍️</span>
                                    </div>
                                    <h3 className={`font-bold text-lg mb-2 line-clamp-2 transition-all ${isMatrix ? 'text-matrix-green group-hover:neon-glow' : 'text-[var(--text-primary)] group-hover:text-[var(--accent)]'}`}>{post.title}</h3>
                                    <p className={`text-sm line-clamp-2 mb-4 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>{post.excerpt}</p>
                                    <div className={`flex items-center text-sm ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                                        <span className="flex items-center">
                                            <svg className="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            {post.author?.name}
                                        </span>
                                        <span className="mx-2">•</span>
                                        <span className="flex items-center">
                                            <svg className="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {new Date(post.published_at).toLocaleDateString(i18n.language === 'ru' ? 'ru-RU' : 'az-AZ')}
                                        </span>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            {/* CTA */}
            <section className={`relative overflow-hidden ${isMatrix ? 'bg-matrix-darker border-t border-b border-matrix-green/20' : 'bg-gradient-to-r from-indigo-600 via-purple-600 to-cyan-600'}`}>
                {isMatrix && (
                    <div className="absolute inset-0 opacity-20">
                        <div className="absolute inset-0" style={{
                            backgroundImage: 'radial-gradient(circle at 50% 50%, rgba(0,255,65,0.1) 1px, transparent 1px)',
                            backgroundSize: '20px 20px'
                        }}></div>
                    </div>
                )}
                <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 text-center">
                    <h2 className={`text-3xl md:text-4xl lg:text-5xl font-bold mb-6 ${isMatrix ? 'text-matrix-green neon-glow' : 'text-white'}`}>
                        {isMatrix ? <GlitchText>{t('home.cta.title')}</GlitchText> : t('home.cta.title')}
                    </h2>
                    <p className={`text-lg mb-10 max-w-xl mx-auto ${isMatrix ? 'text-matrix-green/70' : 'text-white/80'}`}>
                        {t('home.cta.desc')}
                    </p>
                    <div className="flex flex-col sm:flex-row gap-4 justify-center">
                        <Link to="/register" className="btn-matrix group">
                            {t('home.cta.register')}
                            <svg className="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </Link>
                        <Link to="/courses" className="btn-matrix">
                            {t('home.cta.courses')}
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    );
}
