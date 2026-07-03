import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import api from '../utils/api';

export default function Home() {
    const [courses, setCourses] = useState([]);
    const [posts, setPosts] = useState([]);
    const [stats, setStats] = useState({});

    useEffect(() => {
        api.get('/courses?sort=rating&order=desc&per_page=6').then(({ data }) => setCourses(data.data || data));
        api.get('/blog/posts?per_page=3').then(({ data }) => setPosts(data.data || data));
        setStats({ students: 1500, courses: 50, lessons: 300, instructors: 15 });
    }, []);

    return (
        <div>
            {/* Hero Section */}
            <section className="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-700">
                {/* Background pattern */}
                <div className="absolute inset-0 opacity-10">
                    <div className="absolute inset-0" style={{
                        backgroundImage: 'radial-gradient(circle at 25% 25%, white 1px, transparent 1px)',
                        backgroundSize: '50px 50px'
                    }}></div>
                </div>
                
                {/* Gradient orbs */}
                <div className="absolute top-0 left-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
                <div className="absolute bottom-0 right-0 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style={{ animationDelay: '2s' }}></div>

                <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
                    <div className="text-center max-w-4xl mx-auto">
                        <div className="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-8">
                            <span className="w-2 h-2 bg-emerald-400 rounded-full mr-2 animate-pulse"></span>
                            Yeni kurslar əlavə olundu
                        </div>
                        
                        <h1 className="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                            Proqramlaşdırmanı{' '}
                            <span className="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-cyan-400">
                                Öyrən
                            </span>
                            ,<br />
                            <span className="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-orange-400">
                                Karyeranı Qur
                            </span>
                        </h1>
                        
                        <p className="text-lg md:text-xl text-indigo-100/90 mb-10 max-w-2xl mx-auto leading-relaxed">
                            Sıfırdan professional səviyyəyə qədər proqramlaşdırma kursları. 
                            Azərbaycan dilində interaktiv dərslər, real layihələr və sertifikat.
                        </p>
                        
                        <div className="flex flex-col sm:flex-row gap-4 justify-center">
                            <Link
                                to="/courses"
                                className="group inline-flex items-center justify-center bg-white text-indigo-700 font-semibold py-4 px-8 rounded-2xl shadow-xl shadow-indigo-900/30 hover:shadow-2xl hover:shadow-indigo-900/40 transition-all hover:-translate-y-1"
                            >
                                Kurslara Başla
                                <svg className="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </Link>
                            <Link
                                to="/register"
                                className="inline-flex items-center justify-center bg-cyan-500/90 hover:bg-cyan-500 text-white font-semibold py-4 px-8 rounded-2xl shadow-xl shadow-cyan-900/30 hover:shadow-2xl hover:shadow-cyan-900/40 transition-all hover:-translate-y-1 backdrop-blur-sm"
                            >
                                Pulsuz Qeydiyyat
                            </Link>
                        </div>

                        {/* Trust badges */}
                        <div className="mt-12 flex flex-wrap items-center justify-center gap-6 text-white/70 text-sm">
                            <div className="flex items-center">
                                <svg className="w-5 h-5 mr-2 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                </svg>
                                Pulsuz kurslar mövcuddur
                            </div>
                            <div className="flex items-center">
                                <svg className="w-5 h-5 mr-2 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                </svg>
                                Sertifikat verilir
                            </div>
                            <div className="flex items-center">
                                <svg className="w-5 h-5 mr-2 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                </svg>
                                7/24 dəstək
                            </div>
                        </div>
                    </div>
                </div>

                {/* Wave divider */}
                <div className="absolute bottom-0 left-0 right-0">
                    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-full">
                        <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F9FAFB"/>
                    </svg>
                </div>
            </section>

            {/* Stats */}
            <section className="bg-gray-50 dark:bg-gray-900 -mt-1 relative z-10">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
                        {[
                            { value: stats.students, label: 'Tələbə', icon: '👨‍🎓', color: 'from-indigo-500 to-indigo-600' },
                            { value: stats.courses, label: 'Kurs', icon: '📚', color: 'from-cyan-500 to-cyan-600' },
                            { value: stats.lessons, label: 'Dərs', icon: '📝', color: 'from-emerald-500 to-emerald-600' },
                            { value: stats.instructors, label: 'Müəllim', icon: '👨‍🏫', color: 'from-purple-500 to-purple-600' },
                        ].map((s, i) => (
                            <div key={i} className="bg-white dark:bg-gray-800 rounded-2xl p-6 text-center shadow-lg shadow-gray-200/50 dark:shadow-gray-900/50 border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-shadow">
                                <div className="text-3xl mb-3">{s.icon}</div>
                                <div className={`text-3xl md:text-4xl font-bold bg-gradient-to-r ${s.color} bg-clip-text text-transparent`}>
                                    {s.value}+
                                </div>
                                <div className="text-sm text-gray-600 dark:text-gray-400 mt-1 font-medium">{s.label}</div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Featured Courses */}
            <section className="bg-white dark:bg-gray-800">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                    <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10">
                        <div>
                            <h2 className="text-2xl md:text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                                Populyar Kurslar
                            </h2>
                            <p className="text-gray-600 dark:text-gray-400">Ən çox bəyənilən kurslara nəzər salın</p>
                        </div>
                        <Link
                            to="/courses"
                            className="mt-4 sm:mt-0 inline-flex items-center text-indigo-600 dark:text-indigo-400 font-semibold hover:text-indigo-700 group"
                        >
                            Hamısına bax
                            <svg className="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                            </svg>
                        </Link>
                    </div>
                    
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {courses.map((course) => (
                            <Link key={course.id} to={`/courses/${course.slug}`} className="card-hover group">
                                <div className="flex items-center justify-between mb-4">
                                    <span className={`badge ${course.level === 'beginner' ? 'badge-success' : course.level === 'intermediate' ? 'badge-warning' : 'badge-primary'}`}>
                                        {course.level === 'beginner' ? 'Başlanğıc' : course.level === 'intermediate' ? 'Orta' : course.level === 'advanced' ? 'Qabaqcıl' : 'Ekspert'}
                                    </span>
                                    {course.price > 0 ? (
                                        <span className="text-lg font-bold text-gray-900 dark:text-gray-100">{course.price} AZN</span>
                                    ) : (
                                        <span className="badge-success">Pulsuz</span>
                                    )}
                                </div>
                                <h3 className="font-semibold text-lg text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors mb-3 line-clamp-2">
                                    {course.title}
                                </h3>
                                <p className="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{course.description}</p>
                                <div className="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 pt-4 border-t border-gray-100 dark:border-gray-700">
                                    <span className="flex items-center">
                                        <svg className="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        {course.lessons_count} dərs
                                    </span>
                                    <span className="flex items-center">
                                        <svg className="w-4 h-4 mr-1.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        {Number(course.rating).toFixed(1)}
                                    </span>
                                </div>
                            </Link>
                        ))}
                    </div>
                </div>
            </section>

            {/* Features Section */}
            <section className="bg-gray-50 dark:bg-gray-900">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                    <div className="text-center mb-12">
                        <h2 className="text-2xl md:text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                            Niyə DevAcademy?
                        </h2>
                        <p className="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                            Biz sizə keyfiyyətli təhsil və praktiki biliklər təklif edirik
                        </p>
                    </div>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                        {[
                            {
                                icon: '🎯',
                                title: 'Praktiki Yanaşma',
                                description: 'Hər kurs real layihələr və praktiki tapşırıqlarla zəngindir. Nəzəriyyəni praktikada tətbiq etməyi öyrənəcəksiniz.'
                            },
                            {
                                icon: '👨‍🏫',
                                title: 'Təcrübəli Müəllimlər',
                                description: 'Sahələrində illik təcrübəyə malik peşəkarlar tərəfindən tədris olunur. Hər sualınıza cavab alacaqsınız.'
                            },
                            {
                                icon: '📜',
                                title: 'Sertifikat',
                                description: 'Kursu uğurla başa vurduqdan sonra rəsmi sertifikat əldə edəcəksiniz. CV-nizə əlavə edə bilərsiniz.'
                            }
                        ].map((feature, i) => (
                            <div key={i} className="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg shadow-gray-200/50 dark:shadow-gray-900/50 border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all hover:-translate-y-1">
                                <div className="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-cyan-500 flex items-center justify-center text-2xl mb-5 shadow-lg shadow-indigo-500/30">
                                    {feature.icon}
                                </div>
                                <h3 className="text-lg font-bold text-gray-900 dark:text-gray-100 mb-3">{feature.title}</h3>
                                <p className="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">{feature.description}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Blog */}
            {posts.length > 0 && (
                <section className="bg-white dark:bg-gray-800">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                        <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10">
                            <div>
                                <h2 className="text-2xl md:text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                                    Son Məqalələr
                                </h2>
                                <p className="text-gray-600 dark:text-gray-400">Proqramlaşdırma haqqında maraqlı məqalələr</p>
                            </div>
                            <Link
                                to="/blog"
                                className="mt-4 sm:mt-0 inline-flex items-center text-indigo-600 dark:text-indigo-400 font-semibold hover:text-indigo-700 group"
                            >
                                Hamısına bax
                                <svg className="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {posts.map((post) => (
                                <Link key={post.id} to={`/blog/${post.slug}`} className="card-hover group">
                                    <div className="h-40 bg-gradient-to-br from-indigo-100 to-cyan-100 dark:from-indigo-900/30 dark:to-cyan-900/30 rounded-xl mb-4 flex items-center justify-center">
                                        <span className="text-4xl">✍️</span>
                                    </div>
                                    <h3 className="font-semibold text-lg text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors mb-2 line-clamp-2">{post.title}</h3>
                                    <p className="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-4">{post.excerpt}</p>
                                    <div className="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                        <span className="flex items-center">
                                            <svg className="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            {post.author?.name}
                                        </span>
                                        <span className="mx-2">•</span>
                                        <span className="flex items-center">
                                            <svg className="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {new Date(post.published_at).toLocaleDateString('az')}
                                        </span>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            {/* CTA */}
            <section className="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-cyan-600">
                <div className="absolute inset-0 opacity-10">
                    <div className="absolute inset-0" style={{
                        backgroundImage: 'radial-gradient(circle at 50% 50%, white 1px, transparent 1px)',
                        backgroundSize: '30px 30px'
                    }}></div>
                </div>
                <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 text-center">
                    <h2 className="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">
                        Bugün Başlayın!
                    </h2>
                    <p className="text-lg text-white/80 mb-10 max-w-xl mx-auto">
                        Pulsuz qeydiyyatdan keçin və ilk dərsinizə başlayın. Karyeranızı dəyişmək üçün ilk addımı atın.
                    </p>
                    <div className="flex flex-col sm:flex-row gap-4 justify-center">
                        <Link
                            to="/register"
                            className="inline-flex items-center justify-center bg-white text-indigo-700 font-semibold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1"
                        >
                            Pulsuz Qeydiyyat
                            <svg className="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </Link>
                        <Link
                            to="/courses"
                            className="inline-flex items-center justify-center bg-white/10 backdrop-blur-sm text-white font-semibold py-4 px-8 rounded-2xl border border-white/30 hover:bg-white/20 transition-all hover:-translate-y-1"
                        >
                            Kurslara Bax
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    );
}
