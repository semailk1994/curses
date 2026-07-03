import React, { useState, useEffect } from 'react';
import { Outlet, Link, useNavigate, useLocation } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';

export default function Layout() {
    const { user, logout } = useAuth();
    const { dark, toggleDark } = useTheme();
    const [mobileMenu, setMobileMenu] = useState(false);
    const [scrolled, setScrolled] = useState(false);
    const navigate = useNavigate();
    const location = useLocation();

    useEffect(() => {
        const handleScroll = () => {
            setScrolled(window.scrollY > 20);
        };
        window.addEventListener('scroll', handleScroll);
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    useEffect(() => {
        setMobileMenu(false);
    }, [location]);

    const handleLogout = async () => {
        await logout();
        navigate('/');
    };

    return (
        <div className="min-h-screen flex flex-col bg-gray-50 dark:bg-gray-900">
            {/* Header */}
            <header className={`sticky top-0 z-50 transition-all duration-300 ${
                scrolled 
                    ? 'bg-white/90 dark:bg-gray-800/90 backdrop-blur-xl shadow-lg shadow-gray-200/50 dark:shadow-gray-900/50 border-b border-gray-100 dark:border-gray-700/50' 
                    : 'bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700'
            }`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center justify-between h-16 lg:h-18">
                        {/* Logo */}
                        <Link to="/" className="flex items-center space-x-2 group">
                            <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:shadow-indigo-500/50 transition-shadow">
                                <span className="text-white font-bold text-lg">D</span>
                            </div>
                            <span className="text-xl font-bold gradient-text hidden sm:block">
                                DevAcademy
                            </span>
                        </Link>

                        {/* Desktop Nav */}
                        <nav className="hidden lg:flex items-center space-x-1">
                            {[
                                { to: '/courses', label: 'Kurslar' },
                                { to: '/blog', label: 'Bloq' },
                                { to: '/subscriptions', label: 'Abunəlik' },
                            ].map((item) => (
                                <Link
                                    key={item.to}
                                    to={item.to}
                                    className={`relative px-4 py-2 text-sm font-medium rounded-lg transition-all ${
                                        location.pathname === item.to
                                            ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30'
                                            : 'text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-gray-700/50'
                                    }`}
                                >
                                    {item.label}
                                </Link>
                            ))}
                        </nav>

                        {/* Right side */}
                        <div className="flex items-center space-x-2 sm:space-x-3">
                            {/* Theme Toggle */}
                            <button
                                onClick={toggleDark}
                                className="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors relative group"
                                aria-label={dark ? 'Switch to light mode' : 'Switch to dark mode'}
                            >
                                <div className="w-5 h-5 relative">
                                    {dark ? (
                                        <svg className="w-5 h-5 text-amber-400 transition-transform group-hover:rotate-45" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clipRule="evenodd" />
                                        </svg>
                                    ) : (
                                        <svg className="w-5 h-5 text-gray-500 transition-transform group-hover:-rotate-12" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                                        </svg>
                                    )}
                                </div>
                            </button>

                            {user ? (
                                <div className="flex items-center space-x-2 sm:space-x-3">
                                    <Link
                                        to="/dashboard"
                                        className="hidden sm:flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                                    >
                                        <div className="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-cyan-500 flex items-center justify-center text-white text-sm font-semibold">
                                            {user.name?.[0]?.toUpperCase() || 'U'}
                                        </div>
                                        <span className="text-sm font-medium text-gray-700 dark:text-gray-300">
                                            {user.name}
                                        </span>
                                    </Link>
                                    {user.role === 'admin' && (
                                        <Link
                                            to="/admin"
                                            className="hidden sm:flex px-3 py-1.5 text-xs font-semibold bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-full shadow-md shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-shadow"
                                        >
                                            Admin
                                        </Link>
                                    )}
                                    <button
                                        onClick={handleLogout}
                                        className="btn-primary text-sm py-2 px-4"
                                    >
                                        Çıxış
                                    </button>
                                </div>
                            ) : (
                                <div className="flex items-center space-x-2">
                                    <Link
                                        to="/login"
                                        className="text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                                    >
                                        Giriş
                                    </Link>
                                    <Link to="/register" className="btn-primary text-sm py-2 px-4">
                                        Qeydiyyat
                                    </Link>
                                </div>
                            )}

                            {/* Mobile menu button */}
                            <button
                                onClick={() => setMobileMenu(!mobileMenu)}
                                className="lg:hidden p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                                aria-label="Toggle menu"
                            >
                                <svg className="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {mobileMenu ? (
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                                    ) : (
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                                    )}
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {/* Mobile menu */}
                <div className={`lg:hidden overflow-hidden transition-all duration-300 ${
                    mobileMenu ? 'max-h-96 border-t border-gray-200 dark:border-gray-700' : 'max-h-0'
                }`}>
                    <div className="px-4 py-4 space-y-1 bg-white dark:bg-gray-800">
                        {[
                            { to: '/courses', label: 'Kurslar', icon: '📚' },
                            { to: '/blog', label: 'Bloq', icon: '✍️' },
                            { to: '/subscriptions', label: 'Abunəlik', icon: '💎' },
                        ].map((item) => (
                            <Link
                                key={item.to}
                                to={item.to}
                                className={`flex items-center space-x-3 px-4 py-3 rounded-xl transition-colors ${
                                    location.pathname === item.to
                                        ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400'
                                        : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'
                                }`}
                            >
                                <span>{item.icon}</span>
                                <span className="font-medium">{item.label}</span>
                            </Link>
                        ))}
                        {user && (
                            <Link
                                to="/dashboard"
                                className="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                            >
                                <span>📊</span>
                                <span className="font-medium">Dashboard</span>
                            </Link>
                        )}
                        {user?.role === 'admin' && (
                            <Link
                                to="/admin"
                                className="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                            >
                                <span>⚙️</span>
                                <span className="font-medium">Admin Panel</span>
                            </Link>
                        )}
                    </div>
                </div>
            </header>

            {/* Main Content */}
            <main className="flex-1">
                <Outlet />
            </main>

            {/* Footer */}
            <footer className="bg-gray-900 dark:bg-gray-950 text-gray-300">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
                        {/* Brand */}
                        <div className="col-span-2 md:col-span-1">
                            <Link to="/" className="flex items-center space-x-2 mb-4">
                                <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                                    <span className="text-white font-bold text-xl">D</span>
                                </div>
                                <span className="text-xl font-bold text-white">DevAcademy</span>
                            </Link>
                            <p className="text-sm text-gray-400 mb-6 max-w-xs">
                                Proqramlaşdırmanı öyrənmək üçün ən yaxşı platforma. Azərbaycan dilində keyfiyyətli təhsil.
                            </p>
                            <div className="flex space-x-3">
                                {['facebook', 'twitter', 'instagram', 'linkedin'].map((social) => (
                                    <a
                                        key={social}
                                        href="#"
                                        className="w-9 h-9 rounded-lg bg-gray-800 hover:bg-gray-700 flex items-center justify-center text-gray-400 hover:text-white transition-colors"
                                        aria-label={social}
                                    >
                                        <span className="text-sm">
                                            {social === 'facebook' && 'f'}
                                            {social === 'twitter' && '𝕏'}
                                            {social === 'instagram' && '📷'}
                                            {social === 'linkedin' && 'in'}
                                        </span>
                                    </a>
                                ))}
                            </div>
                        </div>

                        {/* Courses */}
                        <div>
                            <h4 className="text-sm font-semibold text-white uppercase tracking-wider mb-4">Kurslar</h4>
                            <ul className="space-y-3">
                                <li>
                                    <Link to="/courses" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Bütün kurslar
                                    </Link>
                                </li>
                                <li>
                                    <Link to="/courses?level=beginner" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Başlanğıc səviyyə
                                    </Link>
                                </li>
                                <li>
                                    <Link to="/courses?level=intermediate" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Orta səviyyə
                                    </Link>
                                </li>
                                <li>
                                    <Link to="/courses?level=advanced" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Qabaqcıl səviyyə
                                    </Link>
                                </li>
                            </ul>
                        </div>

                        {/* Company */}
                        <div>
                            <h4 className="text-sm font-semibold text-white uppercase tracking-wider mb-4">Şirkət</h4>
                            <ul className="space-y-3">
                                <li>
                                    <Link to="/blog" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Bloq
                                    </Link>
                                </li>
                                <li>
                                    <Link to="/subscriptions" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Abunəlik
                                    </Link>
                                </li>
                                <li>
                                    <a href="#" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Haqqımızda
                                    </a>
                                </li>
                                <li>
                                    <a href="#" className="text-sm text-gray-400 hover:text-white transition-colors">
                                        Əlaqə
                                    </a>
                                </li>
                            </ul>
                        </div>

                        {/* Contact */}
                        <div>
                            <h4 className="text-sm font-semibold text-white uppercase tracking-wider mb-4">Əlaqə</h4>
                            <ul className="space-y-3">
                                <li className="flex items-center space-x-2 text-sm text-gray-400">
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>info@devacademy.az</span>
                                </li>
                                <li className="flex items-center space-x-2 text-sm text-gray-400">
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Bakı, Azərbaycan</span>
                                </li>
                                <li className="flex items-center space-x-2 text-sm text-gray-400">
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <span>+994 XX XXX XX XX</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {/* Bottom */}
                    <div className="border-t border-gray-800 mt-10 pt-8 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                        <p className="text-sm text-gray-500">
                            © 2026 DevAcademy. Bütün hüquqlar qorunur.
                        </p>
                        <div className="flex items-center space-x-6 text-sm text-gray-500">
                            <a href="#" className="hover:text-white transition-colors">Məxfilik Siyasəti</a>
                            <a href="#" className="hover:text-white transition-colors">İstifadə Şərtləri</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    );
}
