import React, { useEffect, useState, useMemo, useCallback } from 'react';
import { useParams, Link, useNavigate } from 'react-router-dom';
import ReactMarkdown from 'react-markdown';
import remarkGfm from 'remark-gfm';
import { useTranslation } from 'react-i18next';
import { useTheme } from '../../context/ThemeContext';
import api from '../../utils/api';
import QuizComponent from '../../components/QuizComponent';
import ExerciseTrainer from '../../components/ExerciseTrainer';

const LESSON_IMAGES = {
    'html': 'https://images.unsplash.com/photo-1621839673705-6617adf9e890?w=1200&h=600&fit=crop',
    'css': 'https://images.unsplash.com/photo-1523432043731-5e0777b1fe38?w=1200&h=600&fit=crop',
    'php': 'https://images.unsplash.com/photo-1597733336794-12d05021d510?w=1200&h=600&fit=crop',
    'javascript': 'https://images.unsplash.com/photo-1627398242454-45a1465c2479?w=1200&h=600&fit=crop',
    'laravel': 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1200&h=600&fit=crop',
    'react': 'https://images.unsplash.com/photo-1633356122102-3fe601e05bd2?w=1200&h=600&fit=crop',
    'python': 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=1200&h=600&fit=crop',
    'quiz': 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=1200&h=600&fit=crop',
    'default': 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&h=600&fit=crop',
};

const LANG_COLORS = {
    php: '#777BB4',
    javascript: '#F7DF1E',
    bash: '#4EAA25',
    blade: '#F05340',
    python: '#3776AB',
    html: '#E34F26',
    css: '#1572B6',
    sql: '#4479A1',
    json: '#292929',
    env: '#FF6C37',
    jsx: '#61DAFB',
    js: '#F7DF1E',
    ts: '#3178C6',
    tsx: '#3178C6',
};

function getLessonImage(lesson) {
    if (lesson.type === 'quiz') return LESSON_IMAGES['quiz'];
    const title = (lesson.title || '').toLowerCase();
    const course = (lesson.course?.title || '').toLowerCase();
    if (title.includes('html') || course.includes('html')) return LESSON_IMAGES['html'];
    if (title.includes('css') || course.includes('css')) return LESSON_IMAGES['css'];
    if (title.includes('php') || course.includes('php')) return LESSON_IMAGES['php'];
    if (title.includes('laravel') || course.includes('laravel')) return LESSON_IMAGES['laravel'];
    if (title.includes('react') || course.includes('react')) return LESSON_IMAGES['react'];
    if (title.includes('python') || course.includes('python')) return LESSON_IMAGES['python'];
    if (title.includes('javascript') || title.includes('js') || course.includes('javascript') || course.includes('js')) return LESSON_IMAGES['javascript'];
    return LESSON_IMAGES['default'];
}

function extractHeadings(markdown) {
    if (!markdown) return [];
    const headingRegex = /^(#{2,3})\s+(.+)$/gm;
    const headings = [];
    let match;
    while ((match = headingRegex.exec(markdown)) !== null) {
        headings.push({
            level: match[1].length,
            text: match[2].trim(),
            id: match[2].trim().toLowerCase().replace(/[^\w\s-]/g, '').replace(/\s+/g, '-'),
        });
    }
    return headings;
}

function CodeBlock({ className, children, language }) {
    const [copied, setCopied] = useState(false);
    const { isMatrix } = useTheme();
    const codeString = String(children).replace(/\n$/, '');
    const handleCopy = useCallback(() => {
        navigator.clipboard.writeText(codeString);
        setCopied(true);
        setTimeout(() => setCopied(false), 2000);
    }, [codeString]);
    const langClass = language || (className?.replace('language-', '') || '');
    const langColor = LANG_COLORS[langClass] || LANG_COLORS['php'];

    return (
        <div className={`group relative my-6 overflow-hidden ${
            isMatrix
                ? 'border border-matrix-green/30 bg-[#0a0f0a]'
                : 'border border-[var(--border-color)] bg-[#1e1e2e] rounded-xl'
        }`}>
            <div className={`flex items-center justify-between px-4 py-2.5 border-b ${
                isMatrix ? 'border-matrix-green/15 bg-[#0d120d]' : 'border-white/10 bg-[#181825]'
            }`}>
                <div className="flex items-center gap-2.5">
                    <div className="flex gap-1.5">
                        <span className="w-3 h-3 rounded-full bg-[#ff5f57]"></span>
                        <span className="w-3 h-3 rounded-full bg-[#febc2e]"></span>
                        <span className="w-3 h-3 rounded-full bg-[#28c840]"></span>
                    </div>
                    <span className="w-2 h-2 rounded-full ml-2" style={{ backgroundColor: langColor }}></span>
                    <span className="font-mono text-xs uppercase tracking-wider text-white/50">{langClass || 'code'}</span>
                </div>
                <button
                    onClick={handleCopy}
                    className="flex items-center gap-1.5 px-3 py-1.5 text-xs font-mono text-white/40 hover:text-white/80 hover:bg-white/10 rounded transition-all"
                >
                    {copied ? (
                        <>
                            <svg className="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                            </svg>
                            <span className="text-emerald-400">Copied!</span>
                        </>
                    ) : (
                        <>
                            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Copy
                        </>
                    )}
                </button>
            </div>
            <pre className="p-5 overflow-x-auto text-sm leading-relaxed m-0">
                <code className={`font-mono text-white/90 ${langClass ? `language-${langClass}` : ''}`}>
                    {codeString}
                </code>
            </pre>
        </div>
    );
}

function LessonSkeleton() {
    const { isMatrix } = useTheme();
    return (
        <div className="max-w-5xl mx-auto px-4 py-8">
            <div className="space-y-6 animate-pulse">
                <div className={`h-4 w-48 ${isMatrix ? 'bg-matrix-green/10' : 'bg-gray-200'} rounded`}></div>
                <div className={`h-72 ${isMatrix ? 'bg-matrix-green/5' : 'bg-gray-200'} rounded-xl`}></div>
                <div className={`h-8 w-3/4 ${isMatrix ? 'bg-matrix-green/10' : 'bg-gray-200'} rounded`}></div>
                <div className="space-y-3">
                    <div className={`h-4 w-full ${isMatrix ? 'bg-matrix-green/10' : 'bg-gray-200'} rounded`}></div>
                    <div className={`h-4 w-5/6 ${isMatrix ? 'bg-matrix-green/10' : 'bg-gray-200'} rounded`}></div>
                    <div className={`h-4 w-4/6 ${isMatrix ? 'bg-matrix-green/10' : 'bg-gray-200'} rounded`}></div>
                </div>
            </div>
        </div>
    );
}

export default function LessonView() {
    const { slug } = useParams();
    const navigate = useNavigate();
    const { t } = useTranslation();
    const { isMatrix } = useTheme();
    const [lesson, setLesson] = useState(null);
    const [loading, setLoading] = useState(true);
    const [activeHeading, setActiveHeading] = useState('');
    const [showToc, setShowToc] = useState(false);
    const [exercisePassed, setExercisePassed] = useState(false);
    const [quizPassed, setQuizPassed] = useState(false);
    const [readProgress, setReadProgress] = useState(0);

    useEffect(() => {
        setLoading(true);
        api.get(`/lessons/${slug}`).then(({ data }) => {
            setLesson(data);
            setLoading(false);
            window.scrollTo({ top: 0, behavior: 'smooth' });
            // Track lesson visit to update last_lesson_id
            api.post(`/lessons/${slug}/progress`).catch(() => {});
        }).catch(() => setLoading(false));
    }, [slug]);

    useEffect(() => {
        if (!lesson?.content) return;
        const handleScroll = () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            setReadProgress(docHeight > 0 ? Math.min((scrollTop / docHeight) * 100, 100) : 0);

            const headings = document.querySelectorAll('h2, h3');
            let current = '';
            headings.forEach((heading) => {
                if (heading.getBoundingClientRect().top <= 120) {
                    current = heading.id;
                }
            });
            setActiveHeading(current);
        };
        window.addEventListener('scroll', handleScroll);
        return () => window.removeEventListener('scroll', handleScroll);
    }, [lesson?.content]);

    const handleComplete = useCallback(async () => {
        try {
            await api.post(`/lessons/${slug}/complete`);
            if (lesson.next) {
                navigate(`/lessons/${lesson.next.slug}`);
            }
        } catch (err) {}
    }, [slug, lesson?.next, navigate]);

    const handleNext = useCallback(async () => {
        try {
            await api.post(`/lessons/${slug}/complete`);
        } catch (err) {}
        if (lesson.next) {
            navigate(`/lessons/${lesson.next.slug}`);
        }
    }, [slug, lesson?.next, navigate]);

    const headings = useMemo(() => extractHeadings(lesson?.content), [lesson?.content]);

    if (loading) return <LessonSkeleton />;
    if (!lesson) return (
        <div className={`text-center py-32 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
            <p className="text-5xl mb-4">📚</p>
            <p className="text-lg font-bold mb-2">Урок не найден</p>
            <Link to="/courses" className={`text-sm ${isMatrix ? 'text-matrix-green hover:text-matrix-green' : 'text-[var(--accent)] hover:text-[var(--accent-hover)]'}`}>
                {t('lesson.breadcrumb.courses')} →
            </Link>
        </div>
    );

    const isQuiz = lesson.type === 'quiz';
    let quizData = null;
    if (isQuiz && lesson.quiz) quizData = lesson.quiz;
    else if (isQuiz && lesson.content) { try { quizData = JSON.parse(lesson.content); } catch {} }

    const bgGradient = isMatrix
        ? 'from-matrix-darker via-matrix-dark to-matrix-darker'
        : 'from-[var(--bg-secondary)] via-[var(--bg-primary)] to-[var(--bg-secondary)]';

    const lessonTypeLabel = isQuiz ? 'Quiz' : lesson.type === 'video' ? 'Video' : lesson.type === 'coding' ? 'Practice' : 'Lesson';
    const lessonTypeColor = isQuiz
        ? isMatrix ? 'border-sky-400 text-sky-400 bg-sky-400/10' : 'border-blue-500 text-blue-500 bg-blue-50'
        : lesson.type === 'video'
            ? isMatrix ? 'border-purple-400 text-purple-400 bg-purple-400/10' : 'border-amber-500 text-amber-500 bg-amber-50'
            : lesson.type === 'coding'
                ? isMatrix ? 'border-emerald-400 text-emerald-400 bg-emerald-400/10' : 'border-indigo-500 text-indigo-500 bg-indigo-50'
                : isMatrix ? 'border-matrix-green text-matrix-green bg-matrix-green/10' : 'border-[var(--accent)] text-[var(--accent)] bg-[var(--accent-light)]';

    return (
        <div className={`min-h-screen bg-gradient-to-b ${bgGradient}`}>
            {/* Reading Progress Bar */}
            {!isQuiz && (
                <div className="fixed top-0 left-0 right-0 z-50 h-1 bg-black/20">
                    <div
                        className={`h-full transition-all duration-150 ${isMatrix ? 'bg-matrix-green' : 'bg-[var(--accent)]'}`}
                        style={{ width: `${readProgress}%` }}
                    ></div>
                </div>
            )}

            <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">
                {/* Breadcrumb */}
                <nav className="flex items-center gap-2 text-xs sm:text-sm mb-6 font-mono tracking-wider">
                    <Link to="/courses" className={`transition-colors ${isMatrix ? 'text-matrix-green/50 hover:text-matrix-green' : 'text-[var(--text-muted)] hover:text-[var(--accent)]'}`}>
                        {t('lesson.breadcrumb.courses')}
                    </Link>
                    <span className={isMatrix ? 'text-matrix-green/30' : 'text-[var(--text-muted)]'}>/</span>
                    <Link to={`/courses/${lesson.course?.slug}`} className={`transition-colors truncate max-w-[200px] ${isMatrix ? 'text-matrix-green/50 hover:text-matrix-green' : 'text-[var(--text-muted)] hover:text-[var(--accent)]'}`}>
                        {lesson.course?.title}
                    </Link>
                    <span className={isMatrix ? 'text-matrix-green/30' : 'text-[var(--text-muted)]'}>/</span>
                    <span className={`truncate max-w-[200px] ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                        {lesson.title}
                    </span>
                </nav>

                {/* Hero Section */}
                <div className={`relative mb-10 overflow-hidden ${
                    isMatrix ? 'border border-matrix-green/20' : 'rounded-2xl shadow-xl'
                }`}>
                    <div className="relative h-56 md:h-80 overflow-hidden">
                        <img
                            src={getLessonImage(lesson)}
                            alt={lesson.title}
                            className="w-full h-full object-cover transition-transform duration-700 hover:scale-105"
                            loading="eager"
                        />
                        <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    </div>

                    {/* Type Badge */}
                    <div className={`absolute top-5 left-5 px-4 py-2 text-xs font-mono tracking-widest uppercase border backdrop-blur-sm ${lessonTypeColor}`}>
                        <span className="flex items-center gap-2">
                            {isQuiz ? (
                                <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                            ) : lesson.type === 'video' ? (
                                <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            ) : lesson.type === 'coding' ? (
                                <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                            ) : (
                                <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            )}
                            {lessonTypeLabel}
                        </span>
                    </div>

                    {/* Title Overlay */}
                    <div className="absolute bottom-0 left-0 right-0 p-6 md:p-10">
                        <h1 className="text-2xl md:text-4xl font-bold leading-tight mb-3 text-white">
                            {lesson.title}
                        </h1>
                        {lesson.description && (
                            <p className="text-sm md:text-base text-white/70 max-w-2xl">
                                {lesson.description}
                            </p>
                        )}
                        <div className="flex flex-wrap items-center gap-4 mt-4 text-xs font-mono text-white/50">
                            <span className="flex items-center gap-1.5">
                                <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {Math.ceil((lesson.content?.length || 0) / 2000)} min read
                            </span>
                            {headings.length > 0 && (
                                <span className="flex items-center gap-1.5">
                                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h7" /></svg>
                                    {headings.length} sections
                                </span>
                            )}
                            {lesson.course?.title && (
                                <Link to={`/courses/${lesson.course.slug}`} className="flex items-center gap-1.5 hover:text-white/80 transition-colors">
                                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                    {lesson.course.title}
                                </Link>
                            )}
                        </div>
                    </div>
                </div>

                <div className="flex gap-10 relative">
                    {/* Main Content */}
                    <div className="flex-1 min-w-0">
                        {/* Video Player */}
                        {lesson.video_url && (
                            <div className={`mb-10 overflow-hidden ${
                                isMatrix ? 'border border-matrix-green/20' : 'rounded-2xl shadow-xl'
                            }`}>
                                <div className="aspect-video bg-black">
                                    <iframe
                                        src={lesson.video_url.replace('watch?v=', 'embed/')}
                                        className="w-full h-full"
                                        title={lesson.title}
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowFullScreen
                                    ></iframe>
                                </div>
                            </div>
                        )}

                        {/* Quiz */}
                        {lesson.quiz?.id ? (
                            <div className={`p-6 md:p-10 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'rounded-2xl shadow-xl bg-[var(--bg-card)]'}`}>
                                <QuizComponent
                                    quizId={lesson.quiz.id}
                                    nextLessonSlug={lesson.next?.slug || null}
                                    lessonSlug={lesson.slug}
                                    onComplete={() => setQuizPassed(true)}
                                />
                            </div>
                        ) : (
                            <article className={`lesson-content ${isMatrix ? 'lesson-content-matrix' : 'lesson-content-calm'}`}>
                                <ReactMarkdown
                                    remarkPlugins={[remarkGfm]}
                                    components={{
                                        code({ node, className, children, ...props }) {
                                            const match = /language-(\w+)/.exec(className || '');
                                            const isBlock = !className || (className && !className.includes('language-'));
                                            if (match || (isBlock && String(children).includes('\n'))) {
                                                return <CodeBlock className={className} language={match?.[1] || 'text'}>{children}</CodeBlock>;
                                            }
                                            return (
                                                <code className={`px-2 py-0.5 text-sm font-mono rounded ${
                                                    isMatrix ? 'bg-matrix-green/10 text-sky-300' : 'bg-[var(--accent-light)] text-[var(--accent)]'
                                                }`} {...props}>
                                                    {children}
                                                </code>
                                            );
                                        },
                                        pre({ children }) { return children; },
                                        h2({ children, ...props }) {
                                            const id = String(children).toLowerCase().replace(/[^\w\s-]/g, '').replace(/\s+/g, '-');
                                            return (
                                                <h2 id={id} className={`group flex items-center gap-2 text-xl md:text-2xl font-bold mt-12 mb-5 pb-3 border-b-2 ${
                                                    isMatrix ? 'text-matrix-green border-matrix-green/20' : 'text-[var(--text-primary)] border-[var(--border-color)]'
                                                }`}>
                                                    <span className={`w-1 h-6 rounded-full ${isMatrix ? 'bg-matrix-green' : 'bg-[var(--accent)]'}`}></span>
                                                    {children}
                                                    <a href={`#${id}`} className={`opacity-0 group-hover:opacity-100 transition-opacity text-sm ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>#</a>
                                                </h2>
                                            );
                                        },
                                        h3({ children, ...props }) {
                                            const id = String(children).toLowerCase().replace(/[^\w\s-]/g, '').replace(/\s+/g, '-');
                                            return (
                                                <h3 id={id} className={`group flex items-center gap-2 text-lg font-bold mt-8 mb-3 ${
                                                    isMatrix ? 'text-matrix-green/90' : 'text-[var(--text-primary)]'
                                                }`}>
                                                    <span className={`w-1 h-4 rounded-full ${isMatrix ? 'bg-matrix-green/60' : 'bg-[var(--accent)]/60'}`}></span>
                                                    {children}
                                                    <a href={`#${id}`} className={`opacity-0 group-hover:opacity-100 transition-opacity text-xs ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>#</a>
                                                </h3>
                                            );
                                        },
                                        h4({ children }) {
                                            return <h4 className={`font-bold mt-6 mb-2 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-primary)]'}`}>{children}</h4>;
                                        },
                                        p({ children }) {
                                            return <p className={`mb-5 leading-relaxed text-[15px] ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>{children}</p>;
                                        },
                                        ul({ children }) {
                                            return <ul className={`space-y-2.5 mb-5 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>{children}</ul>;
                                        },
                                        ol({ children }) {
                                            return <ol className={`space-y-2.5 mb-5 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>{children}</ol>;
                                        },
                                        li({ children }) {
                                            return (
                                                <li className={`flex items-start gap-2.5 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>
                                                    <span className={`mt-2 w-1.5 h-1.5 rounded-full flex-shrink-0 ${isMatrix ? 'bg-matrix-green' : 'bg-[var(--accent)]'}`}></span>
                                                    <span className="text-[15px]">{children}</span>
                                                </li>
                                            );
                                        },
                                        strong({ children }) {
                                            return <strong className={`font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{children}</strong>;
                                        },
                                        em({ children }) {
                                            return <em className={isMatrix ? 'text-matrix-green/70' : ''}>{children}</em>;
                                        },
                                        a({ href, children }) {
                                            return (
                                                <a href={href} className={`inline-flex items-center gap-1 font-medium underline underline-offset-4 decoration-1 transition-all ${isMatrix ? 'text-sky-400 hover:text-matrix-green' : 'text-[var(--accent)] hover:text-[var(--accent-hover)]'}`} target="_blank" rel="noreferrer">
                                                    {children}
                                                    <svg className="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                    </svg>
                                                </a>
                                            );
                                        },
                                        table({ children }) {
                                            return (
                                                <div className="overflow-x-auto my-8">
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
                                            return (
                                                <th className={`p-3.5 text-left font-bold whitespace-nowrap ${isMatrix ? 'text-matrix-green border-b border-matrix-green/20' : 'text-[var(--text-primary)] border-b border-[var(--border-color)]'}`}>
                                                    {children}
                                                </th>
                                            );
                                        },
                                        td({ children }) {
                                            return (
                                                <td className={`p-3.5 ${isMatrix ? 'text-matrix-green/70 border-b border-matrix-green/10' : 'text-[var(--text-secondary)] border-b border-[var(--border-color)]'}`}>
                                                    {children}
                                                </td>
                                            );
                                        },
                                        hr() {
                                            return <div className={`my-10 border-t-2 ${isMatrix ? 'border-matrix-green/15' : 'border-[var(--border-color)]'}`}></div>;
                                        },
                                        blockquote({ children }) {
                                            return (
                                                <blockquote className={`my-8 pl-5 py-4 border-l-4 ${isMatrix ? 'border-matrix-green bg-matrix-green/5 text-matrix-green/80' : 'border-[var(--accent)] bg-[var(--accent-light)] text-[var(--text-secondary)]'}`}>
                                                    {children}
                                                </blockquote>
                                            );
                                        },
                                    }}
                                >
                                    {lesson.content}
                                </ReactMarkdown>
                            </article>
                        )}

                        {/* Exercise Trainer */}
                        {lesson.exercises?.length > 0 && (
                            <div className={`mt-10 overflow-hidden ${isMatrix ? 'border border-matrix-green/20' : 'rounded-2xl shadow-xl'}`}>
                                <div className={`px-6 py-5 flex items-center justify-between ${isMatrix ? 'border-b border-matrix-green/20 bg-matrix-darker/50' : 'bg-[var(--bg-card)]'}`}>
                                    <h3 className={`font-bold text-lg tracking-wider flex items-center gap-3 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                        <span className={`w-10 h-10 flex items-center justify-center ${isMatrix ? 'bg-matrix-green/10 border border-matrix-green/30' : 'bg-[var(--accent-light)]'}`}>
                                            <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                            </svg>
                                        </span>
                                        Practice Exercise
                                    </h3>
                                    <span className={`text-xs font-mono ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                                        {lesson.exercises.length} exercise{lesson.exercises.length > 1 ? 's' : ''}
                                    </span>
                                </div>
                                <div style={{ height: '600px' }}>
                                    <ExerciseTrainer exerciseId={lesson.exercises[0].id} onPassed={() => setExercisePassed(true)} />
                                </div>
                            </div>
                        )}

                        {/* Resources */}
                        {lesson.resources?.length > 0 && (
                            <div className={`mt-10 p-6 md:p-8 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'rounded-2xl shadow-xl bg-[var(--bg-card)]'}`}>
                                <h3 className={`font-bold text-lg mb-5 tracking-wider flex items-center gap-3 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                    <span className={`w-10 h-10 flex items-center justify-center ${isMatrix ? 'bg-matrix-green/10 border border-matrix-green/30' : 'bg-[var(--accent-light)]'}`}>
                                        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                        </svg>
                                    </span>
                                    {t('lesson.resources')}
                                </h3>
                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    {lesson.resources.map((r) => (
                                        <a key={r.id} href={r.path} className={`flex items-center gap-4 p-4 text-sm transition-all group ${isMatrix ? 'border border-matrix-green/20 hover:border-matrix-green hover:bg-matrix-green/5' : 'border border-[var(--border-color)] hover:border-[var(--accent)] hover:bg-[var(--accent-light)] rounded-xl'}`}>
                                            <span className={`flex-shrink-0 w-10 h-10 flex items-center justify-center text-lg ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--accent-light)]'}`}>📎</span>
                                            <div className="min-w-0">
                                                <p className={`font-medium truncate ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{r.title}</p>
                                                <p className={`text-xs truncate mt-0.5 ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>{r.path}</p>
                                            </div>
                                        </a>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* Navigation */}
                        {(!isQuiz || quizPassed) && (
                            <div className={`mt-12 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/30' : 'rounded-2xl bg-[var(--bg-secondary)] shadow-lg'}`}>
                                {/* Exercise warning */}
                                {lesson.exercises?.length > 0 && !exercisePassed && (
                                    <div className={`px-6 py-4 text-sm font-mono ${isMatrix ? 'bg-amber-400/10 text-amber-400 border-b border-amber-400/20' : 'bg-amber-50 text-amber-700 border-b border-amber-200 rounded-t-2xl'}`}>
                                        Complete the exercise above before moving to the next lesson.
                                    </div>
                                )}
                                <div className="p-6">
                                    <div className="flex items-center justify-between gap-4">
                                        <div className="flex-1">
                                            {lesson.previous && (
                                                <Link to={`/lessons/${lesson.previous.slug}`} className={`group flex items-center gap-3 px-5 py-4 text-sm font-mono transition-all ${isMatrix ? 'text-matrix-green/70 hover:text-matrix-green border border-matrix-green/30 hover:border-matrix-green hover:bg-matrix-green/5' : 'text-[var(--text-secondary)] hover:text-[var(--accent)] border border-[var(--border-color)] hover:border-[var(--accent)] hover:bg-[var(--accent-light)] rounded-xl'}`}>
                                                    <svg className="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
                                                    </svg>
                                                    <div className="min-w-0">
                                                        <p className="text-[10px] uppercase tracking-widest opacity-50 mb-0.5">{t('lesson.prev')}</p>
                                                        <p className="truncate text-xs opacity-70">{lesson.previous.title}</p>
                                                    </div>
                                                </Link>
                                            )}
                                        </div>
                                        <div className="flex-1 text-right">
                                            {lesson.next ? (
                                                lesson.exercises?.length > 0 && !exercisePassed ? (
                                                    <span className={`inline-flex items-center gap-2 px-6 py-4 text-sm font-mono opacity-40 cursor-not-allowed ${isMatrix ? 'border border-matrix-green/30 text-matrix-green/50' : 'border border-[var(--border-color)] text-[var(--text-muted)] rounded-xl'}`}>
                                                        <span>{t('lesson.completeNext')}</span>
                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                                        </svg>
                                                    </span>
                                                ) : (
                                                    <button onClick={handleNext} className={`group inline-flex items-center gap-3 px-6 py-4 text-sm font-mono transition-all cursor-pointer ${isMatrix ? 'btn-matrix' : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-xl'}`}>
                                                        <div className="text-right">
                                                            <p className="text-[10px] uppercase tracking-widest opacity-70 mb-0.5">{t('lesson.next')}</p>
                                                            <p className="text-xs opacity-80">{lesson.next.title}</p>
                                                        </div>
                                                        <svg className="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                                        </svg>
                                                    </button>
                                                )
                                            ) : (
                                                <button onClick={handleComplete} className={`inline-flex items-center gap-2 px-8 py-4 text-sm font-mono transition-all ${isMatrix ? 'btn-matrix' : 'bg-[var(--success)] text-white hover:bg-[var(--success)]/90 rounded-xl'}`}>
                                                    <span>{t('lesson.complete')}</span>
                                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </button>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>

                    {/* Sidebar / TOC */}
                    {headings.length > 0 && !isQuiz && (
                        <aside className="hidden xl:block w-72 flex-shrink-0">
                            <div className={`sticky top-28 p-6 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/80' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-2xl shadow-sm'}`}>
                                <h4 className={`text-xs font-mono tracking-widest uppercase mb-5 flex items-center gap-2 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h7" />
                                    </svg>
                                    {t('blog.toc', 'На этой странице')}
                                </h4>
                                <nav className="space-y-0.5">
                                    {headings.map((heading, i) => (
                                        <a
                                            key={i}
                                            href={`#${heading.id}`}
                                            className={`block py-2 text-xs font-mono leading-tight transition-all border-l-2 ${
                                                activeHeading === heading.id
                                                    ? isMatrix ? 'text-matrix-green border-matrix-green pl-3 bg-matrix-green/5' : 'text-[var(--accent)] border-[var(--accent)] pl-3 bg-[var(--accent-light)]'
                                                    : isMatrix ? 'text-matrix-green/50 border-transparent hover:text-matrix-green/80 hover:border-matrix-green/50 pl-3' : 'text-[var(--text-muted)] border-transparent hover:text-[var(--text-secondary)] hover:border-[var(--border-hover)] pl-3'
                                            } ${heading.level === 3 ? 'pl-7' : ''}`}
                                            onClick={(e) => {
                                                e.preventDefault();
                                                document.getElementById(heading.id)?.scrollIntoView({ behavior: 'smooth' });
                                            }}
                                        >
                                            {heading.text}
                                        </a>
                                    ))}
                                </nav>
                            </div>
                        </aside>
                    )}
                </div>
            </div>

            {/* Mobile TOC Toggle */}
            {headings.length > 0 && !isQuiz && (
                <div className="xl:hidden fixed bottom-6 right-6 z-40">
                    <button
                        onClick={() => setShowToc(!showToc)}
                        className={`w-14 h-14 flex items-center justify-center shadow-xl transition-all ${isMatrix ? 'bg-matrix-darker border border-matrix-green text-matrix-green hover:bg-matrix-green/10' : 'bg-white border border-[var(--accent)] text-[var(--accent)] hover:bg-[var(--accent-light)] rounded-full'}`}
                    >
                        <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                    </button>
                    {showToc && (
                        <>
                            <div className="fixed inset-0 bg-black/50 backdrop-blur-sm" onClick={() => setShowToc(false)}></div>
                            <div className={`absolute bottom-20 right-0 w-72 p-5 shadow-2xl ${isMatrix ? 'bg-matrix-darker border border-matrix-green/30' : 'bg-white border border-[var(--border-color)] rounded-2xl'}`}>
                                <h4 className={`text-xs font-mono tracking-widest uppercase mb-4 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                                    {t('blog.toc', 'На этой странице')}
                                </h4>
                                <nav className="space-y-1 max-h-[50vh] overflow-y-auto">
                                    {headings.map((heading, i) => (
                                        <a
                                            key={i}
                                            href={`#${heading.id}`}
                                            className={`block py-2 text-xs font-mono leading-tight ${isMatrix ? 'text-matrix-green/70 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'} ${heading.level === 3 ? 'pl-5' : ''}`}
                                            onClick={(e) => {
                                                e.preventDefault();
                                                document.getElementById(heading.id)?.scrollIntoView({ behavior: 'smooth' });
                                                setShowToc(false);
                                            }}
                                        >
                                            {heading.text}
                                        </a>
                                    ))}
                                </nav>
                            </div>
                        </>
                    )}
                </div>
            )}
        </div>
    );
}
