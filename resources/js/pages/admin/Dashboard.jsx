import React, { useEffect, useState } from 'react';
import api from '../../utils/api';

export default function AdminDashboard() {
    const [stats, setStats] = useState(null);

    useEffect(() => {
        api.get('/admin/stats').then(({ data }) => setStats(data));
    }, []);

    if (!stats) return <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>;

    return (
        <div>
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Dashboard</h1>

            <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div className="card">
                    <div className="text-sm text-gray-500">İstifadəçilər</div>
                    <div className="text-3xl font-bold text-indigo-600">{stats.users_count}</div>
                </div>
                <div className="card">
                    <div className="text-sm text-gray-500">Kurslar</div>
                    <div className="text-3xl font-bold text-cyan-600">{stats.courses_count}</div>
                </div>
                <div className="card">
                    <div className="text-sm text-gray-500">Aktiv Abunəlik</div>
                    <div className="text-3xl font-bold text-emerald-600">{stats.active_subscriptions}</div>
                </div>
                <div className="card">
                    <div className="text-sm text-gray-500">Ümumi Gəlir</div>
                    <div className="text-3xl font-bold text-amber-600">{Number(stats.total_revenue).toFixed(0)} AZN</div>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div className="card">
                    <h3 className="font-semibold mb-4">Son İstifadəçilər</h3>
                    <div className="space-y-3">
                        {stats.recent_users?.map((u) => (
                            <div key={u.id} className="flex items-center justify-between text-sm">
                                <span className="font-medium">{u.name}</span>
                                <span className="text-gray-500">{new Date(u.created_at).toLocaleDateString('az')}</span>
                            </div>
                        ))}
                    </div>
                </div>
                <div className="card">
                    <h3 className="font-semibold mb-4">Son Ödənişlər</h3>
                    <div className="space-y-3">
                        {stats.recent_payments?.map((p) => (
                            <div key={p.id} className="flex items-center justify-between text-sm">
                                <span className="font-medium">{p.user?.name}</span>
                                <span className="text-emerald-600 font-semibold">{Number(p.amount).toFixed(2)} AZN</span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </div>
    );
}
