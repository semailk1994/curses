import React, { useEffect, useState } from 'react';
import api from '../../utils/api';

export default function AdminCourses() {
    const [courses, setCourses] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get('/courses?per_page=50').then(({ data }) => {
            setCourses(data.data || data);
            setLoading(false);
        });
    }, []);

    const handlePublish = async (id) => {
        await api.post(`/admin/courses/${id}/publish`);
        setCourses(prev => prev.map(c => c.id === id ? { ...c, status: 'published' } : c));
    };

    if (loading) return <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>;

    return (
        <div>
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Kurslar</h1>
            <div className="card overflow-x-auto">
                <table className="w-full text-sm">
                    <thead>
                        <tr className="border-b dark:border-gray-700">
                            <th className="text-left py-3 px-2">Başlıq</th>
                            <th className="text-left py-3 px-2">Səviyyə</th>
                            <th className="text-left py-3 px-2">Status</th>
                            <th className="text-left py-3 px-2">Qiymət</th>
                            <th className="text-right py-3 px-2">Əməliyyat</th>
                        </tr>
                    </thead>
                    <tbody>
                        {courses.map((c) => (
                            <tr key={c.id} className="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td className="py-3 px-2 font-medium">{c.title}</td>
                                <td className="py-3 px-2">
                                    <span className="badge-primary">{c.level}</span>
                                </td>
                                <td className="py-3 px-2">
                                    <span className={`badge ${c.status === 'published' ? 'badge-success' : 'badge-warning'}`}>{c.status}</span>
                                </td>
                                <td className="py-3 px-2">{c.price > 0 ? `${c.price} AZN` : 'Pulsuz'}</td>
                                <td className="py-3 px-2 text-right">
                                    {c.status !== 'published' && (
                                        <button onClick={() => handlePublish(c.id)} className="text-indigo-600 hover:underline text-xs">Yayımla</button>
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
