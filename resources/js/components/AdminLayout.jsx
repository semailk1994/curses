import React, { useState } from 'react';
import { Outlet, Link, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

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
    const [sidebarOpen, setSidebarOpen] = useState(true);
    const [searchQuery, setSearchQuery] = useState('');

    const isActive = (path, end) => {
        if (end) return location.pathname === path;
        return location.pathname.startsWith(path);
    };

    const isCourseEditor = location.pathname.startsWith('/admin/courses/') && location.pathname !== '/admin/courses';

    const handleLogout = async () => {
        await logout();
        navigate('/login');
    };

    return (
        <div className="flex min-h-screen bg-[#0a0a0a] text-[#c0c0c0] font-mono">
            {/* Sidebar */}
            <aside className={`${sidebarOpen ? 'w-64' : 'w-16'} bg-[#050505] border-r border-[#00ff41]/20 transition-all duration-300 flex-shrink-0 flex flex-col relative`}>
                {/* Scan line overlay */}
                <div className="absolute inset-0 pointer-events-none opacity-[0.03]"
                    style={{
                        background: 'repeating-linear-gradient(0deg, transparent, transparent 1px, rgba(0,255,65,0.3) 1px, rgba(0,255,65,0.3) 2px)',
                    }}
                />

                {/* Logo */}
                <div className="p-4 border-b border-[#00ff41]/20">
                    <Link to="/admin" className="flex items-center space-x-3 no-underline">
                        <span className="text-[#00ff41] text-xl font-bold tracking-widest" style={{ textShadow: '0 0 10px #00ff41' }}>
                            {sidebarOpen ? '◈ DEVADMIN' : '◈'}
                        </span>
                    </Link>
                </div>

                {/* Navigation */}
                <nav className="flex-1 p-3 space-y-6 overflow-y-auto">
                    {navSections.map((section) => (
                        <div key={section.label}>
                            {sidebarOpen && (
                                <div className="text-[#00ff41]/40 text-[10px] tracking-[0.2em] mb-2 px-2 font-bold">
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
                                                    ? 'bg-[#00ff41]/10 text-[#00ff41] border-l-2 border-[#00ff41]'
                                                    : 'text-[#00ff41]/50 hover:text-[#00ff41]/80 hover:bg-[#00ff41]/5 border-l-2 border-transparent'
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
                <div className="p-3 border-t border-[#00ff41]/20 space-y-2">
                    <Link to="/" className="flex items-center space-x-3 px-3 py-2 text-sm text-[#00ff41]/40 hover:text-[#00ff41]/70 transition-all no-underline">
                        <span className="text-base">◁</span>
                        {sidebarOpen && <span className="tracking-wider text-xs font-bold">НА САЙТ</span>}
                    </Link>
                    <button
                        onClick={() => setSidebarOpen(!sidebarOpen)}
                        className="w-full flex items-center justify-center p-2 text-[#00ff41]/40 hover:text-[#00ff41]/70 hover:bg-[#00ff41]/5 border border-[#00ff41]/20 transition-all text-xs"
                    >
                        {sidebarOpen ? '◀ СВЕРНУТЬ' : '▶'}
                    </button>
                </div>
            </aside>

            {/* Main area */}
            <div className="flex-1 flex flex-col min-w-0">
                {/* Top bar */}
                <header className="bg-[#050505] border-b border-[#00ff41]/20 px-6 py-3 flex items-center justify-between">
                    <div className="flex items-center space-x-4">
                        {/* Breadcrumbs */}
                        <div className="flex items-center space-x-2 text-xs tracking-wider">
                            <Link to="/admin" className="text-[#00ff41]/50 hover:text-[#00ff41] no-underline">ADMIN</Link>
                            {location.pathname.split('/').filter(Boolean).slice(1).map((segment, i, arr) => {
                                const path = '/admin/' + arr.slice(0, i + 1).join('/');
                                const isLast = i === arr.length - 1;
                                const label = segment.charAt(0).toUpperCase() + segment.slice(1).replace(/-/g, ' ');
                                return (
                                    <React.Fragment key={path}>
                                        <span className="text-[#00ff41]/30">/</span>
                                        {isLast ? (
                                            <span className="text-[#00ff41] font-bold">{label}</span>
                                        ) : (
                                            <Link to={path} className="text-[#00ff41]/50 hover:text-[#00ff41] no-underline">{label}</Link>
                                        )}
                                    </React.Fragment>
                                );
                            })}
                        </div>
                    </div>

                    {/* User info */}
                    <div className="flex items-center space-x-4">
                        {user && (
                            <>
                                <span className="text-xs text-[#00ff41]/60 hidden md:inline">
                                    <span className="text-[#00ff41]/30">{'> '}</span>
                                    {user.email}
                                </span>
                                <div className="flex items-center space-x-2">
                                    <div className="w-7 h-7 rounded-full bg-[#00ff41]/10 border border-[#00ff41]/30 flex items-center justify-center">
                                        <span className="text-[#00ff41] text-xs font-bold">
                                            {(user.name || user.email || 'A')[0].toUpperCase()}
                                        </span>
                                    </div>
                                    <button
                                        onClick={handleLogout}
                                        className="text-xs text-[#00ff41]/40 hover:text-[#ff0040] transition-all font-bold tracking-wider"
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
