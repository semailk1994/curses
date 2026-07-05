import React, { useState, useEffect } from 'react';
import { Outlet, Link, useNavigate, useLocation } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';
import { useTranslation } from 'react-i18next';
import MatrixRain from './MatrixRain';
import GlitchText from './GlitchText';
import LanguageSwitcher from './LanguageSwitcher';
import ThemeSwitcher from './ThemeSwitcher';

export default function Layout() {
    const { user, logout } = useAuth();
    const { isMatrix } = useTheme();
    const { t } = useTranslation();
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
        <div className={`min-h-screen flex flex-col ${isMatrix ? 'bg-matrix-darker matrix-grid' : 'bg-[var(--bg-secondary)]'}`}>
            {isMatrix && <MatrixRain />}

            {/* Header */}
            <header className={`sticky top-0 z-50 transition-all duration-300 ${
                isMatrix
                    ? scrolled
                        ? 'bg-matrix-darker/95 backdrop-blur-xl border-b border-matrix-green/30 shadow-lg shadow-matrix-green/10'
                        : 'bg-matrix-darker/80 backdrop-blur-sm border-b border-matrix-green/20'
                    : scrolled
                        ? 'bg-white/95 backdrop-blur-xl border-b border-[var(--border-color)] shadow-md'
                        : 'bg-white border-b border-[var(--border-color)]'
            }`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center justify-between h-16 lg:h-18">
                        {/* Logo */}
                        <Link to="/" className="flex items-center space-x-3 group">
                            <div className={`w-10 h-10 flex items-center justify-center transition-all ${
                                isMatrix
                                    ? 'border-2 border-matrix-green bg-matrix-darker group-hover:bg-matrix-green/10 group-hover:shadow-lg group-hover:shadow-matrix-green/30'
                                    : 'bg-[var(--accent)] rounded-xl group-hover:bg-[var(--accent-hover)] group-hover:shadow-md'
                            }`}>
                                <span className={`font-bold text-xl ${isMatrix ? 'text-matrix-green neon-glow' : 'text-white'}`}>D</span>
                            </div>
                            {isMatrix ? (
                                <GlitchText className="text-xl font-bold text-matrix-green hidden sm:block neon-glow">
                                    DevAcademy
                                </GlitchText>
                            ) : (
                                <span className="text-xl font-bold text-[var(--text-primary)] hidden sm:block">
                                    DevAcademy
                                </span>
                            )}
                        </Link>

                        {/* Desktop Nav */}
                        <nav className="hidden lg:flex items-center space-x-1">
                            {[
                                { to: '/courses', label: t('nav.courses') },
                                { to: '/blog', label: t('nav.blog') },
                                { to: '/subscriptions', label: t('nav.subscriptions') },
                            ].map((item) => (
                                <Link
                                    key={item.to}
                                    to={item.to}
                                    className={`relative px-4 py-2 text-sm font-medium rounded-lg transition-all ${
                                        isMatrix
                                            ? location.pathname === item.to
                                                ? 'text-matrix-green bg-matrix-green/10 border border-matrix-green/30'
                                                : 'text-matrix-green/60 hover:text-matrix-green hover:bg-matrix-green/5 border border-transparent'
                                            : location.pathname === item.to
                                                ? 'text-[var(--accent)] bg-[var(--accent-light)]'
                                                : 'text-[var(--text-secondary)] hover:text-[var(--accent)] hover:bg-[var(--accent-light)]'
                                    }`}
                                >
                                    {item.label}
                                    {location.pathname === item.to && isMatrix && (
                                        <span className="absolute bottom-0 left-0 right-0 h-0.5 bg-matrix-green shadow-lg shadow-matrix-green/50"></span>
                                    )}
                                </Link>
                            ))}
                        </nav>

                        {/* Right side */}
                        <div className="flex items-center space-x-2">
                            <LanguageSwitcher />
                            <ThemeSwitcher />

                            {user ? (
                                <div className="flex items-center space-x-2">
                                    <Link
                                        to="/dashboard"
                                        className={`hidden sm:flex items-center space-x-2 px-3 py-2 rounded-lg transition-all ${
                                            isMatrix
                                                ? 'border border-matrix-green/30 hover:border-matrix-green hover:bg-matrix-green/10'
                                                : 'hover:bg-[var(--bg-tertiary)]'
                                        }`}
                                    >
                                        <div className={`w-8 h-8 flex items-center justify-center text-sm font-semibold ${
                                            isMatrix
                                                ? 'border border-matrix-green text-matrix-green'
                                                : 'bg-[var(--accent)] text-white rounded-full'
                                        }`}>
                                            {user.name?.[0]?.toUpperCase() || 'U'}
                                        </div>
                                        <span className={`text-sm font-medium ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                            {user.name}
                                        </span>
                                    </Link>
                                    {user.role === 'admin' && (
                                        <Link
                                            to="/admin"
                                            className={`hidden sm:flex px-3 py-1.5 text-xs font-semibold tracking-wider ${
                                                isMatrix
                                                    ? 'border border-matrix-green text-matrix-green bg-matrix-green/10'
                                                    : 'bg-[var(--accent)] text-white rounded-full'
                                            }`}
                                        >
                                            {t('nav.admin')}
                                        </Link>
                                    )}
                                    <button
                                        onClick={handleLogout}
                                        className="btn-matrix text-sm py-2 px-4"
                                    >
                                        {t('nav.logout')}
                                    </button>
                                </div>
                            ) : (
                                <div className="flex items-center space-x-2">
                                    <Link
                                        to="/login"
                                        className={`text-sm font-medium px-3 py-2 rounded-lg transition-all ${
                                            isMatrix
                                                ? 'text-matrix-green/60 hover:text-matrix-green hover:bg-matrix-green/5'
                                                : 'text-[var(--text-secondary)] hover:text-[var(--accent)] hover:bg-[var(--accent-light)]'
                                        }`}
                                    >
                                        {t('nav.login')}
                                    </Link>
                                    <Link to="/register" className="btn-matrix text-sm py-2 px-4">
                                        {t('nav.register')}
                                    </Link>
                                </div>
                            )}

                            {/* Mobile menu button */}
                            <button
                                onClick={() => setMobileMenu(!mobileMenu)}
                                className={`lg:hidden p-2.5 transition-all ${
                                    isMatrix
                                        ? 'border border-matrix-green/30 hover:border-matrix-green hover:bg-matrix-green/10'
                                        : 'hover:bg-[var(--bg-tertiary)] rounded-lg'
                                }`}
                                aria-label="Toggle menu"
                            >
                                <svg className={`w-5 h-5 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-secondary)]'}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    mobileMenu ? 'max-h-96 border-t' : 'max-h-0'
                } ${isMatrix ? 'border-matrix-green/30' : 'border-[var(--border-color)]'}`}>
                    <div className={`px-4 py-4 space-y-1 ${isMatrix ? 'bg-matrix-darker' : 'bg-white'}`}>
                        {[
                            { to: '/courses', label: t('nav.courses'), icon: '📚' },
                            { to: '/blog', label: t('nav.blog'), icon: '✍️' },
                            { to: '/subscriptions', label: t('nav.subscriptions'), icon: '💎' },
                        ].map((item) => (
                            <Link
                                key={item.to}
                                to={item.to}
                                className={`flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors ${
                                    isMatrix
                                        ? location.pathname === item.to
                                            ? 'bg-matrix-green/10 text-matrix-green border-l-2 border-matrix-green'
                                            : 'text-matrix-green/60 hover:bg-matrix-green/5 border-l-2 border-transparent'
                                        : location.pathname === item.to
                                            ? 'bg-[var(--accent-light)] text-[var(--accent)]'
                                            : 'text-[var(--text-secondary)] hover:bg-[var(--bg-tertiary)]'
                                }`}
                            >
                                <span>{item.icon}</span>
                                <span className="font-medium">{item.label}</span>
                            </Link>
                        ))}
                        {user && (
                            <Link
                                to="/dashboard"
                                className={`flex items-center space-x-3 px-4 py-3 transition-colors ${
                                    isMatrix
                                        ? 'text-matrix-green/60 hover:bg-matrix-green/5 border-l-2 border-transparent'
                                        : 'text-[var(--text-secondary)] hover:bg-[var(--bg-tertiary)]'
                                }`}
                            >
                                <span>📊</span>
                                <span className="font-medium">{t('nav.dashboard')}</span>
                            </Link>
                        )}
                        {user?.role === 'admin' && (
                            <Link
                                to="/admin"
                                className={`flex items-center space-x-3 px-4 py-3 transition-colors ${
                                    isMatrix
                                        ? 'text-matrix-green/60 hover:bg-matrix-green/5 border-l-2 border-transparent'
                                        : 'text-[var(--text-secondary)] hover:bg-[var(--bg-tertiary)]'
                                }`}
                            >
                                <span>⚙️</span>
                                <span className="font-medium">{t('nav.admin')}</span>
                            </Link>
                        )}
                        <div className="pt-2 flex gap-2">
                            <LanguageSwitcher />
                            <ThemeSwitcher />
                        </div>
                    </div>
                </div>
            </header>

            {/* Main Content */}
            <main className="flex-1 relative z-10">
                <Outlet />
            </main>

            {/* Footer */}
            <footer className={`border-t relative z-10 ${
                isMatrix
                    ? 'bg-matrix-darker border-matrix-green/20'
                    : 'bg-white border-[var(--border-color)]'
            }`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
                        {/* Brand */}
                        <div className="col-span-2 md:col-span-1">
                            <Link to="/" className="flex items-center space-x-3 mb-4">
                                <div className={`w-10 h-10 flex items-center justify-center ${
                                    isMatrix
                                        ? 'border-2 border-matrix-green bg-matrix-darker'
                                        : 'bg-[var(--accent)] rounded-xl'
                                }`}>
                                    <span className={`font-bold text-xl ${isMatrix ? 'text-matrix-green neon-glow' : 'text-white'}`}>D</span>
                                </div>
                                <span className={`text-xl font-bold ${isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--text-primary)]'}`}>DevAcademy</span>
                            </Link>
                            <p className={`text-sm mb-6 max-w-xs ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                                {t('footer.desc')}
                            </p>
                        </div>

                        {/* Courses */}
                        <div>
                            <h4 className={`text-sm font-semibold uppercase tracking-wider mb-4 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{t('footer.courses')}</h4>
                            <ul className="space-y-3">
                                <li><Link to="/courses" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.allCourses')}</Link></li>
                                <li><Link to="/courses?level=beginner" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.beginnerLevel')}</Link></li>
                                <li><Link to="/courses?level=intermediate" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.intermediateLevel')}</Link></li>
                                <li><Link to="/courses?level=advanced" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.advancedLevel')}</Link></li>
                            </ul>
                        </div>

                        {/* Company */}
                        <div>
                            <h4 className={`text-sm font-semibold uppercase tracking-wider mb-4 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{t('footer.company')}</h4>
                            <ul className="space-y-3">
                                <li><Link to="/blog" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.blog')}</Link></li>
                                <li><Link to="/subscriptions" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.subscriptions')}</Link></li>
                                <li><a href="#" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.about')}</a></li>
                                <li><a href="#" className={`text-sm transition-colors ${isMatrix ? 'text-matrix-green/60 hover:text-matrix-green' : 'text-[var(--text-secondary)] hover:text-[var(--accent)]'}`}>{t('footer.contact')}</a></li>
                            </ul>
                        </div>

                        {/* Contact */}
                        <div>
                            <h4 className={`text-sm font-semibold uppercase tracking-wider mb-4 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>{t('footer.contactTitle')}</h4>
                            <ul className="space-y-3">
                                <li className={`flex items-center space-x-2 text-sm ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>info@devacademy.az</span>
                                </li>
                                <li className={`flex items-center space-x-2 text-sm ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Bakı, Azərbaycan</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {/* Bottom */}
                    <div className={`border-t mt-10 pt-8 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 ${
                        isMatrix ? 'border-matrix-green/20' : 'border-[var(--border-color)]'
                    }`}>
                        <p className={`text-sm ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                            © 2026 DevAcademy. {t('footer.copyright')}
                        </p>
                        <div className={`flex items-center space-x-6 text-sm ${isMatrix ? 'text-matrix-green/40' : 'text-[var(--text-muted)]'}`}>
                            <a href="#" className={`transition-colors ${isMatrix ? 'hover:text-matrix-green' : 'hover:text-[var(--accent)]'}`}>{t('footer.privacy')}</a>
                            <a href="#" className={`transition-colors ${isMatrix ? 'hover:text-matrix-green' : 'hover:text-[var(--accent)]'}`}>{t('footer.terms')}</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    );
}
