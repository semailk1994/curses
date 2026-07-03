import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';

export default function CourseDetail() {
    const { slug } = useParams();
    const { user } = useAuth();
    const [course, setCourse] = useState(null);
    const [loading, setLoading] = useState(true);
    const [enrolled, setEnrolled] = useState(false);

    useEffect(() => {
        api.get(`/courses/${slug}`).then(({ data }) => {
            setCourse(data);
            setLoading(false);
        }).catch(() => setLoading(false));
    }, [slug]);

    useEffect(() => {
        if (user) {
            api.get('/my-courses').then(({ data }) => {
                setEnrolled(data.some(c => c.slug === slug));
            }).catch(() => {});
        }
    }, [user, slug]);

    const handleEnroll = async () => {
        try {
            await api.post(`/courses/${slug}/enroll`);
            setEnrolled(true);
        } catch (err) {
            if (err.response?.status === 409) setEnrolled(true);
        }
    };

    if (loading) return <div className="flex justify-center py-20"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div></div>;
    if (!course) return <div className="text-center py-20 text-gray-500">Kurs tapılmadı</div>;

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {/* Main content */}
                <div className="lg:col-span-2">
                    <div className="flex items-center gap-2 mb-4">
                        <Link to="/courses" className="text-sm text-gray-500 hover:text-indigo-600">Kurslar</Link>
                        <span className="text-gray-400">/</span>
                        <span className="text-sm text-gray-700 dark:text-gray-300">{course.title}</span>
                    </div>

                    <h1 className="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">{course.title}</h1>

                    <div className="flex flex-wrap items-center gap-4 mb-6 text-sm">
                        <span className={`badge ${course.level === 'beginner' ? 'badge-success' : course.level === 'intermediate' ? 'badge-warning' : 'badge-primary'}`}>
                            {course.level === 'beginner' ? 'Başlanğıc' : course.level === 'intermediate' ? 'Orta' : 'Qabaqcıl'}
                        </span>
                        <span>⭐ {Number(course.rating).toFixed(1)}</span>
                        <span>👤 {course.students_count} tələbə</span>
                        <span>📚 {course.lessons_count} dərs</span>
                        <span>⏱️ {Math.floor(course.duration / 60)} saat</span>
                    </div>

                    <div className="prose dark:prose-invert max-w-none mb-8">
                        <h2 className="text-xl font-semibold mb-3">Kurs Haqqında</h2>
                        <p className="text-gray-600 dark:text-gray-400">{course.full_description || course.description}</p>
                    </div>

                    {course.what_you_will_learn && (
                        <div className="mb-8">
                            <h2 className="text-xl font-semibold mb-3 text-gray-900 dark:text-gray-100">Nə Öyrənəcəksiniz</h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-2">
                                {course.what_you_will_learn.map((item, i) => (
                                    <div key={i} className="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                        <span className="text-emerald-500 mr-2">✓</span> {item}
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Lessons */}
                    <h2 className="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Dərs Proqramı</h2>
                    <div className="space-y-2">
                        {course.lessons?.map((lesson, i) => (
                            <div key={lesson.id} className="card flex items-center justify-between">
                                <div className="flex items-center space-x-3">
                                    <span className="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-sm font-semibold">
                                        {i + 1}
                                    </span>
                                    <div>
                                        <span className="font-medium text-gray-900 dark:text-gray-100">{lesson.title}</span>
                                        <span className="text-xs text-gray-500 ml-2">
                                            {lesson.type === 'video' ? '🎬 Video' : lesson.type === 'text' ? '📝 Mətin' : lesson.type === 'coding' ? '💻 Kod' : '📝 Test'}
                                        </span>
                                    </div>
                                </div>
                                {lesson.is_free && <span className="badge-success text-xs">Pulsuz</span>}
                                {enrolled && (
                                    <Link to={`/lessons/${lesson.slug}`} className="text-sm text-indigo-600 hover:underline">Davam et →</Link>
                                )}
                            </div>
                        ))}
                    </div>
                </div>

                {/* Sidebar */}
                <div className="card h-fit sticky top-24">
                    <div className="text-center mb-6">
                        <div className="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                            {course.price > 0 ? `${course.price} AZN` : 'Pulsuz'}
                        </div>
                        {course.subscription_required && (
                            <p className="text-sm text-gray-500">Abunəlik tələb olunur</p>
                        )}
                    </div>

                    {!user ? (
                        <Link to="/login" className="btn-primary w-full block text-center">Daxil Ol və Yazıl</Link>
                    ) : !enrolled ? (
                        <button onClick={handleEnroll} className="btn-primary w-full">Kursa Yazıl</button>
                    ) : (
                        <Link to={`/lessons/${course.lessons?.[0]?.slug}`} className="btn-primary w-full block text-center">Davam Et</Link>
                    )}

                    {course.technologies?.length > 0 && (
                        <div className="mt-6">
                            <h3 className="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Texnologiyalar</h3>
                            <div className="flex flex-wrap gap-2">
                                {course.technologies.map((tech) => (
                                    <span key={tech.id} className="badge-primary">{tech.name}</span>
                                ))}
                            </div>
                        </div>
                    )}

                    <div className="mt-6 text-sm text-gray-500">
                        <p><strong>Müəllif:</strong> {course.instructor?.name}</p>
                        <p><strong>Dil:</strong> {course.language === 'az' ? 'Azərbaycan' : course.language === 'ru' ? 'Rus' : 'İngilis'}</p>
                        <p><strong>Səviyyə:</strong> {course.level}</p>
                    </div>
                </div>
            </div>
        </div>
    );
}
