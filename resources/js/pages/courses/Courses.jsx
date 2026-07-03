import React, { useEffect, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import api from '../../utils/api';

export default function Courses() {
    const [searchParams, setSearchParams] = useSearchParams();
    const [courses, setCourses] = useState([]);
    const [categories, setCategories] = useState([]);
    const [loading, setLoading] = useState(true);

    const level = searchParams.get('level') || '';
    const search = searchParams.get('search') || '';

    useEffect(() => {
        api.get('/categories').then(({ data }) => setCategories(data));
    }, []);

    useEffect(() => {
        setLoading(true);
        api.get('/courses', { params: { level, search, per_page: 12 } })
            .then(({ data }) => setCourses(data.data || data))
            .finally(() => setLoading(false));
    }, [level, search]);

    const updateFilter = (key, value) => {
        const params = new URLSearchParams(searchParams);
        if (value) params.set(key, value);
        else params.delete(key);
        setSearchParams(params);
    };

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
            {/* Header */}
            <div className="mb-8">
                <h1 className="text-3xl md:text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                    Kurslar
                </h1>
                <p className="text-gray-600 dark:text-gray-400 max-w-2xl">
                    Proqramlaşdırmanı öyrənmək üçün geniş kurs seçimləri
                </p>
            </div>

            {/* Search and Filters */}
            <div className="bg-white dark:bg-gray-800 rounded-2xl p-4 lg:p-6 shadow-lg shadow-gray-200/50 dark:shadow-gray-900/50 border border-gray-100 dark:border-gray-700 mb-8">
                {/* Search */}
                <div className="relative mb-4">
                    <input
                        type="search"
                        placeholder="Kurs axtar..."
                        className="input-field pl-11"
                        value={search}
                        onChange={(e) => updateFilter('search', e.target.value)}
                    />
                    <svg className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                {/* Level Filters */}
                <div className="flex flex-wrap gap-2">
                    <button
                        onClick={() => updateFilter('level', '')}
                        className={`px-4 py-2.5 rounded-xl text-sm font-medium transition-all ${
                            !level
                                ? 'bg-gradient-to-r from-indigo-500 to-indigo-600 text-white shadow-lg shadow-indigo-500/30'
                                : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'
                        }`}
                    >
                        Hamısı
                    </button>
                    {[
                        { value: 'beginner', label: 'Başlanğıc', icon: '🌱' },
                        { value: 'intermediate', label: 'Orta', icon: '🌿' },
                        { value: 'advanced', label: 'Qabaqcıl', icon: '🌳' },
                    ].map((l) => (
                        <button
                            key={l.value}
                            onClick={() => updateFilter('level', l.value)}
                            className={`px-4 py-2.5 rounded-xl text-sm font-medium transition-all ${
                                level === l.value
                                    ? 'bg-gradient-to-r from-indigo-500 to-indigo-600 text-white shadow-lg shadow-indigo-500/30'
                                    : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'
                            }`}
                        >
                            <span className="mr-1.5">{l.icon}</span>
                            {l.label}
                        </button>
                    ))}
                </div>
            </div>

            {/* Results Count */}
            {!loading && (
                <p className="text-sm text-gray-500 dark:text-gray-400 mb-6">
                    {courses.length} kurs tapıldı
                </p>
            )}

            {/* Courses Grid */}
            {loading ? (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {[1, 2, 3, 4, 5, 6].map((i) => (
                        <div key={i} className="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
                            <div className="skeleton h-4 w-20 rounded-full mb-4"></div>
                            <div className="skeleton h-6 w-3/4 rounded mb-3"></div>
                            <div className="skeleton h-4 w-full rounded mb-2"></div>
                            <div className="skeleton h-4 w-2/3 rounded mb-4"></div>
                            <div className="flex justify-between">
                                <div className="skeleton h-4 w-16 rounded"></div>
                                <div className="skeleton h-4 w-12 rounded"></div>
                            </div>
                        </div>
                    ))}
                </div>
            ) : courses.length === 0 ? (
                <div className="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                    <div className="text-5xl mb-4">📚</div>
                    <h3 className="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Kurs tapılmadı</h3>
                    <p className="text-gray-500 dark:text-gray-400">Filtr parametrlərini dəyişməyi sınayın</p>
                </div>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {courses.map((course) => (
                        <Link key={course.id} to={`/courses/${course.slug}`} className="card-hover group">
                            {/* Thumbnail placeholder */}
                            <div className="h-40 bg-gradient-to-br from-indigo-100 to-cyan-100 dark:from-indigo-900/30 dark:to-cyan-900/30 rounded-xl mb-4 flex items-center justify-center relative overflow-hidden">
                                <span className="text-4xl">💻</span>
                                {course.price === 0 && (
                                    <div className="absolute top-3 right-3">
                                        <span className="badge-success text-xs shadow-lg">Pulsuz</span>
                                    </div>
                                )}
                            </div>
                            
                            <div className="flex items-center justify-between mb-3">
                                <span className={`badge ${course.level === 'beginner' ? 'badge-success' : course.level === 'intermediate' ? 'badge-warning' : 'badge-primary'}`}>
                                    {course.level === 'beginner' ? '🌱 Başlanğıc' : course.level === 'intermediate' ? '🌿 Orta' : '🌳 Qabaqcıl'}
                                </span>
                                <span className={`font-bold ${course.price > 0 ? 'text-gray-900 dark:text-gray-100' : ''}`}>
                                    {course.price > 0 ? `${course.price} AZN` : ''}
                                </span>
                            </div>
                            
                            <h3 className="font-semibold text-lg mb-2 text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors line-clamp-2">
                                {course.title}
                            </h3>
                            
                            <p className="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{course.description}</p>
                            
                            <div className="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 pt-4 border-t border-gray-100 dark:border-gray-700">
                                <span className="flex items-center">
                                    <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    {course.students_count}
                                </span>
                                <span className="flex items-center">
                                    <svg className="w-4 h-4 mr-1 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    {Number(course.rating).toFixed(1)}
                                </span>
                            </div>
                            
                            {course.technologies && course.technologies.length > 0 && (
                                <div className="flex flex-wrap gap-1.5 mt-4">
                                    {course.technologies.slice(0, 3).map((tech) => (
                                        <span key={tech.id} className="px-2.5 py-1 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-lg">
                                            {tech.name}
                                        </span>
                                    ))}
                                </div>
                            )}
                        </Link>
                    ))}
                </div>
            )}
        </div>
    );
}
