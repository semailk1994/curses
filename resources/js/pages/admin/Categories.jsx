import React, { useEffect, useState } from 'react';
import api from '../../utils/api';

export default function AdminCategories() {
    const [categories, setCategories] = useState([]);
    const [loading, setLoading] = useState(true);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ name: '', slug: '', description: '', icon: '', color: '#00ff41', sort_order: 0, is_active: true });
    const [showForm, setShowForm] = useState(false);

    const fetchCategories = async () => {
        try {
            const { data } = await api.get('/categories');
            setCategories(Array.isArray(data) ? data : data.data || []);
        } catch (err) {
            console.error('Failed to fetch categories:', err);
        }
        setLoading(false);
    };

    useEffect(() => { fetchCategories(); }, []);

    const handleEdit = (cat) => {
        setForm({
            name: cat.name || '',
            slug: cat.slug || '',
            description: cat.description || '',
            icon: cat.icon || '',
            color: cat.color || '#00ff41',
            sort_order: cat.sort_order || 0,
            is_active: cat.is_active ?? true,
        });
        setEditing(cat.id);
        setShowForm(true);
    };

    const handleNew = () => {
        setForm({ name: '', slug: '', description: '', icon: '', color: '#00ff41', sort_order: 0, is_active: true });
        setEditing(null);
        setShowForm(true);
    };

    const handleSave = async (e) => {
        e.preventDefault();
        try {
            if (editing) {
                await api.put(`/admin/categories/${editing}`, form);
            } else {
                await api.post('/admin/categories', form);
            }
            setShowForm(false);
            setEditing(null);
            fetchCategories();
        } catch (err) {
            console.error('Save failed:', err);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('Деактивировать категорию?')) return;
        try {
            await api.delete(`/admin/categories/${id}`);
            fetchCategories();
        } catch (err) {
            console.error('Delete failed:', err);
        }
    };

    const colors = ['#00ff41', '#00f0ff', '#bf00ff', '#ff0080', '#ffaa00', '#ff0040', '#00cc66', '#ff6600'];

    return (
        <div className="space-y-5">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-[#00ff41] tracking-wider" style={{ textShadow: '0 0 20px rgba(0,255,65,0.3)' }}>
                        КАТЕГОРИИ
                    </h1>
                    <p className="text-xs text-[#00ff41]/40 tracking-wider mt-1">УПРАВЛЕНИЕ КАТЕГОРИЯМИ КУРСОВ</p>
                </div>
                <button onClick={handleNew} className="px-4 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all"
                    style={{ boxShadow: '0 0 10px rgba(0,255,65,0.2)' }}>
                    + НОВАЯ КАТЕГОРИЯ
                </button>
            </div>

            {/* Form modal */}
            {showForm && (
                <div className="fixed inset-0 bg-black/70 flex items-start justify-center z-50 overflow-y-auto py-10">
                    <div className="border border-[#00ff41]/30 bg-[#0a0a0a] w-full max-w-lg mx-4">
                        <div className="border-b border-[#00ff41]/20 px-5 py-3 flex items-center justify-between">
                            <h2 className="text-sm font-bold text-[#00ff41] tracking-wider">{editing ? 'РЕДАКТИРОВАТЬ' : 'НОВАЯ КАТЕГОРИЯ'}</h2>
                            <button onClick={() => setShowForm(false)} className="text-[#ff0040] text-xs tracking-wider font-bold">✕ ЗАКРЫТЬ</button>
                        </div>
                        <form onSubmit={handleSave} className="p-5 space-y-3">
                            <div>
                                <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">НАЗВАНИЕ</label>
                                <input type="text" value={form.name}
                                    onChange={(e) => setForm(f => ({ ...f, name: e.target.value }))}
                                    className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41]" required />
                            </div>
                            <div>
                                <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">SLUG</label>
                                <input type="text" value={form.slug}
                                    onChange={(e) => setForm(f => ({ ...f, slug: e.target.value }))}
                                    className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#00ff41]/60 outline-none focus:border-[#00ff41] font-mono" required />
                            </div>
                            <div>
                                <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ОПИСАНИЕ</label>
                                <input type="text" value={form.description}
                                    onChange={(e) => setForm(f => ({ ...f, description: e.target.value }))}
                                    className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41]" />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ИКОНКА</label>
                                    <input type="text" value={form.icon}
                                        onChange={(e) => setForm(f => ({ ...f, icon: e.target.value }))}
                                        className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41]" />
                                </div>
                                <div>
                                    <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ЦВЕТ</label>
                                    <div className="flex space-x-2">
                                        {colors.map(c => (
                                            <button key={c} type="button" onClick={() => setForm(f => ({ ...f, color: c }))}
                                                className={`w-7 h-7 border transition-all ${form.color === c ? 'border-white scale-110' : 'border-transparent'}`}
                                                style={{ backgroundColor: c }} />
                                        ))}
                                    </div>
                                </div>
                            </div>
                            <div className="flex justify-end space-x-3 pt-3 border-t border-[#00ff41]/10">
                                <button type="button" onClick={() => setShowForm(false)}
                                    className="px-4 py-2 text-xs tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] transition-all">ОТМЕНА</button>
                                <button type="submit"
                                    className="px-6 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all"
                                    style={{ boxShadow: '0 0 10px rgba(0,255,65,0.2)' }}>
                                    {editing ? 'СОХРАНИТЬ' : 'СОЗДАТЬ'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* Categories list */}
            <div className="border border-[#00ff41]/20 bg-[#050505]/80 overflow-hidden">
                {loading ? (
                    <div className="flex items-center justify-center h-32">
                        <div className="w-8 h-8 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin" />
                    </div>
                ) : categories.length === 0 ? (
                    <div className="text-center py-12">
                        <div className="text-[#00ff41]/20 text-4xl mb-4">◈</div>
                        <div className="text-xs text-[#00ff41]/40 tracking-wider">НЕТ КАТЕГОРИЙ</div>
                    </div>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-xs">
                            <thead>
                                <tr className="border-b border-[#00ff41]/20">
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">НАЗВАНИЕ</th>
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">SLUG</th>
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">ОПИСАНИЕ</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">АКТИВНА</th>
                                    <th className="text-right py-3 px-4 text-[#00ff41] font-bold tracking-wider">ДЕЙСТВИЯ</th>
                                </tr>
                            </thead>
                            <tbody>
                                {categories.map((cat) => (
                                    <tr key={cat.id} className="border-b border-[#00ff41]/5 hover:bg-[#00ff41]/[0.02] transition-colors group">
                                        <td className="py-3 px-4">
                                            <div className="flex items-center space-x-2">
                                                <span className="w-3 h-3 rounded-full" style={{ backgroundColor: cat.color || '#00ff41' }} />
                                                <span className="text-[#c0c0c0] font-bold">{cat.name}</span>
                                            </div>
                                        </td>
                                        <td className="py-3 px-4 font-mono text-[#00ff41]/40 text-[10px]">{cat.slug}</td>
                                        <td className="py-3 px-4 text-[#00ff41]/50">{cat.description || '—'}</td>
                                        <td className="py-3 px-4 text-center">
                                            <div className={`w-2 h-2 rounded-full mx-auto ${cat.is_active ? 'bg-[#00ff41] shadow-[0_0_6px_rgba(0,255,65,0.5)]' : 'bg-[#ff0040] shadow-[0_0_6px_rgba(255,0,64,0.5)]'}`} />
                                        </td>
                                        <td className="py-3 px-4">
                                            <div className="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button onClick={() => handleEdit(cat)} className="px-2 py-1 text-[10px] tracking-widest font-bold border border-[#00f0ff]/30 text-[#00f0ff]/70 hover:border-[#00f0ff] hover:text-[#00f0ff] transition-all">EDIT</button>
                                                <button onClick={() => handleDelete(cat.id)} className="px-2 py-1 text-[10px] tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] hover:text-[#ff0040] transition-all">DEL</button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </div>
    );
}
