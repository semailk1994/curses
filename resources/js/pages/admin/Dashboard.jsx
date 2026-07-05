import React, { useEffect, useState } from 'react';
import api from '../../utils/api';
import {
    LineChart, Line, BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip,
    ResponsiveContainer, AreaChart, Area,
} from 'recharts';

const CustomTooltip = ({ active, payload, label }) => {
    if (active && payload && payload.length) {
        return (
            <div className="bg-[#050505] border border-[#00ff41]/30 px-4 py-3 shadow-lg shadow-[#00ff41]/10">
                <p className="text-[#00ff41] text-xs font-bold tracking-wider mb-1">{label}</p>
                {payload.map((entry, i) => (
                    <p key={i} className="text-xs text-[#c0c0c0]" style={{ color: entry.color }}>
                        {entry.name}: <span className="text-[#00ff41]">{entry.value}</span>
                    </p>
                ))}
            </div>
        );
    }
    return null;
};

export default function AdminDashboard() {
    const [stats, setStats] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [timeRange, setTimeRange] = useState('month');

    useEffect(() => {
        api.get('/admin/stats')
            .then(({ data }) => {
                setStats(data);
                setLoading(false);
            })
            .catch((err) => {
                setError(err.message);
                setLoading(false);
            });
    }, []);

    if (loading) {
        return (
            <div className="flex items-center justify-center h-64">
                <div className="text-center">
                    <div className="w-8 h-8 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin mx-auto mb-4" />
                    <div className="text-[#00ff41]/60 text-xs tracking-widest animate-pulse">LOADING...</div>
                </div>
            </div>
        );
    }

    if (error) {
        return (
            <div className="border border-[#ff0040]/30 bg-[#ff0040]/5 p-6 text-center">
                <div className="text-[#ff0040] text-lg mb-2">⚠</div>
                <div className="text-[#ff0040] text-xs tracking-wider font-bold">ОШИБКА ЗАГРУЗКИ</div>
                <div className="text-[#ff0040]/60 text-xs mt-1">{error}</div>
            </div>
        );
    }

    const statCards = [
        { label: 'ПОЛЬЗОВАТЕЛИ', value: stats.users_count, color: '#00ff41', suffix: '' },
        { label: 'КУРСЫ', value: stats.courses_count, color: '#00f0ff', suffix: '' },
        { label: 'АКТИВНЫЕ ПОДПИСКИ', value: stats.active_subscriptions, color: '#bf00ff', suffix: '' },
        { label: 'ДОХОД', value: Number(stats.total_revenue || 0).toLocaleString(), color: '#ff0080', suffix: ' ₽' },
    ];

    const chartData = stats.revenue_by_month?.map(r => ({
        month: r.month,
        revenue: Number(r.total || 0),
        users: stats.users_by_month?.find(u => u.month === r.month)?.count || 0,
    })) || [];

    return (
        <div className="space-y-6 animate-matrix-fade-in">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-[#00ff41] tracking-wider" style={{ textShadow: '0 0 20px rgba(0,255,65,0.3)' }}>
                        DASHBOARD
                    </h1>
                    <p className="text-xs text-[#00ff41]/40 tracking-wider mt-1">
                        СИСТЕМА УПРАВЛЕНИЯ ОБУЧЕНИЕМ
                    </p>
                </div>
                <div className="flex space-x-2">
                    {['week', 'month', 'year'].map((range) => (
                        <button
                            key={range}
                            onClick={() => setTimeRange(range)}
                            className={`px-3 py-1.5 text-[10px] tracking-widest font-bold border transition-all ${
                                timeRange === range
                                    ? 'border-[#00ff41] text-[#00ff41] bg-[#00ff41]/10 shadow-[0_0_10px_rgba(0,255,65,0.2)]'
                                    : 'border-[#00ff41]/20 text-[#00ff41]/40 hover:text-[#00ff41]/70 hover:border-[#00ff41]/40'
                            }`}
                        >
                            {range === 'week' ? 'НЕДЕЛЯ' : range === 'month' ? 'МЕСЯЦ' : 'ГОД'}
                        </button>
                    ))}
                </div>
            </div>

            {/* Stat Cards */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                {statCards.map((card) => (
                    <div key={card.label} className="relative border border-[#00ff41]/20 bg-[#050505]/80 p-5 group hover:border-[#00ff41]/50 transition-all duration-300">
                        {/* Top accent line */}
                        <div className="absolute top-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-[#00ff41]/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity" />
                        
                        <div className="text-[10px] tracking-[0.2em] text-[#00ff41]/40 mb-2 font-bold">{card.label}</div>
                        <div
                            className="text-3xl font-bold tracking-tight"
                            style={{ color: card.color, textShadow: `0 0 20px ${card.color}40` }}
                        >
                            {card.value}{card.suffix}
                        </div>
                        <div className="mt-2 h-1 bg-[#00ff41]/5 w-full overflow-hidden">
                            <div
                                className="h-full transition-all duration-1000"
                                style={{
                                    width: '100%',
                                    background: `linear-gradient(90deg, ${card.color}, transparent)`,
                                    opacity: 0.5,
                                }}
                            />
                        </div>
                    </div>
                ))}
            </div>

            {/* Charts */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {/* Revenue Chart */}
                <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-5">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-xs font-bold tracking-wider text-[#00ff41]">ДОХОД ПО МЕСЯЦАМ</h3>
                        <span className="text-[10px] text-[#00ff41]/30 tracking-wider">₽</span>
                    </div>
                    <div className="h-64">
                        <ResponsiveContainer width="100%" height="100%">
                            <AreaChart data={chartData}>
                                <defs>
                                    <linearGradient id="revenueGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="5%" stopColor="#00ff41" stopOpacity={0.2} />
                                        <stop offset="95%" stopColor="#00ff41" stopOpacity={0} />
                                    </linearGradient>
                                </defs>
                                <CartesianGrid strokeDasharray="3 3" stroke="#00ff41" strokeOpacity={0.1} />
                                <XAxis dataKey="month" tick={{ fill: '#00ff41', fontSize: 10, opacity: 0.5 }} axisLine={{ stroke: '#00ff41', strokeOpacity: 0.2 }} />
                                <YAxis tick={{ fill: '#00ff41', fontSize: 10, opacity: 0.5 }} axisLine={{ stroke: '#00ff41', strokeOpacity: 0.2 }} />
                                <Tooltip content={<CustomTooltip />} />
                                <Area type="monotone" dataKey="revenue" stroke="#00ff41" strokeWidth={2} fillOpacity={1} fill="url(#revenueGrad)" name="Доход" />
                            </AreaChart>
                        </ResponsiveContainer>
                    </div>
                </div>

                {/* Users Chart */}
                <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-5">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-xs font-bold tracking-wider text-[#00f0ff]">РЕГИСТРАЦИИ ПО МЕСЯЦАМ</h3>
                        <span className="text-[10px] text-[#00f0ff]/30 tracking-wider">NEW</span>
                    </div>
                    <div className="h-64">
                        <ResponsiveContainer width="100%" height="100%">
                            <BarChart data={chartData}>
                                <CartesianGrid strokeDasharray="3 3" stroke="#00f0ff" strokeOpacity={0.1} />
                                <XAxis dataKey="month" tick={{ fill: '#00f0ff', fontSize: 10, opacity: 0.5 }} axisLine={{ stroke: '#00f0ff', strokeOpacity: 0.2 }} />
                                <YAxis tick={{ fill: '#00f0ff', fontSize: 10, opacity: 0.5 }} axisLine={{ stroke: '#00f0ff', strokeOpacity: 0.2 }} />
                                <Tooltip content={<CustomTooltip />} />
                                <Bar dataKey="users" fill="#00f0ff" opacity={0.6} radius={[2, 2, 0, 0]} name="Пользователи" />
                            </BarChart>
                        </ResponsiveContainer>
                    </div>
                </div>
            </div>

            {/* Recent Activity */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-5">
                    <h3 className="text-xs font-bold tracking-wider text-[#00ff41] mb-4">НОВЫЕ ПОЛЬЗОВАТЕЛИ</h3>
                    <div className="space-y-1">
                        {stats.recent_users?.length > 0 ? (
                            stats.recent_users.map((u, i) => (
                                <div key={u.id} className="flex items-center justify-between py-2 border-b border-[#00ff41]/5 group hover:bg-[#00ff41]/5 px-2 -mx-2 transition-colors">
                                    <div className="flex items-center space-x-3">
                                        <div className="w-6 h-6 border border-[#00ff41]/20 flex items-center justify-center text-[10px] text-[#00ff41]">
                                            {u.name?.[0] || '?'}
                                        </div>
                                        <div>
                                            <div className="text-xs font-bold text-[#c0c0c0]">{u.name}</div>
                                            <div className="text-[10px] text-[#00ff41]/40">{u.email}</div>
                                        </div>
                                    </div>
                                    <div className="text-[10px] text-[#00ff41]/30">
                                        {new Date(u.created_at).toLocaleDateString('ru-RU')}
                                    </div>
                                </div>
                            ))
                        ) : (
                            <div className="text-xs text-[#00ff41]/30 py-4 text-center">Нет данных</div>
                        )}
                    </div>
                </div>

                <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-5">
                    <h3 className="text-xs font-bold tracking-wider text-[#ff0080] mb-4">ПОСЛЕДНИЕ ТРАНЗАКЦИИ</h3>
                    <div className="space-y-1">
                        {stats.recent_payments?.length > 0 ? (
                            stats.recent_payments.map((p, i) => (
                                <div key={p.id} className="flex items-center justify-between py-2 border-b border-[#00ff41]/5 group hover:bg-[#00ff41]/5 px-2 -mx-2 transition-colors">
                                    <div className="flex items-center space-x-3">
                                        <div className="text-xs text-[#c0c0c0] font-bold">{p.user?.name || 'N/A'}</div>
                                    </div>
                                    <div className="flex items-center space-x-3">
                                        <span className="text-xs font-bold" style={{ color: '#ff0080', textShadow: '0 0 10px rgba(255,0,128,0.3)' }}>
                                            {Number(p.amount || 0).toLocaleString()} ₽
                                        </span>
                                        <span className="text-[10px] text-[#00ff41]/30">{new Date(p.created_at).toLocaleDateString('ru-RU')}</span>
                                    </div>
                                </div>
                            ))
                        ) : (
                            <div className="text-xs text-[#00ff41]/30 py-4 text-center">Нет данных</div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}
