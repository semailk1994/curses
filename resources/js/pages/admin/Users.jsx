import React, { useEffect, useState } from 'react';
import api from '../../utils/api';

export default function AdminUsers() {
    const [users, setUsers] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get('/admin/users').then(({ data }) => {
            setUsers(data.data || data);
            setLoading(false);
        });
    }, []);

    const handleBan = async (id) => {
        await api.post(`/admin/users/${id}/ban`);
        setUsers(prev => prev.map(u => u.id === id ? { ...u, status: 'banned' } : u));
    };

    const handleUnban = async (id) => {
        await api.post(`/admin/users/${id}/unban`);
        setUsers(prev => prev.map(u => u.id === id ? { ...u, status: 'active' } : u));
    };

    if (loading) return <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>;

    return (
        <div>
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">İstifadəçilər</h1>
            <div className="card overflow-x-auto">
                <table className="w-full text-sm">
                    <thead>
                        <tr className="border-b dark:border-gray-700">
                            <th className="text-left py-3 px-2">Ad</th>
                            <th className="text-left py-3 px-2">Email</th>
                            <th className="text-left py-3 px-2">Rol</th>
                            <th className="text-left py-3 px-2">Status</th>
                            <th className="text-right py-3 px-2">Əməliyyat</th>
                        </tr>
                    </thead>
                    <tbody>
                        {users.map((u) => (
                            <tr key={u.id} className="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td className="py-3 px-2 font-medium">{u.name}</td>
                                <td className="py-3 px-2 text-gray-500">{u.email}</td>
                                <td className="py-3 px-2">
                                    <span className={`badge ${u.role === 'admin' ? 'badge-primary' : u.role === 'instructor' ? 'badge-warning' : 'badge-success'}`}>{u.role}</span>
                                </td>
                                <td className="py-3 px-2">
                                    <span className={`badge ${u.status === 'active' ? 'badge-success' : u.status === 'banned' ? 'bg-red-100 text-red-800' : 'badge-warning'}`}>{u.status}</span>
                                </td>
                                <td className="py-3 px-2 text-right">
                                    {u.status === 'banned' ? (
                                        <button onClick={() => handleUnban(u.id)} className="text-emerald-600 hover:underline text-xs">Aktiv et</button>
                                    ) : (
                                        <button onClick={() => handleBan(u.id)} className="text-red-600 hover:underline text-xs">Banla</button>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
