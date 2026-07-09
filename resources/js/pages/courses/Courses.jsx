import React, { useEffect, useState, useRef, useCallback } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import { useTheme } from '../../context/ThemeContext';
import { useTranslation } from 'react-i18next';
import Isotope from 'isotope-layout';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

const CATEGORIES = [
    { id: 'all', label: 'Все' },
    { id: 4, label: 'Frontend' },
    { id: 3, label: 'Backend' },
    { id: 5, label: 'Data Science' },
    { id: 7, label: 'Database' },
    { id: 6, label: 'DevOps' },
    { id: 2, label: 'Mobile' },
];

const LEVELS = [
    { value: 'all', label: 'Все уровни' },
    { value: 'beginner', label: 'Начальный' },
    { value: 'intermediate', label: 'Средний' },
    { value: 'advanced', label: 'Продвинутый' },
];

function CourseCard({ course, isMatrix }) {
    return (
        <Link
            to={`/courses/${course.slug}`}
            className={`iso-item group overflow-hidden transition-all duration-300 ${
                isMatrix
                    ? 'border border-matrix-green/20 hover:border-matrix-green bg-matrix-darker/50 hover:bg-matrix-green/5'
                    : 'border border-[var(--border-color)] hover:border-[var(--accent)] bg-[var(--bg-card)] rounded-2xl shadow-sm hover:shadow-lg hover:-translate-y-1'
            }`}
            data-category={course.category_id}
            data-level={course.level || ''}
            data-search={`${course.title || ''} ${course.description || ''} ${(course.technologies || []).map(t => t.name).join(' ')}`.toLowerCase()}
        >
            <div className={`h-52 relative overflow-hidden ${isMatrix ? 'bg-matrix-green/5 border-b border-matrix-green/20' : 'bg-[var(--bg-tertiary)]'} ${!isMatrix ? 'rounded-t-xl' : ''}`}>
                {course.featured_image ? (
                    <img src={course.featured_image} alt={course.title} className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" />
                ) : (
                    <div className="w-full h-full flex items-center justify-center">
                        <span className={`text-4xl font-bold ${isMatrix ? 'text-matrix-green/20' : 'text-[var(--text-muted)]/20'}`}>{course.title?.charAt(0)}</span>
                    </div>
                )}
                <div className={`absolute inset-0 ${isMatrix ? 'bg-gradient-to-t from-matrix-darker/80 via-transparent to-transparent' : 'bg-gradient-to-t from-[var(--bg-primary)]/80 via-transparent to-transparent'}`}></div>
                {course.price === 0 && (
                    <div className="absolute top-3 right-3">
                        <span className={`px-2.5 py-1 text-xs font-bold tracking-wider ${isMatrix ? 'bg-matrix-green/20 text-matrix-green border border-matrix-green/30' : 'bg-[var(--success)]/10 text-[var(--success)] border border-[var(--success)] rounded'}`}>Бесплатно</span>
                    </div>
                )}
                {course.featured && (
                    <div className="absolute top-3 left-3">
                        <span className={`px-2.5 py-1 text-xs font-bold tracking-wider ${isMatrix ? 'bg-matrix-green/20 text-matrix-green border border-matrix-green/30' : 'bg-[var(--warning)]/10 text-[var(--warning)] border border-[var(--warning)] rounded'}`}>Рекомендуем</span>
                    </div>
                )}
            </div>
            <div className="p-5">
                <div className="flex items-center justify-between mb-3">
                    <span className={`px-2.5 py-1 text-xs font-bold tracking-wider ${isMatrix ? 'border border-matrix-green/30 text-matrix-green/70' : 'border border-[var(--border-color)] text-[var(--text-muted)] rounded'}`}>
                        {course.level === 'beginner' ? 'Начальный' : course.level === 'intermediate' ? 'Средний' : 'Продвинутый'}
                    </span>
                    <span className={`font-bold ${isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'}`}>
                        {course.price > 0 ? `${course.price} AZN` : ''}
                    </span>
                </div>
                <h3 className={`font-bold text-lg mb-2 transition-all line-clamp-2 ${isMatrix ? 'text-matrix-green group-hover:neon-glow' : 'text-[var(--text-primary)] group-hover:text-[var(--accent)]'}`}>{course.title}</h3>
                <p className={`text-sm mb-4 line-clamp-2 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>{course.description}</p>
                <div className={`flex items-center justify-between text-sm pt-4 border-t ${isMatrix ? 'text-matrix-green/60 border-matrix-green/20' : 'text-[var(--text-muted)] border-[var(--border-color)]'}`}>
                    <span className="flex items-center gap-1">
                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        {course.students_count || 0}
                    </span>
                    <span className="flex items-center gap-1">
                        <svg className={`w-4 h-4 ${isMatrix ? 'text-matrix-green' : 'text-[var(--warning)]'}`} fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        {Number(course.rating || 0).toFixed(1)}
                    </span>
                </div>
                {course.technologies?.length > 0 && (
                    <div className="flex flex-wrap gap-1.5 mt-4">
                        {course.technologies.slice(0, 3).map((tech) => (
                            <span key={tech.id} className={`px-2 py-0.5 text-xs font-bold tracking-wider ${isMatrix ? 'border border-matrix-green/30 text-matrix-green/60' : 'border border-[var(--border-color)] text-[var(--text-muted)] rounded'}`}>{tech.name}</span>
                        ))}
                    </div>
                )}
            </div>
        </Link>
    );
}

export default function Courses() {
    const { isMatrix } = useTheme();
    const { t } = useTranslation();
    const [searchParams, setSearchParams] = useSearchParams();
    const [courses, setCourses] = useState([]);
    const [loading, setLoading] = useState(true);

    const gridRef = useRef(null);
    const isoRef = useRef(null);

    const categoryParam = searchParams.get('category') || 'all';
    const levelParam = searchParams.get('level') || 'all';
    const searchParam = searchParams.get('search') || '';

    const [localCategory, setLocalCategory] = useState(categoryParam);
    const [localLevel, setLocalLevel] = useState(levelParam);
    const [localSearch, setLocalSearch] = useState(searchParam);

    useEffect(() => {
        setLocalCategory(searchParams.get('category') || 'all');
        setLocalLevel(searchParams.get('level') || 'all');
        setLocalSearch(searchParams.get('search') || '');
    }, [searchParams]);

    const setFilter = useCallback((key, value) => {
        setSearchParams(prev => {
            const next = new URLSearchParams(prev);
            if (value && value !== 'all') {
                next.set(key, value);
            } else {
                next.delete(key);
            }
            return next;
        }, { replace: true });
    }, [setSearchParams]);

    useEffect(() => {
        api.get('/courses', { params: { per_page: 50 } })
            .then(({ data }) => setCourses(data.data || data))
            .finally(() => setLoading(false));
    }, []);

    useEffect(() => {
        if (loading || courses.length === 0 || !gridRef.current) return;

        const timer = setTimeout(() => {
            if (!gridRef.current) return;

            if (isoRef.current) {
                isoRef.current.destroy();
                isoRef.current = null;
            }

            isoRef.current = new Isotope(gridRef.current, {
                itemSelector: '.iso-item',
                layoutMode: 'fitRows',
                percentPosition: true,
                fitRows: { gutter: 24 },
                transitionDuration: '0.3s',
                stagger: 20,
            });

            applyFilter();
        }, 100);

        return () => {
            clearTimeout(timer);
            if (isoRef.current) {
                isoRef.current.destroy();
                isoRef.current = null;
            }
        };
    }, [loading, courses]);

    const applyFilter = useCallback(() => {
        if (!isoRef.current) return;

        const cat = localCategory;
        const lvl = localLevel;
        const q = localSearch.toLowerCase().trim();

        isoRef.current.arrange({
            filter: (itemElem) => {
                if (cat !== 'all') {
                    if (String(itemElem.getAttribute('data-category')) !== String(cat)) return false;
                }
                if (lvl !== 'all') {
                    if (itemElem.getAttribute('data-level') !== lvl) return false;
                }
                if (q) {
                    const text = (itemElem.getAttribute('data-search') || '');
                    if (!text.includes(q)) return false;
                }
                return true;
            }
        });
    }, [localCategory, localLevel, localSearch]);

    useEffect(() => {
        applyFilter();
    }, [localCategory, localLevel, localSearch, applyFilter]);

    const visibleCount = courses.filter(c => {
        if (localCategory !== 'all' && String(c.category_id) !== String(localCategory)) return false;
        if (localLevel !== 'all' && c.level !== localLevel) return false;
        if (localSearch.trim()) {
            const q = localSearch.toLowerCase();
            const text = `${c.title || ''} ${c.description || ''} ${(c.technologies || []).map(t => t.name).join(' ')}`.toLowerCase();
            if (!text.includes(q)) return false;
        }
        return true;
    }).length;

    const bgGradient = isMatrix
        ? 'from-matrix-darker via-matrix-dark to-matrix-darker'
        : 'from-[var(--bg-secondary)] via-[var(--bg-primary)] to-[var(--bg-secondary)]';

    return (
        <div className={`min-h-screen bg-gradient-to-b ${bgGradient}`}>
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
                <div className="mb-8">
                    <h1 className={`text-3xl md:text-4xl font-bold mb-4 ${isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'}`}>
                        <GlitchText>{t('courses.title', 'Курсы')}</GlitchText>
                    </h1>
                    <p className={`max-w-2xl ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                        {t('courses.subtitle', 'Широкий выбор курсов для изучения программирования')}
                    </p>
                </div>

                <div className={`p-5 mb-8 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-xl shadow-sm'}`}>
                    <div className="relative mb-4">
                        <input
                            type="search"
                            placeholder={t('courses.searchPlaceholder', 'Поиск курсов...')}
                            className={`w-full pl-11 pr-4 py-3 text-sm font-mono tracking-wider ${isMatrix ? 'bg-matrix-darker border border-matrix-green/30 text-matrix-green placeholder-matrix-green/40 focus:border-matrix-green outline-none' : 'bg-[var(--bg-secondary)] border border-[var(--border-color)] text-[var(--text-primary)] placeholder-[var(--text-muted)] focus:border-[var(--accent)] outline-none rounded-lg'}`}
                            value={localSearch}
                            onChange={(e) => {
                                setLocalSearch(e.target.value);
                                setFilter('search', e.target.value);
                            }}
                        />
                        <svg className={`absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 ${isMatrix ? 'text-matrix-green/50' : 'text-[var(--text-muted)]'}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <div className="flex flex-wrap gap-2 mb-3">
                        {CATEGORIES.map((cat) => (
                            <button
                                key={cat.id}
                                onClick={() => {
                                    setLocalCategory(String(cat.id));
                                    setFilter('category', cat.id === 'all' ? '' : String(cat.id));
                                }}
                                className={`px-4 py-2.5 text-sm font-bold tracking-wider transition-all border ${
                                    localCategory === String(cat.id)
                                        ? isMatrix ? 'border-matrix-green bg-matrix-green/10 text-matrix-green' : 'border-[var(--accent)] bg-[var(--accent-light)] text-[var(--accent)]'
                                        : isMatrix ? 'border-matrix-green/30 text-matrix-green/60 hover:border-matrix-green hover:bg-matrix-green/5' : 'border-[var(--border-color)] text-[var(--text-muted)] hover:border-[var(--accent)] hover:bg-[var(--accent-light)]'
                                } ${!isMatrix ? 'rounded-lg' : ''}`}
                            >
                                {cat.label}
                            </button>
                        ))}
                    </div>

                    <div className="flex flex-wrap gap-2">
                        {LEVELS.map((l) => (
                            <button
                                key={l.value}
                                onClick={() => {
                                    setLocalLevel(l.value);
                                    setFilter('level', l.value === 'all' ? '' : l.value);
                                }}
                                className={`px-4 py-2.5 text-sm font-bold tracking-wider transition-all border ${
                                    localLevel === l.value
                                        ? isMatrix ? 'border-matrix-green bg-matrix-green/10 text-matrix-green' : 'border-[var(--accent)] bg-[var(--accent-light)] text-[var(--accent)]'
                                        : isMatrix ? 'border-matrix-green/30 text-matrix-green/60 hover:border-matrix-green hover:bg-matrix-green/5' : 'border-[var(--border-color)] text-[var(--text-muted)] hover:border-[var(--accent)] hover:bg-[var(--accent-light)]'
                                } ${!isMatrix ? 'rounded-lg' : ''}`}
                            >
                                {l.label}
                            </button>
                        ))}
                    </div>
                </div>

                {!loading && (
                    <p className={`text-sm mb-6 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                        {visibleCount} {t('courses.found', 'курсов найдено')}
                    </p>
                )}

                {loading ? (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {[1, 2, 3, 4, 5, 6].map((i) => (
                            <div key={i} className={`p-5 animate-pulse ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-2xl'}`}>
                                <div className={`h-52 mb-4 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} ${!isMatrix ? 'rounded-xl' : ''}`}></div>
                                <div className={`h-4 w-20 mb-3 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} rounded`}></div>
                                <div className={`h-6 w-3/4 mb-3 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--bg-tertiary)]'} rounded`}></div>
                            </div>
                        ))}
                    </div>
                ) : courses.length === 0 ? (
                    <div className={`text-center py-16 ${isMatrix ? 'border border-matrix-green/20 bg-matrix-darker/50' : 'border border-[var(--border-color)] bg-[var(--bg-card)] rounded-xl'}`}>
                        <h3 className={`text-lg font-bold mb-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                            {t('courses.notFound', 'Курсы не найдены')}
                        </h3>
                        <p className={isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}>
                            {t('courses.tryDifferentFilters', 'Попробуйте изменить параметры фильтра')}
                        </p>
                    </div>
                ) : (
                    <div ref={gridRef}>
                        {courses.map((course) => (
                            <CourseCard key={course.id} course={course} isMatrix={isMatrix} />
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}
