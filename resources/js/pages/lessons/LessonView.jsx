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

// Extract headings from markdown for TOC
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

// Code Block Component with Copy Button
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
        <div className={`group relative my-6 rounded-none overflow-hidden ${
            isMatrix 
                ? 'border border-matrix-green/30 bg-matrix-darker' 
                : 'border border-[var(--border-color)] bg-[var(--bg-tertiary)]'
        }`}>
            {/* Language Badge + Copy Button */}
            <div className={`flex items-center justify-between px-4 py-2 text-xs border-b ${
                isMatrix ? 'border-matrix-green/20 bg-matrix-green/5' : 'border-[var(--border-color)] bg-[var(--bg-secondary)]'
            }`}>
                <div className="flex items-center gap-2">
                    <span className="w-2 h-2 rounded-full" style={{ backgroundColor: langColor }}></span>
                    <span className={`font-mono uppercase tracking-wider ${
                        isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-muted)]'
                    }`}>{langClass || 'code'}</span>
                </div>
                <button
                    onClick={handleCopy}
                    className={`flex items-center gap-1.5 px-2.5 py-1 text-xs font-mono transition-all ${
                        isMatrix 
                            ? copied ? 'text-matrix-green' : 'text-matrix-green/50 hover:text-matrix-green'
                            : copied ? 'text-[var(--accent)]' : 'text-[var(--text-muted)] hover:text-[var(--accent)]'
                    }`}
                >
                    {copied ? (
                        <>
                            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                            </svg>
                            Copied!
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
            {/* Code */}
            <pre className="p-4 overflow-x-auto text-sm leading-relaxed m-0">
                <code className={`font-mono ${langClass ? `language-${langClass}` : ''}`}>
                    {codeString}
                </code>
            </pre>
        </div>
    );
}

// Loading Skeleton
function LessonSkeleton() {
    const { isMatrix } = useTheme();
    return (
        <div className="max-w-5xl mx-auto px-4 py-8">
            <div className={`animate-pulse ${isMatrix ? 'space-y-6' : 'space-y-6'}`}>
                <div className={`h-4 w-48 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} rounded`}></div>
                <div className={`h-64 ${isMatrix ? 'bg-matrix-green/5' : 'bg-[var(--bg-tertiary)]'} rounded-none`}></div>
                <div className={`h-8 w-3/4 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} rounded`}></div>
                <div className={`space-y-3 ${isMatrix ? 'space-y-3' : 'space-y-3'}`}>
                    <div className={`h-4 w-full ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} rounded`}></div>
                    <div className={`h-4 w-5/6 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} rounded`}></div>
                    <div className={`h-4 w-4/6 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} rounded`}></div>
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

    useEffect(() => {
        setLoading(true);
        api.get(`/lessons/${slug}`).then(({ data }) => {
            setLesson(data);
            setLoading(false);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }).catch(() => setLoading(false));
    }, [slug]);

    // Track scroll position for TOC highlighting
    useEffect(() => {
        if (!lesson?.content) return;
        
        const handleScroll = () => {
            const headings = document.querySelectorAll('h2, h3');
            let current = '';
            headings.forEach((heading) => {
                if (heading.getBoundingClientRect().top <= 100) {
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

    const headings = useMemo(() => extractHeadings(lesson?.content), [lesson?.content]);

    if (loading) return <LessonSkeleton />;
    if (!lesson) return <div className={`text-center py-32 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>Урок не найден</div>;

    const isQuiz = lesson.type === 'quiz';
    let quizData = null;
    if (isQuiz && lesson.quiz) quizData = lesson.quiz;
    else if (isQuiz && lesson.content) { try { quizData = JSON.parse(lesson.content); } catch {} }

    const bgGradient = isMatrix 
        ? 'from-matrix-darker via-matrix-dark to-matrix-darker'
        : 'from-[var(--bg-secondary)] via-[var(--bg-primary)] to-[var(--bg-secondary)]';

    return (
        <div className={`min-h-screen bg-gradient-to-b ${bgGradient}`}>
            {/* Top Progress Bar */}
            {!isQuiz && (
                <div className="progress-matrix fixed top-0 left-0 right-0 z-50">
                    <div className="progress-matrix-fill" style={{ width: '0%' }}></div>
                </div>
            )}

            <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                {/* Breadcrumb */}
                <nav className="flex items-center gap-2 text-xs sm:text-sm mb-6 font-mono tracking-wider">
                    <Link to="/courses" className={`transition-colors ${
                        isMatrix 
                            ? 'text-matrix-green/50 hover:text-matrix-green' 
                            : 'text-[var(--text-muted)] hover:text-[var(--accent)]'
                    }`}>
                        {t('lesson.breadcrumb.courses')}
                    </Link>
                    <span className={isMatrix ? 'text-matrix-green/30' : 'text-[var(--text-muted)]'}>/</span>
                    <Link to={`/courses/${lesson.course?.slug}`} className={`transition-colors truncate max-w-[200px] ${
                        isMatrix 
                            ? 'text-matrix-green/50 hover:text-matrix-green' 
                            : 'text-[var(--text-muted)] hover:text-[var(--accent)]'
                    }`}>
                        {lesson.course?.title}
                    </Link>
                    <span className={isMatrix ? 'text-matrix-green/30' : 'text-[var(--text-muted)]'}>/</span>
                    <span className={`truncate max-w-[200px] ${
                        isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                    }`}>
                        {lesson.title}
                    </span>
                </nav>

                {/* Hero Section */}
                <div className={`relative mb-8 overflow-hidden ${
                    isMatrix 
                        ? 'border border-matrix-green/20' 
                        : 'rounded-xl shadow-lg'
                }`}>
                    <div className="relative h-48 md:h-72 overflow-hidden">
                        <img 
                            src={getLessonImage(lesson)} 
                            alt={lesson.title}
                            className="w-full h-full object-cover transition-transform duration-700 hover:scale-105"
                            loading="eager"
                        />
                        <div className={`absolute inset-0 ${
                            isMatrix 
                                ? 'bg-gradient-to-t from-matrix-darker via-matrix-darker/60 to-matrix-darker/20' 
                                : 'bg-gradient-to-t from-[var(--bg-primary)] via-[var(--bg-primary)]/60 to-transparent'
                        }`}></div>
                    </div>
                    
                    {/* Type Badge */}
                    <div className={`absolute top-4 left-4 px-3 py-1.5 text-xs font-mono tracking-widest uppercase border ${
                        isQuiz
                            ? `border-${isMatrix ? 'neon-blue' : '[var(--info)]'} text-${isMatrix ? 'neon-blue' : '[var(--info)]'} bg-${isMatrix ? 'neon-blue/10' : 'rgba(59,130,246,0.1)'}`
                            : lesson.video_url
                                ? `border-${isMatrix ? 'neon-purple' : '[var(--warning)]'} text-${isMatrix ? 'neon-purple' : '[var(--warning)]'} bg-${isMatrix ? 'neon-purple/10' : 'rgba(245,158,11,0.1)'}`
                                : `border-${isMatrix ? 'neon-green' : '[var(--accent)]'} text-${isMatrix ? 'neon-green' : '[var(--accent)]'} bg-${isMatrix ? 'neon-green/10' : 'rgba(99,102,241,0.1)'}`
                    }`}>
                        {isQuiz ? '📝 Test' : lesson.type === 'video' ? '🎬 Video' : lesson.type === 'coding' ? '💻 Practice' : '📖 Lesson'}
                    </div>

                    {/* Title Overlay */}
                    <div className="absolute bottom-0 left-0 right-0 p-6 md:p-8">
                        <h1 className={`text-2xl md:text-4xl font-bold leading-tight mb-2 ${
                            isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'
                        }`}>
                            {lesson.title}
                        </h1>
                        {lesson.description && (
                            <p className={`text-sm md:text-base ${
                                isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'
                            }`}>{lesson.description}</p>
                        )}
                        {/* Lesson Meta */}
                        <div className="flex items-center gap-4 mt-3 text-xs font-mono">
                            <span className={`${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>
                                {Math.ceil((lesson.content?.length || 0) / 2000)} min read
                            </span>
                            {headings.length > 0 && (
                                <span className={`${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>
                                    {headings.length} sections
                                </span>
                            )}
                        </div>
                    </div>
                </div>

                <div className="flex gap-8 relative">
                    {/* Main Content Area */}
                    <div className="flex-1 min-w-0">
                        {/* Video Player */}
                        {lesson.video_url && (
                            <div className={`mb-8 overflow-hidden ${
                                isMatrix 
                                    ? 'border border-matrix-green/20' 
                                    : 'rounded-xl shadow-lg'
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

                        {/* Quiz Component */}
                        {lesson.quiz?.id ? (
                            <div className={`p-6 md:p-8 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'rounded-xl shadow-lg bg-[var(--bg-card)]'}`}>
                                <QuizComponent
                                    quizId={lesson.quiz.id}
                                    nextLessonSlug={lesson.next?.slug || null}
                                    onComplete={() => setQuizPassed(true)}
                                />
                            </div>
                        ) : (
                            <article className={`lesson-content ${
                                isMatrix ? 'lesson-content-matrix' : 'lesson-content-calm'
                            }`}>
                                <ReactMarkdown
                                    remarkPlugins={[remarkGfm]}
                                    components={{
                                        // Code blocks with language
                                        code({ node, className, children, ...props }) {
                                            const match = /language-(\w+)/.exec(className || '');
                                            if (match) {
                                                return (
                                                    <CodeBlock className={className} language={match[1]}>
                                                        {children}
                                                    </CodeBlock>
                                                );
                                            }
                                            // Inline code
                                            return (
                                                <code className={`px-1.5 py-0.5 text-sm font-mono ${
                                                    isMatrix 
                                                        ? 'bg-matrix-green/10 text-neon-blue' 
                                                        : 'bg-[var(--accent-light)] text-[var(--accent)]'
                                                }`} {...props}>
                                                    {children}
                                                </code>
                                            );
                                        },
                                        pre({ children }) { return children; },
                                        // Typography
                                        h2({ children, ...props }) {
                                            const id = String(children).toLowerCase().replace(/[^\w\s-]/g, '').replace(/\s+/g, '-');
                                            return (
                                                <h2 id={id} className={`group flex items-center gap-2 text-xl md:text-2xl font-bold mt-10 mb-4 pb-2 border-b ${
                                                    isMatrix 
                                                        ? 'text-matrix-green border-matrix-green/20' 
                                                        : 'text-[var(--text-primary)] border-[var(--border-color)]'
                                                }`}>
                                                    {children}
                                                    <a href={`#${id}`} className={`opacity-0 group-hover:opacity-100 transition-opacity text-sm ${
                                                        isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'
                                                    }`}>#</a>
                                                </h2>
                                            );
                                        },
                                        h3({ children, ...props }) {
                                            const id = String(children).toLowerCase().replace(/[^\w\s-]/g, '').replace(/\s+/g, '-');
                                            return (
                                                <h3 id={id} className={`group flex items-center gap-2 text-lg font-bold mt-8 mb-3 ${
                                                    isMatrix 
                                                        ? 'text-matrix-green/90' 
                                                        : 'text-[var(--text-primary)]'
                                                }`}>
                                                    {children}
                                                    <a href={`#${id}`} className={`opacity-0 group-hover:opacity-100 transition-opacity text-xs ${
                                                        isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'
                                                    }`}>#</a>
                                                </h3>
                                            );
                                        },
                                        h4({ children }) {
                                            return (
                                                <h4 className={`font-bold mt-6 mb-2 ${
                                                    isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-primary)]'
                                                }`}>{children}</h4>
                                            );
                                        },
                                        p({ children }) {
                                            return (
                                                <p className={`mb-4 leading-relaxed ${
                                                    isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'
                                                }`}>{children}</p>
                                            );
                                        },
                                        // Lists
                                        ul({ children }) {
                                            return (
                                                <ul className={`space-y-2 mb-4 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>
                                                    {children}
                                                </ul>
                                            );
                                        },
                                        ol({ children }) {
                                            return (
                                                <ol className={`space-y-2 mb-4 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>
                                                    {children}
                                                </ol>
                                            );
                                        },
                                        li({ children }) {
                                            return (
                                                <li className={`flex items-start gap-2 ${isMatrix ? 'text-matrix-green/80' : 'text-[var(--text-secondary)]'}`}>
                                                    <span className={`mt-2 w-1.5 h-1.5 rounded-full flex-shrink-0 ${
                                                        isMatrix ? 'bg-matrix-green' : 'bg-[var(--accent)]'
                                                    }`}></span>
                                                    <span>{children}</span>
                                                </li>
                                            );
                                        },
                                        // Inline formatting
                                        strong({ children }) {
                                            return (
                                                <strong className={`font-bold ${
                                                    isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                                }`}>{children}</strong>
                                            );
                                        },
                                        em({ children }) {
                                            return <em className={isMatrix ? 'text-matrix-green/70' : ''}>{children}</em>;
                                        },
                                        // Links
                                        a({ href, children }) {
                                            return (
                                                <a 
                                                    href={href} 
                                                    className={`inline-flex items-center gap-1 font-medium underline underline-offset-4 decoration-1 transition-all ${
                                                        isMatrix 
                                                            ? 'text-neon-blue hover:text-matrix-green' 
                                                            : 'text-[var(--accent)] hover:text-[var(--accent-hover)]'
                                                    }`} 
                                                    target="_blank" 
                                                    rel="noreferrer"
                                                >
                                                    {children}
                                                    <svg className="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                    </svg>
                                                </a>
                                            );
                                        },
                                        // Tables
                                        table({ children }) {
                                            return (
                                                <div className="overflow-x-auto my-6">
                                                    <table className={`w-full text-sm border-collapse ${
                                                        isMatrix ? 'border border-matrix-green/20' : 'border border-[var(--border-color)]'
                                                    }`}>
                                                        {children}
                                                    </table>
                                                </div>
                                            );
                                        },
                                        thead({ children }) {
                                            return (
                                                <thead className={`${
                                                    isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'
                                                }`}>
                                                    {children}
                                                </thead>
                                            );
                                        },
                                        th({ children }) {
                                            return (
                                                <th className={`p-3 text-left font-bold whitespace-nowrap ${
                                                    isMatrix 
                                                        ? 'text-matrix-green border-b border-matrix-green/20' 
                                                        : 'text-[var(--text-primary)] border-b border-[var(--border-color)]'
                                                }`}>
                                                    {children}
                                                </th>
                                            );
                                        },
                                        td({ children }) {
                                            return (
                                                <td className={`p-3 ${
                                                    isMatrix 
                                                        ? 'text-matrix-green/70 border-b border-matrix-green/10' 
                                                        : 'text-[var(--text-secondary)] border-b border-[var(--border-color)]'
                                                }`}>
                                                    {children}
                                                </td>
                                            );
                                        },
                                        // Horizontal rule
                                        hr() {
                                            return (
                                                <div className={`my-8 border-t ${
                                                    isMatrix ? 'border-matrix-green/20' : 'border-[var(--border-color)]'
                                                }`}></div>
                                            );
                                        },
                                        // Blockquote
                                        blockquote({ children }) {
                                            return (
                                                <blockquote className={`my-6 pl-4 py-2 border-l-4 ${
                                                    isMatrix 
                                                        ? 'border-matrix-green bg-matrix-green/5 text-matrix-green/80' 
                                                        : 'border-[var(--accent)] bg-[var(--accent-light)] text-[var(--text-secondary)]'
                                                }`}>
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
                            <div className={`mt-8 ${isMatrix ? 'border border-matrix-green/20' : 'rounded-xl shadow-lg overflow-hidden'}`}>
                                <div className={`px-6 py-4 flex items-center justify-between ${
                                    isMatrix ? 'border-b border-matrix-green/20 bg-matrix-darker/50' : 'bg-[var(--bg-card)]'
                                }`}>
                                    <h3 className={`font-bold text-lg tracking-wider flex items-center gap-2 ${
                                        isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                    }`}>
                                        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                        </svg>
                                        Practice Exercise
                                    </h3>
                                    <span className={`text-xs font-mono ${
                                        isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'
                                    }`}>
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
                            <div className={`mt-8 p-6 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'rounded-xl shadow-lg bg-[var(--bg-card)]'}`}>
                                <h3 className={`font-bold text-lg mb-4 tracking-wider flex items-center gap-2 ${
                                    isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                }`}>
                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                    </svg>
                                    {t('lesson.resources')}
                                </h3>
                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    {lesson.resources.map((r) => (
                                        <a 
                                            key={r.id} 
                                            href={r.path} 
                                            className={`flex items-center gap-3 p-3 text-sm transition-all group ${
                                                isMatrix 
                                                    ? 'border border-matrix-green/20 hover:border-matrix-green hover:bg-matrix-green/5' 
                                                    : 'border border-[var(--border-color)] hover:border-[var(--accent)] hover:bg-[var(--accent-light)] rounded-lg'
                                            }`}
                                        >
                                            <span className={`flex-shrink-0 w-8 h-8 flex items-center justify-center text-base ${
                                                isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--accent-light)]'
                                            }`}>
                                                📎
                                            </span>
                                            <div className="min-w-0">
                                                <p className={`font-medium truncate ${
                                                    isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'
                                                }`}>{r.title}</p>
                                                <p className={`text-xs truncate ${
                                                    isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'
                                                }`}>{r.path}</p>
                                            </div>
                                        </a>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* Navigation */}
                        {(!isQuiz || quizPassed) && (
                            <div className={`mt-10 p-6 ${
                                isMatrix
                                    ? 'border border-matrix-green/20 bg-matrix-darker/30'
                                    : 'rounded-xl bg-[var(--bg-secondary)]'
                            }`}>
                                {/* Exercise not passed warning */}
                                {lesson.exercises?.length > 0 && !exercisePassed && (
                                    <div className={`mb-4 px-4 py-3 text-sm font-mono ${
                                        isMatrix
                                            ? 'bg-[var(--warning)]/10 text-[var(--warning)] border border-[var(--warning)]/30'
                                            : 'bg-yellow-50 text-yellow-700 border border-yellow-200'
                                    }`}>
                                        Complete the exercise above before moving to the next lesson.
                                    </div>
                                )}
                                <div className="flex items-center justify-between gap-4">
                                    <div className="flex-1">
                                        {lesson.previous && (
                                            <Link
                                                to={`/lessons/${lesson.previous.slug}`}
                                                className={`inline-flex items-center gap-2 px-4 py-3 text-sm font-mono transition-all ${
                                                    isMatrix
                                                        ? 'text-matrix-green/70 hover:text-matrix-green border border-matrix-green/30 hover:border-matrix-green'
                                                        : 'text-[var(--text-secondary)] hover:text-[var(--accent)] border border-[var(--border-color)] hover:border-[var(--accent)] rounded-lg'
                                                }`}
                                            >
                                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
                                                </svg>
                                                <span className="hidden sm:inline">{t('lesson.prev')}</span>
                                                <span className="text-xs opacity-70 truncate max-w-[150px] hidden md:inline">{lesson.previous.title}</span>
                                            </Link>
                                        )}
                                    </div>
                                    <div className="flex-1 text-right">
                                        {lesson.next ? (
                                            lesson.exercises?.length > 0 && !exercisePassed ? (
                                                <span
                                                    className={`inline-flex items-center gap-2 px-6 py-3 text-sm font-mono opacity-40 cursor-not-allowed ${
                                                        isMatrix
                                                            ? 'border border-matrix-green/30 text-matrix-green/50'
                                                            : 'border border-[var(--border-color)] text-[var(--text-muted)] rounded-lg'
                                                    }`}
                                                    title="Complete the exercise first"
                                                >
                                                    <span className="hidden sm:inline">{t('lesson.completeNext')}</span>
                                                    <span className="sm:hidden">Next</span>
                                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </span>
                                            ) : (
                                                <Link
                                                    to={`/lessons/${lesson.next.slug}`}
                                                    className={`inline-flex items-center gap-2 px-6 py-3 text-sm font-mono transition-all ${
                                                        isMatrix
                                                            ? 'btn-matrix'
                                                            : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-lg'
                                                    }`}
                                                >
                                                    <span className="hidden sm:inline">{t('lesson.completeNext')}</span>
                                                    <span className="sm:hidden">Next</span>
                                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </Link>
                                            )
                                        ) : (
                                            <button 
                                                onClick={handleComplete}
                                                className={`inline-flex items-center gap-2 px-6 py-3 text-sm font-mono transition-all ${
                                                    isMatrix 
                                                        ? 'btn-matrix' 
                                                        : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-lg'
                                                }`}
                                            >
                                                <span>{t('lesson.complete')}</span>
                                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        )}
                                    </div>
                                </div>
                                {lesson.previous && lesson.next && (
                                    <div className={`mt-4 pt-4 grid grid-cols-2 gap-4 border-t ${
                                        isMatrix ? 'border-matrix-green/10' : 'border-[var(--border-color)]'
                                    }`}>
                                        <div>
                                            <p className={`text-xs font-mono mb-1 ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>← Previous</p>
                                            <p className={`text-sm truncate ${isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'}`}>
                                                {lesson.previous.title}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <p className={`text-xs font-mono mb-1 ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`}>Next →</p>
                                            <p className={`text-sm truncate ${isMatrix ? 'text-matrix-green/70' : 'text-[var(--text-secondary)]'}`}>
                                                {lesson.next.title}
                                            </p>
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}
                    </div>

                    {/* Sidebar / TOC */}
                    {headings.length > 0 && !isQuiz && (
                        <aside className={`hidden xl:block w-64 flex-shrink-0`}>
                            <div className={`sticky top-24 p-5 ${
                                isMatrix 
                                    ? 'border border-matrix-green/20 bg-matrix-darker/80' 
                                    : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-xl shadow-sm'
                            }`}>
                                <h4 className={`text-xs font-mono tracking-widest uppercase mb-4 flex items-center gap-2 ${
                                    isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'
                                }`}>
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h7" />
                                    </svg>
                                    On this page
                                </h4>
                                <nav className="space-y-1">
                                    {headings.map((heading, i) => (
                                        <a
                                            key={i}
                                            href={`#${heading.id}`}
                                            className={`block py-1.5 text-xs font-mono leading-tight transition-all border-l-2 ${
                                                activeHeading === heading.id
                                                    ? isMatrix
                                                        ? 'text-matrix-green border-matrix-green pl-3'
                                                        : 'text-[var(--accent)] border-[var(--accent)] pl-3'
                                                    : isMatrix
                                                        ? 'text-matrix-green/50 border-transparent hover:text-matrix-green/80 hover:border-matrix-green/50 pl-3'
                                                        : 'text-[var(--text-muted)] border-transparent hover:text-[var(--text-secondary)] hover:border-[var(--border-hover)] pl-3'
                                            } ${heading.level === 3 ? 'pl-6' : ''}`}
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
                        className={`w-12 h-12 flex items-center justify-center shadow-lg transition-all ${
                            isMatrix
                                ? 'bg-matrix-darker border border-matrix-green text-matrix-green hover:bg-matrix-green/10'
                                : 'bg-white border border-[var(--accent)] text-[var(--accent)] hover:bg-[var(--accent-light)] rounded-full'
                        }`}
                    >
                        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                    </button>
                    {showToc && (
                        <>
                            <div className="fixed inset-0" onClick={() => setShowToc(false)}></div>
                            <div className={`absolute bottom-16 right-0 w-64 p-4 shadow-xl ${
                                isMatrix
                                    ? 'bg-matrix-darker border border-matrix-green/30'
                                    : 'bg-white border border-[var(--border-color)] rounded-xl'
                            }`}>
                                <h4 className={`text-xs font-mono tracking-widest uppercase mb-3 ${
                                    isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'
                                }`}>On this page</h4>
                                <nav className="space-y-1 max-h-[50vh] overflow-y-auto">
                                    {headings.map((heading, i) => (
                                        <a
                                            key={i}
                                            href={`#${heading.id}`}
                                            className={`block py-1.5 text-xs font-mono leading-tight ${
                                                isMatrix ? 'text-matrix-green/70 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'
                                            } ${heading.level === 3 ? 'pl-4' : ''}`}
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
