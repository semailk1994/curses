import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';

export default function Dashboard() {
    const { user } = useAuth();
    const [courses, setCourses] = useState([]);

    useEffect(() => {
        api.get('/my-courses').then(({ data }) => setCourses(data));
    }, []);

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Dashboard</h1>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div className="card">
                    <div className="text-3xl font-bold text-indigo-600">{courses.length}</div>
                    <div className="text-sm text-gray-600 dark:text-gray-400">Aktiv Kurslar</div>
                </div>
                <div className="card">
                    <div className="text-3xl font-bold text-cyan-600">
                        {courses.filter(c => c.pivot.status === 'completed').length}
                    </div>
                    <div className="text-sm text-gray-600 dark:text-gray-400">Tamamlanan</div>
                </div>
                <div className="card">
                    <div className="text-3xl font-bold text-emerald-600">{user?.name?.[0]}</div>
                    <div className="text-sm text-gray-600 dark:text-gray-400">{user?.email}</div>
                </div>
            </div>

            <h2 className="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Mənim Kurslarım</h2>
            {courses.length === 0 ? (
                <div className="card text-center py-12">
                    <p className="text-gray-500 mb-4">Hələ heç bir kursa yazılmamısınız</p>
                    <Link to="/courses" className="btn-primary">Kurslara Bax</Link>
                </div>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {courses.map((course) => (
                        <div key={course.id} className="card">
                            <div className="flex items-center justify-between mb-2">
                                <h3 className="font-semibold text-gray-900 dark:text-gray-100">{course.title}</h3>
                                <span className={`badge ${course.pivot.status === 'completed' ? 'badge-success' : 'badge-primary'}`}>
                                    {course.pivot.status === 'completed' ? 'Tamamlandı' : course.pivot.status === 'in_progress' ? 'Davam edir' : 'Başlanmayıb'}
                                </span>
                            </div>
                            <div className="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mb-2">
                                <div className="bg-indigo-500 rounded-full h-2 transition-all" style={{ width: `${course.pivot.progress}%` }}></div>
                            </div>
                            <div className="flex items-center justify-between text-sm text-gray-500">
                                <span>{Number(course.pivot.progress).toFixed(0)}% tamamlandı</span>
                                <Link to={`/courses/${course.slug}`} className="text-indigo-600 hover:underline">Davam et →</Link>
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}
