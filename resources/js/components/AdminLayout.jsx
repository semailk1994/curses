import React, { useState } from 'react';
import { Outlet, Link, useLocation } from 'react-router-dom';

const navItems = [
    { path: '/admin', label: 'Dashboard', icon: '📊' },
    { path: '/admin/users', label: 'İstifadəçilər', icon: '👥' },
    { path: '/admin/courses', label: 'Kurslar', icon: '📚' },
    { path: '/admin/settings', label: 'Ayarlar', icon: '⚙️' },
];

export default function AdminLayout() {
    const location = useLocation();
    const [sidebarOpen, setSidebarOpen] = useState(true);

    return (
        <div className="flex min-h-screen bg-gray-100 dark:bg-gray-900">
            {/* Sidebar */}
            <aside className={`${sidebarOpen ? 'w-64' : 'w-16'} bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transition-all duration-200 flex-shrink-0 flex flex-col`}>
                <div className="p-4 border-b border-gray-200 dark:border-gray-700">
                    <Link to="/admin" className="text-xl font-bold bg-gradient-to-r from-indigo-500 to-cyan-500 bg-clip-text text-transparent">
                        {sidebarOpen ? 'DevAcademy' : 'DA'}
                    </Link>
                </div>
                <nav className="p-2 space-y-1">
                    {navItems.map((item) => (
                        <Link
                            key={item.path}
                            to={item.path}
                            className={`flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-colors ${
                                location.pathname === item.path
                                    ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400'
                                    : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'
                            }`}
                        >
                            <span>{item.icon}</span>
                            {sidebarOpen && <span className="font-medium">{item.label}</span>}
                        </Link>
                    ))}
                </nav>
                <div className="p-2 mt-auto border-t border-gray-200 dark:border-gray-700">
                    <button onClick={() => setSidebarOpen(!sidebarOpen)} className="w-full p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        {sidebarOpen ? '◀' : '▶'}
                    </button>
                </div>
            </aside>

            {/* Main content */}
            <div className="flex-1 overflow-auto">
                <div className="p-6">
                    <Outlet />
                </div>
            </div>
        </div>
    );
}
