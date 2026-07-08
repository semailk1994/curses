import React, { useState } from 'react';
import { Outlet, Link, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';
import ThemeSwitcher from './ThemeSwitcher';

const navSections = [
    {
        label: 'ГЛАВНАЯ',
        items: [
            { path: '/admin', label: 'Dashboard', icon: '▣', end: true },
        ],
    },
    {
        label: 'УПРАВЛЕНИЕ',
        items: [
            { path: '/admin/courses', label: 'Курсы', icon: '▤' },
            { path: '/admin/categories', label: 'Категории', icon: '▥' },
            { path: '/admin/users', label: 'Пользователи', icon: '▦' },
            { path: '/admin/subscriptions', label: 'Подписки', icon: '💳' },
        ],
    },
    {
        label: 'КОНТЕНТ',
        items: [
            { path: '/admin/quizzes', label: 'Тесты', icon: '❓' },
            { path: '/admin/exercises', label: 'Упражнения', icon: '💻' },
            { path: '/admin/blog', label: 'Блог', icon: '📝' },
        ],
    },
    {
        label: 'СИСТЕМА',
        items: [
            { path: '/admin/finance', label: 'Финансы', icon: '▧' },
            { path: '/admin/settings', label: 'Настройки', icon: '▨' },
        ],
    },
];

export default function AdminLayout() {
    const location = useLocation();
    const navigate = useNavigate();
    const { user, logout } = useAuth();
    const { isMatrix } = useTheme();
    const [sidebarOpen, setSidebarOpen] = useState(true);

    const isActive = (path, end) => {
        if (end) return location.pathname === path;
        return location.pathname.startsWith(path);
    };

    const handleLogout = async () => {
        await logout();
        navigate('/login');
    };

    const sidebarBg = isMatrix ? 'bg-[#050505]' : 'bg-white';
    const sidebarBorder = isMatrix ? 'border-[#00ff41]/20' : 'border-gray-200';
    const mainBg = isMatrix ? 'bg-[#0a0a0a]' : 'bg-gray-50';
    const textColor = isMatrix ? 'text-[#c0c0c0]' : 'text-gray-700';
    const headerBg = isMatrix ? 'bg-[#050505]' : 'bg-white';
    const accent = isMatrix ? '#00ff41' : '#6366f1';
    const accentClass = isMatrix ? 'text-[#00ff41]' : 'text-indigo-600';
    const accentBg = isMatrix ? 'bg-[#00ff41]/10' : 'bg-indigo-50';
    const accentBorder = isMatrix ? 'border-[#00ff41]/20' : 'border-gray-200';
    const navActiveBg = isMatrix ? 'bg-[#00ff41]/10' : 'bg-indigo-50';
    const navActiveText = isMatrix ? 'text-[#00ff41]' : 'text-indigo-600';
    const navActiveBorder = isMatrix ? 'border-[#00ff41]' : 'border-indigo-600';
    const navInactiveText = isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500';
    const navHoverText = isMatrix ? 'hover:text-[#00ff41]/80' : 'hover:text-gray-700';
    const navHoverBg = isMatrix ? 'hover:bg-[#00ff41]/5' : 'hover:bg-gray-100';
    const sectionLabel = isMatrix ? 'text-[#00ff41]/40' : 'text-gray-400';
    const logoText = isMatrix ? 'text-[#00ff41]' : 'text-indigo-600';
    const logoShadow = isMatrix ? { textShadow: '0 0 10px #00ff41' } : {};
    const emailText = isMatrix ? 'text-[#00ff41]/60' : 'text-gray-500';
    const emailPrefix = isMatrix ? 'text-[#00ff41]/30' : 'text-gray-300';
    const avatarBg = isMatrix ? 'bg-[#00ff41]/10' : 'bg-indigo-100';
    const avatarBorder = isMatrix ? 'border-[#00ff41]/30' : 'border-indigo-200';
    const avatarText = isMatrix ? 'text-[#00ff41]' : 'text-indigo-600';
    const exitText = isMatrix ? 'text-[#00ff41]/40 hover:text-[#ff0040]' : 'text-gray-400 hover:text-red-500';
    const sidebarBtn = isMatrix ? 'text-[#00ff41]/40 hover:text-[#00ff41]/70 hover:bg-[#00ff41]/5' : 'text-gray-400 hover:text-gray-600 hover:bg-gray-100';
    const scanOverlay = isMatrix ? { background: 'repeating-linear-gradient(0deg, transparent, transparent 1px, rgba(0,255,65,0.3) 1px, rgba(0,255,65,0.3) 2px)' } : {};

    return (
        <div className={`flex min-h-screen ${mainBg} ${textColor} font-mono`}>
            {/* Sidebar */}
            <aside className={`${sidebarOpen ? 'w-64' : 'w-16'} ${sidebarBg} border-r ${sidebarBorder} transition-all duration-300 flex-shrink-0 flex flex-col relative`}>
                {/* Scan line overlay */}
                {isMatrix && (
                    <div className="absolute inset-0 pointer-events-none opacity-[0.03]" style={scanOverlay} />
                )}

                {/* Logo */}
                <div className={`p-4 border-b ${sidebarBorder}`}>
                    <Link to="/admin" className="flex items-center space-x-3 no-underline">
                        <span className={`${logoText} text-xl font-bold tracking-widest`} style={logoShadow}>
                            {sidebarOpen ? '◈ DEVADMIN' : '◈'}
                        </span>
                    </Link>
                </div>

                {/* Navigation */}
                <nav className="flex-1 p-3 space-y-6 overflow-y-auto">
                    {navSections.map((section) => (
                        <div key={section.label}>
                            {sidebarOpen && (
                                <div className={`${sectionLabel} text-[10px] tracking-[0.2em] mb-2 px-2 font-bold`}>
                                    {section.label}
                                </div>
                            )}
                            <div className="space-y-0.5">
                                {section.items.map((item) => {
                                    const active = isActive(item.path, item.end);
                                    return (
                                        <Link
                                            key={item.path}
                                            to={item.path}
                                            className={`flex items-center space-x-3 px-3 py-2.5 text-sm transition-all duration-200 no-underline ${
                                                active
                                                    ? `${navActiveBg} ${navActiveText} border-l-2 ${navActiveBorder}`
                                                    : `${navInactiveText} ${navHoverText} ${navHoverBg} border-l-2 border-transparent`
                                            }`}
                                            title={!sidebarOpen ? item.label : undefined}
                                        >
                                            <span className="text-base w-5 text-center">{item.icon}</span>
                                            {sidebarOpen && <span className="tracking-wider text-xs font-bold">{item.label}</span>}
                                        </Link>
                                    );
                                })}
                            </div>
                        </div>
                    ))}
                </nav>

                {/* Bottom actions */}
                <div className={`p-3 border-t ${sidebarBorder} space-y-2`}>
                    <Link to="/" className={`flex items-center space-x-3 px-3 py-2 text-sm ${navInactiveText} ${navHoverText} transition-all no-underline`}>
                        <span className="text-base">◁</span>
                        {sidebarOpen && <span className="tracking-wider text-xs font-bold">НА САЙТ</span>}
                    </Link>
                    <button
                        onClick={() => setSidebarOpen(!sidebarOpen)}
                        className={`w-full flex items-center justify-center p-2 ${sidebarBtn} border ${accentBorder} transition-all text-xs`}
                    >
                        {sidebarOpen ? '◀ СВЕРНУТЬ' : '▶'}
                    </button>
                </div>
            </aside>

            {/* Main area */}
            <div className="flex-1 flex flex-col min-w-0">
                {/* Top bar */}
                <header className={`${headerBg} border-b ${sidebarBorder} px-6 py-3 flex items-center justify-between`}>
                    <div className="flex items-center space-x-4">
                        {/* Breadcrumbs */}
                        <div className="flex items-center space-x-2 text-xs tracking-wider">
                            <Link to="/admin" className={`${navInactiveText} ${navHoverText} no-underline`}>ADMIN</Link>
                            {location.pathname.split('/').filter(Boolean).slice(1).map((segment, i, arr) => {
                                const path = '/admin/' + arr.slice(0, i + 1).join('/');
                                const isLast = i === arr.length - 1;
                                const label = segment.charAt(0).toUpperCase() + segment.slice(1).replace(/-/g, ' ');
                                return (
                                    <React.Fragment key={path}>
                                        <span className={emailPrefix}>/</span>
                                        {isLast ? (
                                            <span className={`${accentClass} font-bold`}>{label}</span>
                                        ) : (
                                            <Link to={path} className={`${navInactiveText} ${navHoverText} no-underline`}>{label}</Link>
                                        )}
                                    </React.Fragment>
                                );
                            })}
                        </div>
                    </div>

                    {/* User info + Theme Switcher */}
                    <div className="flex items-center space-x-4">
                        <ThemeSwitcher />
                        {user && (
                            <>
                                <span className={`text-xs ${emailText} hidden md:inline`}>
                                    <span className={emailPrefix}>{'> '}</span>
                                    {user.email}
                                </span>
                                <div className="flex items-center space-x-2">
                                    <div className={`w-7 h-7 rounded-full ${avatarBg} border ${avatarBorder} flex items-center justify-center`}>
                                        <span className={`${avatarText} text-xs font-bold`}>
                                            {(user.name || user.email || 'A')[0].toUpperCase()}
                                        </span>
                                    </div>
                                    <button
                                        onClick={handleLogout}
                                        className={`text-xs ${exitText} transition-all font-bold tracking-wider`}
                                    >
                                        EXIT
                                    </button>
                                </div>
                            </>
                        )}
                    </div>
                </header>

                {/* Page content */}
                <main className="flex-1 overflow-auto">
                    <div className="p-6">
                        <Outlet />
                    </div>
                </main>
            </div>
        </div>
    );
}
