import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import ReactMarkdown from 'react-markdown';
import remarkGfm from 'remark-gfm';
import { useAuth } from '../../context/AuthContext';
import { useTheme } from '../../context/ThemeContext';
import { useTranslation } from 'react-i18next';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

function DetailSkeleton({ isMatrix }) {
    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div className="lg:col-span-2 space-y-6">
                    <div className={`h-4 w-48 rounded ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} animate-pulse`}></div>
                    <div className={`h-10 w-3/4 rounded ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} animate-pulse`}></div>
                    <div className={`h-4 w-full rounded ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} animate-pulse`}></div>
                    <div className={`h-4 w-5/6 rounded ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} animate-pulse`}></div>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-3 mt-6">
                        {[1,2,3,4].map(i => (
                            <div key={i} className={`h-8 rounded ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} animate-pulse`}></div>
                        ))}
                    </div>
                    <div className="space-y-3 mt-8">
                        {[1,2,3,4,5].map(i => (
                            <div key={i} className={`h-16 rounded ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} animate-pulse`}></div>
                        ))}
                    </div>
                </div>
                <div className="lg:col-span-1">
                    <div className={`h-80 rounded ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'border border-[var(--border-color)] bg-[var(--bg-card)]'} animate-pulse`}></div>
                </div>
            </div>
        </div>
    );
}

export default function CourseDetail() {
    const { slug } = useParams();
    const { user } = useAuth();
    const { isMatrix } = useTheme();
    const { t } = useTranslation();
    const [course, setCourse] = useState(null);
    const [enrolled, setEnrolled] = useState(false);
    const [loading, setLoading] = useState(true);
    const [activeTab, setActiveTab] = useState('overview');
    const [reviews, setReviews] = useState([]);
    const [leaderboard, setLeaderboard] = useState([]);

    useEffect(() => {
        setLoading(true);
        api.get(`/courses/${slug}`).then(({ data }) => {
            setCourse(data);
            // Use enrolled from API, fallback to separate check
            if (data.enrolled !== undefined) {
                setEnrolled(data.enrolled);
            }
            setLoading(false);
        }).catch(() => setLoading(false));
    }, [slug]);

    // Fallback: check my-courses to confirm enrollment
    useEffect(() => {
        if (user && course) {
            api.get('/my-courses').then(({ data }) => {
                const isEnrolled = data.some(c => c.slug === slug);
                if (isEnrolled) {
                    setEnrolled(true);
                }
            }).catch(() => {});
        }
    }, [user, course?.id, slug]);

    useEffect(() => {
        if (course?.id) {
            api.get(`/courses/${slug}/review`).then(({ data }) => {
                setReviews(Array.isArray(data) ? data : data.data || []);
            }).catch(() => {});
            api.get(`/courses/${slug}/leaderboard`).then(({ data }) => {
                setLeaderboard(data);
            }).catch(() => {});
        }
    }, [course?.id, slug]);

    const handleEnroll = async () => {
        try {
            await api.post(`/courses/${slug}/enroll`);
            setEnrolled(true);
            setCourse(prev => prev ? { ...prev, last_lesson: prev.lessons?.[0] ? { slug: prev.lessons[0].slug } : null } : prev);
        } catch (err) {
            if (err.response?.status === 409) {
                setEnrolled(true);
            }
        }
    };

    const parseJsonField = (val) => {
        if (Array.isArray(val)) return val;
        if (typeof val === 'string') {
            try { return JSON.parse(val); } catch { return []; }
        }
        return [];
    };

    const learnItems = parseJsonField(course?.what_you_will_learn);
    const requirements = parseJsonField(course?.requirements);
    const targetAudience = parseJsonField(course?.target_audience);

    if (loading) return <DetailSkeleton isMatrix={isMatrix} />;
    if (!course) return (
        <div className={`text-center py-32 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
            {t('course.notFound', 'Kurs tapılmadı')}
        </div>
    );

    const bgGradient = isMatrix
        ? 'from-matrix-darker via-matrix-dark to-matrix-darker'
        : 'from-[var(--bg-secondary)] via-[var(--bg-primary)] to-[var(--bg-secondary)]';

    const totalDuration = course.duration || (course.lessons_count || 0) * 15;

    const tabs = [
        { id: 'overview', label: t('course.tabs.overview', 'Ümumi baxış') },
        { id: 'curriculum', label: t('course.tabs.curriculum', 'Proqram') },
        { id: 'requirements', label: t('course.tabs.requirements', 'Tələblər') },
        { id: 'reviews', label: t('course.tabs.reviews', 'Rəylər') },
    ];

    return (
        <div className={`min-h-screen bg-gradient-to-b ${bgGradient}`}>
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">
                {/* Breadcrumb */}
                <nav className="flex items-center gap-2 text-xs sm:text-sm mb-6 font-mono tracking-wider">
                    <Link to="/courses" className={`transition-colors ${
                        isMatrix ? 'text-matrix-green/50 hover:text-matrix-green' : 'text-[var(--text-muted)] hover:text-[var(--accent)]'
                    }`}>
                        {t('course.breadcrumb.courses', 'Kurslar')}
                    </Link>
                    <span className={isMatrix ? 'text-matrix-green/30' : 'text-[var(--text-muted)]'}>/</span>
                    <span className={`truncate max-w-[300px] ${
                        isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                    }`}>
                        {course.title}
                    </span>
                </nav>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {/* Main content */}
                    <div className="lg:col-span-2">
                        {/* Hero */}
                        <div className={`relative mb-6 overflow-hidden ${
                            isMatrix ? 'border border-matrix-green/20' : 'rounded-xl shadow-lg'
                        }`}>
                            {course.featured_image && (
                                <div className="relative h-48 md:h-64 overflow-hidden">
                                    <img
                                        src={course.featured_image}
                                        alt={course.title}
                                        className="w-full h-full object-cover"
                                        loading="eager"
                                    />
                                    <div className={`absolute inset-0 ${
                                        isMatrix
                                            ? 'bg-gradient-to-t from-matrix-darker via-matrix-darker/60 to-transparent'
                                            : 'bg-gradient-to-t from-[var(--bg-primary)] via-[var(--bg-primary)]/60 to-transparent'
                                    }`}></div>
                                </div>
                            )}
                            <div className={`p-6 md:p-8 ${!course.featured_image ? 'pt-8' : ''}`}>
                                <h1 className={`text-2xl md:text-4xl font-bold leading-tight mb-3 ${
                                    isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'
                                }`}>
                                    <GlitchText>{course.title}</GlitchText>
                                </h1>
                                <p className={`text-sm md:text-base mb-4 ${
                                    isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'
                                }`}>
                                    {course.description}
                                </p>
                                <div className="flex flex-wrap items-center gap-3 text-xs font-mono">
                                    <span className={`px-2.5 py-1 border ${
                                        isMatrix ? 'border-matrix-green/30 text-matrix-green' : 'border-[var(--accent)] text-[var(--accent)]'
                                    }`}>
                                        {course.level === 'beginner' ? t('course.level.beginner', 'Başlanğıc') : course.level === 'intermediate' ? t('course.level.intermediate', 'Orta') : t('course.level.advanced', 'Qabaqcıl')}
                                    </span>
                                    <span className={isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}>
                                        {Number(course.rating || 0).toFixed(1)}
                                    </span>
                                    <span className={isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}>
                                        {course.students_count || 0} {t('course.students', 'tələbə')}
                                    </span>
                                    <span className={isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}>
                                        {course.lessons_count || 0} {t('course.lessons', 'dərs')}
                                    </span>
                                    <span className={isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}>
                                        {Math.floor(totalDuration / 60)} {t('course.hours', 'saat')}
                                    </span>
                                    {course.language && (
                                        <span className={isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}>
                                            {course.language === 'az' ? 'Azərbaycan' : course.language === 'ru' ? 'Русский' : 'English'}
                                        </span>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Tabs */}
                        <div className={`flex gap-1 mb-6 overflow-x-auto ${
                            isMatrix ? 'border-b border-matrix-green/20' : 'border-b border-[var(--border-color)]'
                        }`}>
                            {tabs.map((tab) => (
                                <button
                                    key={tab.id}
                                    onClick={() => setActiveTab(tab.id)}
                                    className={`px-4 py-3 text-sm font-mono tracking-wider whitespace-nowrap transition-all border-b-2 ${
                                        activeTab === tab.id
                                            ? isMatrix
                                                ? 'text-matrix-green border-matrix-green'
                                                : 'text-[var(--accent)] border-[var(--accent)]'
                                            : isMatrix
                                                ? 'text-matrix-green/50 border-transparent hover:text-matrix-green/80'
                                                : 'text-[var(--text-muted)] border-transparent hover:text-[var(--text-secondary)]'
                                    }`}
                                >
                                    {tab.label}
                                </button>
                            ))}
                        </div>

                        {/* Tab Content */}
                        {activeTab === 'overview' && (
                            <div className="space-y-8">
                                {/* About */}
                                <div>
                                    <h2 className={`text-xl font-bold mb-3 ${
                                        isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                    }`}>{t('course.about', 'KURS HAQQINDA')}</h2>
                                    <div className={`text-sm leading-relaxed lesson-content ${
                                        isMatrix ? 'lesson-content-matrix' : 'lesson-content-calm'
                                    }`}>
                                        <ReactMarkdown
                                            remarkPlugins={[remarkGfm]}
                                            components={{
                                                h2({ children }) {
                                                    return <h2 className={`text-xl font-bold mt-8 mb-4 pb-2 border-b-2 ${isMatrix ? 'text-matrix-green border-matrix-green/20' : 'text-[var(--text-primary)] border-[var(--border-color)]'}`}>{children}</h2>;
                                                },
                                                h3({ children }) {
                                                    return <h3 className={`text-lg font-bold mt-6 mb-3 ${isMatrix ? 'text-matrix-green/90' : 'text-[var(--text-primary)]'}`}>{children}</h3>;
                                                },
                                                h4({ children }) {
                                                    return <h4 className={`font-bold mt-4 mb-2 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-primary)]'}`}>{children}</h4>;
                                                },
                                                p({ children }) {
                                                    return <p className={`mb-4 leading-relaxed ${isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'}`}>{children}</p>;
                                                },
                                                ul({ children }) {
                                                    return <ul className={`space-y-2 mb-4 ${isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'}`}>{children}</ul>;
                                                },
                                                li({ children }) {
                                                    return <li className={`flex items-start gap-2 ${isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'}`}><span className={`mt-1.5 w-1.5 h-1.5 rounded-full flex-shrink-0 ${isMatrix ? 'bg-matrix-green' : 'bg-[var(--accent)]'}`}></span><span>{children}</span></li>;
                                                },
                                                strong({ children }) {
                                                    return <strong className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{children}</strong>;
                                                },
                                                table({ children }) {
                                                    return (
                                                        <div className="overflow-x-auto my-6">
                                                            <table className={`w-full text-sm border-collapse ${isMatrix ? 'border border-matrix-green/20' : 'border border-[var(--border-color)] rounded-lg overflow-hidden'}`}>
                                                                {children}
                                                            </table>
                                                        </div>
                                                    );
                                                },
                                                thead({ children }) {
                                                    return <thead className={isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'}>{children}</thead>;
                                                },
                                                th({ children }) {
                                                    return <th className={`p-3 text-left font-bold whitespace-nowrap text-xs uppercase tracking-wider ${isMatrix ? 'text-matrix-green border-b border-matrix-green/20' : 'text-[var(--text-primary)] border-b border-[var(--border-color)]'}`}>{children}</th>;
                                                },
                                                td({ children }) {
                                                    return <td className={`p-3 ${isMatrix ? 'text-matrix-green/70 border-b border-matrix-green/10' : 'text-[var(--text-secondary)] border-b border-[var(--border-color)]'}`}>{children}</td>;
                                                },
                                                code({ node, className, children, ...props }) {
                                                    const match = /language-(\w+)/.exec(className || '');
                                                    if (match || String(children).includes('\n')) {
                                                        return <pre className={`p-4 overflow-x-auto text-sm ${isMatrix ? 'bg-matrix-darker border border-matrix-green/20 text-matrix-green' : 'bg-[var(--bg-tertiary)] border border-[var(--border-color)] rounded-lg text-[var(--text-primary)]'}`}><code className={`font-mono ${match ? `language-${match[1]}` : ''}`}>{children}</code></pre>;
                                                    }
                                                    return <code className={`px-1.5 py-0.5 text-sm font-mono rounded ${isMatrix ? 'bg-matrix-green/10 text-sky-300' : 'bg-[var(--accent-light)] text-[var(--accent)]'}`} {...props}>{children}</code>;
                                                },
                                                pre({ children }) { return children; },
                                                hr() {
                                                    return <div className={`my-8 border-t-2 ${isMatrix ? 'border-matrix-green/15' : 'border-[var(--border-color)]'}`}></div>;
                                                },
                                                blockquote({ children }) {
                                                    return <blockquote className={`my-6 pl-4 py-3 border-l-4 ${isMatrix ? 'border-matrix-green bg-matrix-green/5 text-matrix-green/80' : 'border-[var(--accent)] bg-[var(--accent-light)] text-[var(--text-secondary)]'}`}>{children}</blockquote>;
                                                },
                                            }}
                                        >
                                            {course.full_description || course.description}
                                        </ReactMarkdown>
                                    </div>
                                </div>

                                {/* What you'll learn */}
                                {learnItems.length > 0 && (
                                    <div>
                                        <h2 className={`text-xl font-bold mb-3 ${
                                            isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                        }`}>{t('course.whatYouWillLearn', 'NƏ ÖYRƏNƏCƏKSİNİZ')}</h2>
                                        <div className="grid grid-cols-1 md:grid-cols-2 gap-2">
                                            {learnItems.map((item, i) => (
                                                <div key={i} className={`flex items-start gap-2 text-sm ${
                                                    isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'
                                                }`}>
                                                    <span className={`mt-0.5 flex-shrink-0 ${
                                                        isMatrix ? 'text-matrix-green' : 'text-[var(--accent)]'
                                                    }`}>✓</span>
                                                    <span>{item}</span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                )}

                                {/* Target audience */}
                                {targetAudience.length > 0 && (
                                    <div>
                                        <h2 className={`text-xl font-bold mb-3 ${
                                            isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                        }`}>{t('course.targetAudience', 'KİMLƏR ÜÇÜNDÜR')}</h2>
                                        <div className="space-y-2">
                                            {targetAudience.map((item, i) => (
                                                <div key={i} className={`flex items-start gap-2 text-sm ${
                                                    isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'
                                                }`}>
                                                    <span className={`mt-0.5 flex-shrink-0 w-1.5 h-1.5 rounded-full ${
                                                        isMatrix ? 'bg-neon-blue' : 'bg-[var(--info)]'
                                                    }`}></span>
                                                    <span>{item}</span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}

                        {activeTab === 'curriculum' && (
                            <div>
                                <h2 className={`text-xl font-bold mb-4 ${
                                    isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                }`}>{t('course.curriculum', 'DƏRS PROQRAMI')}</h2>
                                <div className="space-y-2">
                                    {course.lessons?.map((lesson, i) => (
                                        <div key={lesson.id} className={`flex items-center justify-between p-4 transition-all ${
                                            isMatrix
                                                ? 'border border-matrix-green/20 hover:border-matrix-green/40 hover:bg-matrix-green/5'
                                                : 'border border-[var(--border-color)] hover:border-[var(--accent)] hover:bg-[var(--accent-light)] rounded-lg'
                                        }`}>
                                            <div className="flex items-center gap-3 min-w-0">
                                                <span className={`flex-shrink-0 w-8 h-8 flex items-center justify-center text-sm font-bold border ${
                                                    isMatrix ? 'border-matrix-green text-matrix-green' : 'border-[var(--accent)] text-[var(--accent)]'
                                                }`}>
                                                    {i + 1}
                                                </span>
                                                <div className="min-w-0">
                                                    <p className={`font-bold text-sm truncate ${
                                                        isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                                    }`}>{lesson.title}</p>
                                                    <div className="flex items-center gap-2 mt-0.5">
                                                        <span className={`text-xs ${
                                                            isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'
                                                        }`}>
                                                            {lesson.type === 'video' ? t('course.lessonType.video', 'Video') : lesson.type === 'text' ? t('course.lessonType.text', 'Mətn') : lesson.type === 'coding' ? t('course.lessonType.coding', 'Kod') : t('course.lessonType.quiz', 'Test')}
                                                        </span>
                                                        {lesson.video_duration > 0 && (
                                                            <span className={`text-xs ${
                                                                isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'
                                                            }`}>
                                                                {Math.ceil(lesson.video_duration / 60)} {t('course.min', 'dəq')}
                                                            </span>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                            <div className="flex items-center gap-2 flex-shrink-0 ml-3">
                                                {lesson.is_free && (
                                                    <span className={`px-2 py-0.5 text-xs font-bold ${
                                                        isMatrix ? 'text-neon-green border border-neon-green/30' : 'text-[var(--success)] border border-[var(--success)]'
                                                    }`}>{t('course.free', 'PULSUZ')}</span>
                                                )}
                                                {enrolled && (
                                                    <Link
                                                        to={`/lessons/${lesson.slug}`}
                                                        className={`px-3 py-1.5 text-xs font-bold transition-all ${
                                                            isMatrix
                                                                ? 'text-matrix-green hover:bg-matrix-green/10 border border-matrix-green/30 hover:border-matrix-green'
                                                                : 'text-[var(--accent)] hover:bg-[var(--accent-light)] border border-[var(--accent)]'
                                                        }`}
                                                    >
                                                        {t('course.continue', 'DAVAM ET')} →
                                                    </Link>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                        {activeTab === 'requirements' && (
                            <div className="space-y-8">
                                {requirements.length > 0 && (
                                    <div>
                                        <h2 className={`text-xl font-bold mb-3 ${
                                            isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                        }`}>{t('course.requirements', 'TƏLƏBLƏR')}</h2>
                                        <div className="space-y-2">
                                            {requirements.map((item, i) => (
                                                <div key={i} className={`flex items-start gap-2 text-sm ${
                                                    isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'
                                                }`}>
                                                    <span className={`mt-0.5 flex-shrink-0 w-1.5 h-1.5 rounded-full ${
                                                        isMatrix ? 'bg-neon-purple' : 'bg-[var(--warning)]'
                                                    }`}></span>
                                                    <span>{item}</span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                )}

                                {/* Instructor */}
                                {course.instructor && (
                                    <div>
                                        <h2 className={`text-xl font-bold mb-3 ${
                                            isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                        }`}>{t('course.instructor', 'MÜƏLLİF')}</h2>
                                        <div className={`flex items-center gap-4 p-4 ${
                                            isMatrix ? 'border border-matrix-green/20' : 'border border-[var(--border-color)] rounded-lg'
                                        }`}>
                                            <div className={`w-12 h-12 flex items-center justify-center text-lg font-bold ${
                                                isMatrix ? 'bg-matrix-green/10 text-matrix-green border border-matrix-green/30' : 'bg-[var(--accent-light)] text-[var(--accent)] border border-[var(--accent)]'
                                            }`}>
                                                {course.instructor.name?.charAt(0) || '?'}
                                            </div>
                                            <div>
                                                <p className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                                    {course.instructor.name}
                                                </p>
                                                <p className={`text-sm ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>
                                                    {t('course.instructorRole', 'Kurs müəllifi')}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}

                        {activeTab === 'reviews' && (
                            <div>
                                <h2 className={`text-xl font-bold mb-4 ${
                                    isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                }`}>{t('course.reviews', 'RƏYLƏR')} ({reviews.length})</h2>
                                {reviews.length === 0 ? (
                                    <div className={`text-center py-12 ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                                        <p className="text-4xl mb-3">💬</p>
                                        <p>{t('course.noReviews', 'Hələ rəy yoxdur')}</p>
                                    </div>
                                ) : (
                                    <div className="space-y-4">
                                        {reviews.map((review, i) => (
                                            <div key={i} className={`p-4 ${
                                                isMatrix ? 'border border-matrix-green/20' : 'border border-[var(--border-color)] rounded-lg'
                                            }`}>
                                                <div className="flex items-center gap-3 mb-2">
                                                    <div className={`w-8 h-8 flex items-center justify-center text-xs font-bold ${
                                                        isMatrix ? 'bg-matrix-green/10 text-matrix-green' : 'bg-[var(--accent-light)] text-[var(--accent)]'
                                                    }`}>
                                                        {review.user?.name?.charAt(0) || '?'}
                                                    </div>
                                                    <div>
                                                        <p className={`text-sm font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                                            {review.user?.name || 'Anonymous'}
                                                        </p>
                                                        <div className="flex items-center gap-1">
                                                            {[1,2,3,4,5].map(star => (
                                                                <span key={star} className={`text-xs ${
                                                                    star <= (review.rating || 0) ? 'text-yellow-400' : isMatrix ? 'text-matrix-green/20' : 'text-[var(--text-muted)]'
                                                                }`}>★</span>
                                                            ))}
                                                        </div>
                                                    </div>
                                                </div>
                                                {review.review && (
                                                    <p className={`text-sm ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                                                        {review.review}
                                                    </p>
                                                )}
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>

                    {/* Sidebar */}
                    <div className={`lg:col-span-1 h-fit sticky top-24 overflow-hidden ${
                        isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/80' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-xl shadow-sm'
                    }`}>
                        <div className="p-6">
                            {/* Price */}
                            <div className="text-center mb-6">
                                <div className={`text-3xl font-bold mb-2 ${
                                    isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'
                                }`}>
                                    {course.price > 0 ? `${course.price} AZN` : t('course.freePrice', 'PULSUZ')}
                                </div>
                                {course.subscription_required && (
                                    <p className={`text-sm ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>
                                        {t('course.subscriptionRequired', 'Abunəlik tələb olunur')}
                                    </p>
                                )}
                            </div>

                            {/* CTA */}
                            {!user ? (
                                <Link to="/login" className={`block text-center py-3 font-bold tracking-wider transition-all ${
                                    isMatrix
                                        ? 'bg-matrix-green text-matrix-darker hover:bg-matrix-green/90 border border-matrix-green'
                                        : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-lg'
                                }`}>
                                    {t('course.loginToEnroll', 'DAXİL OL VƏ YAZIL')}
                                </Link>
                            ) : !enrolled ? (
                                <button onClick={handleEnroll} className={`w-full py-3 font-bold tracking-wider transition-all ${
                                    isMatrix
                                        ? 'bg-matrix-green text-matrix-darker hover:bg-matrix-green/90 border border-matrix-green'
                                        : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-lg'
                                }`}>
                                    {t('course.enroll', 'KURSA YAZIL')}
                                </button>
                            ) : (
                                <Link to={course.last_lesson ? `/lessons/${course.last_lesson.slug}` : `/lessons/${course.lessons?.[0]?.slug}`} className={`block text-center py-3 font-bold tracking-wider transition-all ${
                                    isMatrix
                                        ? 'bg-matrix-green text-matrix-darker hover:bg-matrix-green/90 border border-matrix-green'
                                        : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-lg'
                                }`}>
                                    {t('course.continueLearning', 'DAVAM ET')} →
                                </Link>
                            )}

                            {/* Quick stats */}
                            <div className={`mt-6 space-y-3 text-sm ${
                                isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'
                            }`}>
                                <div className="flex items-center justify-between">
                                    <span>{t('course.stats.duration', 'Müddət')}</span>
                                    <span className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        {Math.floor(totalDuration / 60)} {t('course.stats.hours', 'saat')} {totalDuration % 60} {t('course.stats.min', 'dəq')}
                                    </span>
                                </div>
                                <div className="flex items-center justify-between">
                                    <span>{t('course.stats.lessons', 'Dərslər')}</span>
                                    <span className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        {course.lessons_count || course.lessons?.length || 0}
                                    </span>
                                </div>
                                <div className="flex items-center justify-between">
                                    <span>{t('course.stats.students', 'Tələbələr')}</span>
                                    <span className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        {course.students_count || 0}
                                    </span>
                                </div>
                                <div className="flex items-center justify-between">
                                    <span>{t('course.stats.level', 'Səviyyə')}</span>
                                    <span className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        {course.level === 'beginner' ? t('course.level.beginner', 'Başlanğıc') : course.level === 'intermediate' ? t('course.level.intermediate', 'Orta') : t('course.level.advanced', 'Qabaqcıl')}
                                    </span>
                                </div>
                                <div className="flex items-center justify-between">
                                    <span>{t('course.stats.language', 'Dil')}</span>
                                    <span className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        {course.language === 'az' ? 'Azərbaycan' : course.language === 'ru' ? 'Русский' : 'English'}
                                    </span>
                                </div>
                            </div>

                            {/* Technologies */}
                            {course.technologies?.length > 0 && (
                                <div className="mt-6">
                                    <h3 className={`text-xs font-mono tracking-widest uppercase mb-2 ${
                                        isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'
                                    }`}>{t('course.technologies', 'TEXNOLOGIYALAR')}</h3>
                                    <div className="flex flex-wrap gap-1.5">
                                        {course.technologies.map((tech) => (
                                            <span key={tech.id} className={`px-2.5 py-1 text-xs font-bold tracking-wider ${
                                                isMatrix
                                                    ? 'border border-matrix-green/30 text-matrix-green/70'
                                                    : 'border border-[var(--border-color)] text-[var(--text-secondary)] rounded'
                                            }`}>
                                                {tech.name}
                                            </span>
                                        ))}
                                    </div>
                                </div>
                            )}

                            {/* Leaderboard */}
                            {leaderboard.length > 0 && (
                                <div className="mt-6">
                                    <h3 className={`text-xs font-mono tracking-widest uppercase mb-3 ${
                                        isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'
                                    }`}>
                                        {t('course.leaderboard', 'TOP-3 TƏLƏBƏ')}
                                    </h3>
                                    <div className="space-y-2">
                                        {leaderboard.map((entry) => (
                                            <div key={entry.user.id} className={`flex items-center gap-3 p-2.5 ${
                                                isMatrix ? 'border border-matrix-green/10' : 'border border-[var(--border-color)] rounded-lg'
                                            }`}>
                                                <div className={`w-8 h-8 flex items-center justify-center text-sm font-bold flex-shrink-0 ${
                                                    entry.rank === 1
                                                        ? isMatrix ? 'bg-matrix-green/20 text-matrix-green' : 'bg-yellow-100 text-yellow-600'
                                                        : entry.rank === 2
                                                        ? isMatrix ? 'bg-matrix-green/10 text-matrix-green/70' : 'bg-gray-100 text-gray-500'
                                                        : isMatrix ? 'bg-matrix-green/5 text-matrix-green/50' : 'bg-orange-50 text-orange-400'
                                                }`}>
                                                    {entry.rank === 1 ? '🥇' : entry.rank === 2 ? '🥈' : '🥉'}
                                                </div>
                                                <div className="flex-1 min-w-0">
                                                    <div className="flex items-center gap-1.5">
                                                        <span className={`text-xs font-bold truncate ${
                                                            isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                                        }`}>
                                                            {entry.user.name}
                                                        </span>
                                                        <span className="text-xs">{entry.rank_icon}</span>
                                                    </div>
                                                    <div className={`text-[10px] ${
                                                        isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'
                                                    }`}>
                                                        Lvl {entry.level} · {entry.progress}%
                                                    </div>
                                                </div>
                                                <div className={`w-16 h-1.5 ${
                                                    isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'
                                                }`}>
                                                    <div
                                                        className={`h-full ${entry.completed
                                                            ? isMatrix ? 'bg-matrix-green' : 'bg-[var(--success)]'
                                                            : isMatrix ? 'bg-matrix-green/60' : 'bg-[var(--accent)]'
                                                        }`}
                                                        style={{ width: `${Math.min(entry.progress, 100)}%` }}
                                                    />
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
