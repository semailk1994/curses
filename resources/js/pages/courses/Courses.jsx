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
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div className="flex flex-col md:flex-row md:items-center justify-between mb-8">
                <h1 className="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4 md:mb-0">Kurslar</h1>
                <input
                    type="search"
                    placeholder="Kurs axtar..."
                    className="input-field max-w-xs"
                    value={search}
                    onChange={(e) => updateFilter('search', e.target.value)}
                />
            </div>

            {/* Filters */}
            <div className="flex flex-wrap gap-2 mb-8">
                <button onClick={() => updateFilter('level', '')} className={`px-4 py-2 rounded-lg text-sm font-medium transition-colors ${!level ? 'bg-indigo-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300'}`}>
                    Hamısı
                </button>
                {['beginner', 'intermediate', 'advanced'].map((l) => (
                    <button key={l} onClick={() => updateFilter('level', l)} className={`px-4 py-2 rounded-lg text-sm font-medium transition-colors ${level === l ? 'bg-indigo-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300'}`}>
                        {l === 'beginner' ? 'Başlanğıc' : l === 'intermediate' ? 'Orta' : 'Qabaqcıl'}
                    </button>
                ))}
            </div>

            {/* Courses */}
            {loading ? (
                <div className="flex justify-center py-12">
                    <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>
                </div>
            ) : courses.length === 0 ? (
                <p className="text-center text-gray-500 py-12">Kurs tapılmadı</p>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {courses.map((course) => (
                        <Link key={course.id} to={`/courses/${course.slug}`} className="card-hover group">
                            <div className="flex items-center justify-between mb-3">
                                <span className={`badge ${course.level === 'beginner' ? 'badge-success' : course.level === 'intermediate' ? 'badge-warning' : 'badge-primary'}`}>
                                    {course.level === 'beginner' ? 'Başlanğıc' : course.level === 'intermediate' ? 'Orta' : 'Qabaqcıl'}
                                </span>
                                <span className={`${course.price > 0 ? 'font-bold' : 'badge-success'}`}>
                                    {course.price > 0 ? `${course.price} AZN` : 'Pulsuz'}
                                </span>
                            </div>
                            <h3 className="font-semibold text-lg mb-2 text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition-colors">{course.title}</h3>
                            <p className="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{course.description}</p>
                            <div className="flex items-center justify-between text-sm text-gray-500">
                                <span>📚 {course.lessons_count} dərs</span>
                                <span>👤 {course.students_count} tələbə</span>
                                <span>⭐ {Number(course.rating).toFixed(1)}</span>
                            </div>
                            {course.technologies && (
                                <div className="flex flex-wrap gap-1 mt-3">
                                    {course.technologies.slice(0, 3).map((tech) => (
                                        <span key={tech.id} className="badge-primary text-xs">{tech.name}</span>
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
