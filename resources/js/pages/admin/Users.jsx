import React, { useEffect, useState } from 'react';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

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

    if (loading) return <div className="w-12 h-12 border-2 border-matrix-green/30 border-t-matrix-green rounded-full animate-spin mx-auto mt-20"></div>;

    return (
        <div>
            <h1 className="text-2xl font-bold text-matrix-green mb-6">
                <GlitchText>İSTİFADƏÇİLƏR</GlitchText>
            </h1>
            <div className="card-matrix overflow-x-auto">
                <table className="w-full text-sm">
                    <thead>
                        <tr className="border-b border-matrix-green/20">
                            <th className="text-left py-3 px-2 text-matrix-green font-bold tracking-wider">AD</th>
                            <th className="text-left py-3 px-2 text-matrix-green font-bold tracking-wider">EMAIL</th>
                            <th className="text-left py-3 px-2 text-matrix-green font-bold tracking-wider">ROL</th>
                            <th className="text-left py-3 px-2 text-matrix-green font-bold tracking-wider">STATUS</th>
                            <th className="text-right py-3 px-2 text-matrix-green font-bold tracking-wider">ƏMƏLİYYAT</th>
                        </tr>
                    </thead>
                    <tbody>
                        {users.map((u) => (
                            <tr key={u.id} className="border-b border-matrix-green/10 hover:bg-matrix-green/5">
                                <td className="py-3 px-2 font-bold text-matrix-green">{u.name}</td>
                                <td className="py-3 px-2 text-matrix-green/60">{u.email}</td>
                                <td className="py-3 px-2">
                                    <span className="badge-matrix">{u.role}</span>
                                </td>
                                <td className="py-3 px-2">
                                    <span className={`badge-matrix ${u.status === 'banned' ? 'border-error text-error' : ''}`}>{u.status}</span>
                                </td>
                                <td className="py-3 px-2 text-right">
                                    {u.status === 'banned' ? (
                                        <button onClick={() => handleUnban(u.id)} className="text-matrix-green hover:neon-glow text-xs font-bold">AKTİV ET</button>
                                    ) : (
                                        <button onClick={() => handleBan(u.id)} className="text-error hover:opacity-80 text-xs font-bold">BANLA</button>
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
