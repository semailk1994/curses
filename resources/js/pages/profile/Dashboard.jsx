import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useAuth } from '../../context/AuthContext';
import { useTheme } from '../../context/ThemeContext';
import api from '../../utils/api';

export default function Dashboard() {
    const { user } = useAuth();
    const { isMatrix } = useTheme();
    const { t, i18n } = useTranslation();
    const [courses, setCourses] = useState([]);
    const [achievements, setAchievements] = useState([]);
    const [xp, setXp] = useState(null);

    useEffect(() => {
        api.get('/my-courses').then(({ data }) => setCourses(data)).catch(() => {});
        api.get('/profile/achievements').then(({ data }) => setAchievements(data)).catch(() => {});
        api.get('/subscriptions/status').catch(() => {});
    }, []);

    const completedCount = courses.filter(c => c.pivot.status === 'completed').length;
    const totalLessons = courses.reduce((sum, c) => sum + (c.lessons_count || 0), 0);

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 className={`text-2xl font-bold mb-6 ${isMatrix ? 'text-matrix-green' : 'text-gray-900'}`}>
                {t('dashboard.title', 'Dashboard')}
            </h1>

            {/* Stats */}
            <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                {[
                    { label: t('dashboard.stat.courses', 'KURSLAR'), value: courses.length, color: isMatrix ? 'text-matrix-green' : 'text-indigo-600' },
                    { label: t('dashboard.stat.completed', 'TAMLANAN'), value: completedCount, color: isMatrix ? 'text-neon-blue' : 'text-blue-500' },
                    { label: t('dashboard.stat.lessons', 'DEYRLER'), value: totalLessons, color: isMatrix ? 'text-neon-purple' : 'text-purple-500' },
                    { label: t('dashboard.stat.achievements', 'DOSHLAR'), value: achievements.length, color: isMatrix ? 'text-cyber-pink' : 'text-pink-500' },
                ].map((stat) => (
                    <div key={stat.label} className={`p-4 border ${isMatrix ? 'border-matrix-green/20 bg-[#050505]/80' : 'border-gray-200 bg-white'}`}>
                        <div className={`text-2xl font-bold ${stat.color}`}>{stat.value}</div>
                        <div className={`text-[10px] tracking-widest mt-1 ${isMatrix ? 'text-matrix-green/40' : 'text-gray-400'}`}>{stat.label}</div>
                    </div>
                ))}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Courses */}
                <div className="lg:col-span-2">
                    <h2 className={`text-lg font-bold mb-4 ${isMatrix ? 'text-matrix-green' : 'text-gray-900'}`}>{t('dashboard.myCourses', 'MENIM KURSLARIM')}</h2>
                    {courses.length === 0 ? (
                        <div className={`p-8 text-center border ${isMatrix ? 'border-matrix-green/20 bg-[#050505]/80' : 'border-gray-200 bg-white'}`}>
                            <p className={`mb-4 ${isMatrix ? 'text-matrix-green/60' : 'text-gray-500'}`}>{t('dashboard.empty', 'Henz hec bir kursa yazilmamisiniz')}</p>
                            <Link to="/courses" className={`inline-block px-5 py-2 text-xs font-bold tracking-widest border transition-all ${
                                isMatrix ? 'border-matrix-green text-matrix-green hover:bg-matrix-green/10' : 'border-indigo-600 text-indigo-600 hover:bg-indigo-50'
                            }`}>
                                {t('dashboard.viewCourses', 'KURSLARA BAX')}
                            </Link>
                        </div>
                    ) : (
                        <div className="space-y-3">
                            {courses.map((course, index) => (
                                <div key={course.id} className={`p-4 border transition-all ${isMatrix ? 'border-matrix-green/20 bg-[#050505]/80 hover:border-matrix-green/40' : 'border-gray-200 bg-white hover:border-gray-300'}`}>
                                    <div className="flex items-center justify-between mb-2">
                                        <h3 className={`font-bold text-sm ${isMatrix ? 'text-matrix-green' : 'text-gray-900'}`}>{course.title}</h3>
                                        <span className={`px-2 py-0.5 text-[9px] font-bold tracking-widest border ${
                                            course.pivot.status === 'completed'
                                                ? isMatrix ? 'border-matrix-green text-matrix-green' : 'border-emerald-200 text-emerald-600'
                                                : isMatrix ? 'border-matrix-green/30 text-matrix-green/50' : 'border-gray-200 text-gray-400'
                                        }`}>
                                            {course.pivot.status === 'completed' ? t('dashboard.completedStatus', 'TAMLANDI') : t('dashboard.inProgress', 'DAVAM EDIR')}
                                        </span>
                                    </div>
                                    <div className={`w-full h-1.5 mb-2 ${isMatrix ? 'bg-matrix-green/10' : 'bg-gray-100'}`}>
                                        <div
                                            className={`h-full transition-all ${isMatrix ? 'bg-matrix-green' : 'bg-indigo-500'}`}
                                            style={{ width: `${course.pivot.progress}%` }}
                                        />
                                    </div>
                                    <div className="flex items-center justify-between">
                                        <span className={`text-xs ${isMatrix ? 'text-matrix-green/40' : 'text-gray-400'}`}>
                                            {Number(course.pivot.progress).toFixed(0)}%
                                        </span>
                                        <Link
                                            to={course.last_lesson_slug ? `/lessons/${course.last_lesson_slug}` : `/courses/${course.slug}`}
                                            className={`text-xs font-bold ${isMatrix ? 'text-matrix-green' : 'text-indigo-600'}`}
                                        >
                                            {t('dashboard.continueLearning', 'DAVAM ET')}
                                        </Link>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                {/* Achievements */}
                <div>
                    <h2 className={`text-lg font-bold mb-4 ${isMatrix ? 'text-matrix-green' : 'text-gray-900'}`}>{t('dashboard.achievements', 'DOSHLAR')}</h2>
                    {achievements.length === 0 ? (
                        <div className={`p-6 text-center border ${isMatrix ? 'border-matrix-green/20 bg-[#050505]/80' : 'border-gray-200 bg-white'}`}>
                            <div className="text-3xl mb-2">🎯</div>
                            <p className={`text-xs ${isMatrix ? 'text-matrix-green/40' : 'text-gray-400'}`}>{t('dashboard.achievementsEmpty', 'Henz dosh qazanmamisiniz')}</p>
                            <p className={`text-[10px] mt-1 ${isMatrix ? 'text-matrix-green/30' : 'text-gray-300'}`}>{t('dashboard.achievementsEmptyDesc', 'Derleri kecerek doshler qazanin')}</p>
                        </div>
                    ) : (
                        <div className="space-y-2">
                            {achievements.slice(0, 10).map((ach) => (
                                <div key={ach.id} className={`p-3 border flex items-center gap-3 ${isMatrix ? 'border-matrix-green/20 bg-[#050505]/80' : 'border-gray-200 bg-white'}`}>
                                    <div className={`w-9 h-9 flex items-center justify-center text-lg flex-shrink-0 ${
                                        isMatrix ? 'bg-matrix-green/10' : 'bg-indigo-50'
                                    }`}>
                                        {ach.icon || '⭐'}
                                    </div>
                                    <div className="flex-1 min-w-0">
                                        <div className={`text-xs font-bold truncate ${isMatrix ? 'text-matrix-green' : 'text-gray-900'}`}>{ach.title}</div>
                                        {ach.description && (
                                            <div className={`text-[10px] truncate ${isMatrix ? 'text-matrix-green/40' : 'text-gray-400'}`}>{ach.description}</div>
                                        )}
                                    </div>
                                    <div className={`text-[10px] flex-shrink-0 ${isMatrix ? 'text-matrix-green/30' : 'text-gray-300'}`}>
                                        {ach.earned_at ? new Date(ach.earned_at).toLocaleDateString(i18n.language === 'ru' ? 'ru-RU' : 'az-AZ') : ''}
                                    </div>
                                </div>
                            ))}
                            {achievements.length > 10 && (
                                <div className={`text-center text-xs py-2 ${isMatrix ? 'text-matrix-green/30' : 'text-gray-400'}`}>
                                    {t('dashboard.more', { count: achievements.length - 10 })}
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}
