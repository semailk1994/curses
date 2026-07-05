import React, { useEffect, useState, useCallback } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import api from '../../utils/api';

const statusColors = {
    draft: '#ffaa00',
    published: '#00ff41',
    archived: '#ff0040',
};

const levelLabels = {
    beginner: 'Начальный',
    intermediate: 'Средний',
    advanced: 'Продвинутый',
    expert: 'Эксперт',
};

export default function AdminCourses() {
    const navigate = useNavigate();
    const [courses, setCourses] = useState([]);
    const [loading, setLoading] = useState(true);
    const [pagination, setPagination] = useState(null);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [levelFilter, setLevelFilter] = useState('');
    const [page, setPage] = useState(1);
    const [deleteConfirm, setDeleteConfirm] = useState(null);

    const fetchCourses = useCallback(async () => {
        setLoading(true);
        try {
            const params = { page, per_page: 20 };
            if (search) params.search = search;
            if (statusFilter) params.status = statusFilter;
            if (levelFilter) params.level = levelFilter;

            const { data } = await api.get('/admin/courses', { params });
            setCourses(data.data || []);
            setPagination({
                current: data.current_page,
                total: data.last_page,
                from: data.from,
                to: data.to,
                total_count: data.total,
            });
        } catch (err) {
            console.error('Failed to fetch courses:', err);
        }
        setLoading(false);
    }, [page, search, statusFilter, levelFilter]);

    useEffect(() => { fetchCourses(); }, [fetchCourses]);

    const handlePublish = async (id) => {
        await api.post(`/admin/courses/${id}/publish`);
        setCourses(prev => prev.map(c => c.id === id ? { ...c, status: 'published' } : c));
    };

    const handleClone = async (id) => {
        const { data } = await api.post(`/admin/courses/${id}/clone`);
        fetchCourses();
    };

    const handleDelete = async (id) => {
        await api.delete(`/admin/courses/${id}`);
        setDeleteConfirm(null);
        fetchCourses();
    };

    const handleSearch = (e) => {
        e.preventDefault();
        setPage(1);
        fetchCourses();
    };

    const StatBadge = ({ online }) => (
        <div className={`w-1.5 h-1.5 rounded-full ${online ? 'bg-[#00ff41] shadow-[0_0_6px_rgba(0,255,65,0.5)]' : 'bg-[#ff0040] shadow-[0_0_6px_rgba(255,0,64,0.5)]'}`} />
    );

    return (
        <div className="space-y-5">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-[#00ff41] tracking-wider" style={{ textShadow: '0 0 20px rgba(0,255,65,0.3)' }}>
                        КУРСЫ
                    </h1>
                    <p className="text-xs text-[#00ff41]/40 tracking-wider mt-1">
                        {pagination ? `ВСЕГО: ${pagination.total_count} КУРСОВ` : 'УПРАВЛЕНИЕ КУРСАМИ'}
                    </p>
                </div>
                <Link
                    to="/admin/courses/create"
                    className="px-4 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all no-underline"
                    style={{ boxShadow: '0 0 10px rgba(0,255,65,0.2)' }}
                >
                    + НОВЫЙ КУРС
                </Link>
            </div>

            {/* Filters */}
            <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                <form onSubmit={handleSearch} className="flex flex-wrap gap-3">
                    <div className="flex-1 min-w-[200px]">
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="ПОИСК ПО НАЗВАНИЮ..."
                            className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors placeholder:text-[#00ff41]/20 tracking-wider"
                        />
                    </div>
                    <select
                        value={statusFilter}
                        onChange={(e) => { setStatusFilter(e.target.value); setPage(1); }}
                        className="bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#00ff41]/60 outline-none focus:border-[#00ff41] transition-colors tracking-wider"
                    >
                        <option value="">ВСЕ СТАТУСЫ</option>
                        <option value="published">Опубликован</option>
                        <option value="draft">Черновик</option>
                        <option value="archived">Архив</option>
                    </select>
                    <select
                        value={levelFilter}
                        onChange={(e) => { setLevelFilter(e.target.value); setPage(1); }}
                        className="bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#00ff41]/60 outline-none focus:border-[#00ff41] transition-colors tracking-wider"
                    >
                        <option value="">ВСЕ УРОВНИ</option>
                        <option value="beginner">Начальный</option>
                        <option value="intermediate">Средний</option>
                        <option value="advanced">Продвинутый</option>
                        <option value="expert">Эксперт</option>
                    </select>
                    <button type="submit" className="px-4 py-2 text-xs tracking-widest font-bold border border-[#00ff41]/30 text-[#00ff41]/70 hover:border-[#00ff41] hover:text-[#00ff41] transition-all bg-transparent">
                        ПОИСК
                    </button>
                </form>
            </div>

            {/* Courses Table */}
            <div className="border border-[#00ff41]/20 bg-[#050505]/80 overflow-hidden">
                {loading ? (
                    <div className="flex items-center justify-center h-48">
                        <div className="w-8 h-8 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin" />
                    </div>
                ) : courses.length === 0 ? (
                    <div className="text-center py-12">
                        <div className="text-[#00ff41]/20 text-4xl mb-4">◈</div>
                        <div className="text-xs text-[#00ff41]/40 tracking-wider">КУРСЫ НЕ НАЙДЕНЫ</div>
                    </div>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-xs">
                            <thead>
                                <tr className="border-b border-[#00ff41]/20">
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">НАЗВАНИЕ</th>
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">КАТЕГОРИЯ</th>
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">УРОВЕНЬ</th>
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">СТАТУС</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">УРОКИ</th>
                                    <th className="text-right py-3 px-4 text-[#00ff41] font-bold tracking-wider">ДЕЙСТВИЯ</th>
                                </tr>
                            </thead>
                            <tbody>
                                {courses.map((course) => (
                                    <tr key={course.id} className="border-b border-[#00ff41]/5 hover:bg-[#00ff41]/[0.02] transition-colors group">
                                        <td className="py-3 px-4">
                                            <div className="flex items-center space-x-3">
                                                {course.featured_image ? (
                                                    <img src={course.featured_image} alt="" className="w-10 h-7 object-cover border border-[#00ff41]/20" />
                                                ) : (
                                                    <div className="w-10 h-7 border border-[#00ff41]/20 flex items-center justify-center text-[#00ff41]/30 text-xs">◈</div>
                                                )}
                                                <div>
                                                    <Link to={`/admin/courses/${course.id}`} className="text-[#c0c0c0] font-bold hover:text-[#00ff41] transition-colors no-underline">
                                                        {course.title}
                                                    </Link>
                                                    <div className="text-[10px] text-[#00ff41]/30 mt-0.5 flex items-center space-x-2">
                                                        <span>{course.instructor?.name || 'N/A'}</span>
                                                        <span>·</span>
                                                        <span className="uppercase">{course.language || 'ru'}</span>
                                                        <span>·</span>
                                                        <span>{course.price > 0 ? `${course.price} ₽` : 'Бесплатно'}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="py-3 px-4">
                                            {course.category ? (
                                                <span className="text-[#00ff41]/60">{course.category.name}</span>
                                            ) : (
                                                <span className="text-[#00ff41]/20">—</span>
                                            )}
                                        </td>
                                        <td className="py-3 px-4">
                                            <span className="text-[10px] tracking-wider text-[#00ff41]/50 border border-[#00ff41]/20 px-2 py-0.5">
                                                {levelLabels[course.level] || course.level}
                                            </span>
                                        </td>
                                        <td className="py-3 px-4">
                                            <div className="flex items-center space-x-2">
                                                <StatBadge online={course.status === 'published'} />
                                                <span className="text-xs tracking-wider" style={{ color: statusColors[course.status] || '#c0c0c0' }}>
                                                    {course.status === 'published' ? 'Опубликован' : course.status === 'draft' ? 'Черновик' : 'Архив'}
                                                </span>
                                            </div>
                                        </td>
                                        <td className="py-3 px-4 text-center text-[#00ff41]/60">{course.lessons_count || 0}</td>
                                        <td className="py-3 px-4">
                                            <div className="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <Link
                                                    to={`/admin/courses/${course.id}`}
                                                    className="px-2 py-1 text-[10px] tracking-widest font-bold border border-[#00f0ff]/30 text-[#00f0ff]/70 hover:border-[#00f0ff] hover:text-[#00f0ff] transition-all no-underline"
                                                >
                                                    EDIT
                                                </Link>
                                                {course.status !== 'published' && (
                                                    <button
                                                        onClick={() => handlePublish(course.id)}
                                                        className="px-2 py-1 text-[10px] tracking-widest font-bold border border-[#00ff41]/30 text-[#00ff41]/70 hover:border-[#00ff41] hover:text-[#00ff41] transition-all"
                                                    >
                                                        PUB
                                                    </button>
                                                )}
                                                <button
                                                    onClick={() => handleClone(course.id)}
                                                    className="px-2 py-1 text-[10px] tracking-widest font-bold border border-[#00ff41]/30 text-[#00ff41]/70 hover:border-[#00ff41] hover:text-[#00ff41] transition-all"
                                                    title="Клонировать"
                                                >
                                                    CLN
                                                </button>
                                                <button
                                                    onClick={() => setDeleteConfirm(course.id)}
                                                    className="px-2 py-1 text-[10px] tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] hover:text-[#ff0040] transition-all"
                                                >
                                                    DEL
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>

            {/* Pagination */}
            {pagination && pagination.total > 1 && (
                <div className="flex items-center justify-between border border-[#00ff41]/20 bg-[#050505]/80 p-3">
                    <div className="text-[10px] text-[#00ff41]/40 tracking-wider">
                        {pagination.from}–{pagination.to} из {pagination.total_count}
                    </div>
                    <div className="flex space-x-2">
                        {Array.from({ length: pagination.total }, (_, i) => i + 1).map((p) => (
                            <button
                                key={p}
                                onClick={() => setPage(p)}
                                className={`w-7 h-7 text-xs font-bold border transition-all ${
                                    page === p
                                        ? 'border-[#00ff41] text-[#00ff41] bg-[#00ff41]/10'
                                        : 'border-[#00ff41]/20 text-[#00ff41]/40 hover:border-[#00ff41]/50'
                                }`}
                            >
                                {p}
                            </button>
                        ))}
                    </div>
                </div>
            )}

            {/* Delete Confirmation */}
            {deleteConfirm && (
                <div className="fixed inset-0 bg-black/70 flex items-center justify-center z-50">
                    <div className="border border-[#ff0040]/30 bg-[#0a0a0a] p-6 max-w-sm w-full mx-4">
                        <div className="text-[#ff0040] text-lg text-center mb-2">⚠</div>
                        <h3 className="text-sm font-bold text-[#ff0040] text-center tracking-wider mb-2">УДАЛИТЬ КУРС?</h3>
                        <p className="text-xs text-[#c0c0c0]/60 text-center mb-6">Это действие нельзя отменить. Все уроки и данные курса будут удалены.</p>
                        <div className="flex space-x-3">
                            <button
                                onClick={() => setDeleteConfirm(null)}
                                className="flex-1 py-2 text-xs tracking-widest font-bold border border-[#00ff41]/30 text-[#00ff41]/70 hover:border-[#00ff41] transition-all"
                            >
                                ОТМЕНА
                            </button>
                            <button
                                onClick={() => handleDelete(deleteConfirm)}
                                className="flex-1 py-2 text-xs tracking-widest font-bold border border-[#ff0040] text-[#ff0040] hover:bg-[#ff0040]/10 transition-all"
                            >
                                УДАЛИТЬ
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
