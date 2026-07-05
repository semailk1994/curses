import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

export default function Dashboard() {
    const { user } = useAuth();
    const [courses, setCourses] = useState([]);

    useEffect(() => {
        api.get('/my-courses').then(({ data }) => setCourses(data));
    }, []);

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 className="text-2xl font-bold text-matrix-green mb-6">
                <GlitchText>DASHBOARD</GlitchText>
            </h1>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div className="card-matrix">
                    <div className="text-3xl font-bold text-matrix-green neon-glow">{courses.length}</div>
                    <div className="text-sm text-matrix-green/60 mt-1">AKTİV KURSLAR</div>
                </div>
                <div className="card-matrix">
                    <div className="text-3xl font-bold text-neon-blue neon-glow">
                        {courses.filter(c => c.pivot.status === 'completed').length}
                    </div>
                    <div className="text-sm text-matrix-green/60 mt-1">TAMLANAN</div>
                </div>
                <div className="card-matrix">
                    <div className="text-3xl font-bold text-neon-purple neon-glow">{user?.name?.[0]}</div>
                    <div className="text-sm text-matrix-green/60 mt-1">{user?.email}</div>
                </div>
            </div>

            <h2 className="text-xl font-bold text-matrix-green mb-4">MƏNİM KURSLARIM</h2>
            {courses.length === 0 ? (
                <div className="card-matrix text-center py-12">
                    <p className="text-matrix-green/60 mb-4">Hələ heç bir kursa yazılmamısınız</p>
                    <Link to="/courses" className="btn-matrix">KURSLARA BAX</Link>
                </div>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {courses.map((course, index) => (
                        <div 
                            key={course.id} 
                            className="card-matrix animate-matrix-fade-in"
                            style={{ animationDelay: `${index * 0.1}s` }}
                        >
                            <div className="flex items-center justify-between mb-2">
                                <h3 className="font-bold text-matrix-green">{course.title}</h3>
                                <span className="badge-matrix">
                                    {course.pivot.status === 'completed' ? 'TAMLANDI' : course.pivot.status === 'in_progress' ? 'DAVAM EDİR' : 'BAŞLANMAYIB'}
                                </span>
                            </div>
                            <div className="w-full bg-matrix-green/20 h-2 mb-2">
                                <div 
                                    className="bg-matrix-green h-2 transition-all"
                                    style={{ 
                                        width: `${course.pivot.progress}%`,
                                        boxShadow: '0 0 10px #00ff41'
                                    }}
                                ></div>
                            </div>
                            <div className="flex items-center justify-between text-sm text-matrix-green/60">
                                <span>{Number(course.pivot.progress).toFixed(0)}% TAMAMLANDI</span>
                                <Link to={`/courses/${course.slug}`} className="text-matrix-green hover:neon-glow font-bold">DAVAM ET →</Link>
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}
