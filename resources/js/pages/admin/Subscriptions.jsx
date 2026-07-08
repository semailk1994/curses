import React, { useEffect, useState } from 'react';
import api from '../../utils/api';
import { useTheme } from '../../context/ThemeContext';

export default function AdminSubscriptions() {
    const { isMatrix } = useTheme();
    const [subscriptions, setSubscriptions] = useState([]);
    const [plans, setPlans] = useState([]);
    const [loading, setLoading] = useState(true);
    const [tab, setTab] = useState('subscriptions');
    const [editingPlan, setEditingPlan] = useState(null);
    const [planForm, setPlanForm] = useState({
        name: '', slug: '', description: '', price: '', price_annual: '',
        currency: 'AZN', features: '', max_courses: '', max_projects: '',
        priority_support: false, certificate_access: false, sort_order: 0,
    });
    const [saving, setSaving] = useState(false);
    const [message, setMessage] = useState(null);

    useEffect(() => {
        loadData();
    }, []);

    const loadData = () => {
        setLoading(true);
        Promise.all([
            api.get('/admin/subscriptions'),
            api.get('/subscriptions/plans'),
        ]).then(([subsRes, plansRes]) => {
            setSubscriptions(subsRes.data.data || []);
            setPlans(plansRes.data);
        }).catch(() => {}).finally(() => setLoading(false));
    };

    const handleSavePlan = async () => {
        setSaving(true);
        try {
            const payload = {
                ...planForm,
                price: Number(planForm.price) || 0,
                price_annual: planForm.price_annual ? Number(planForm.price_annual) : null,
                max_courses: planForm.max_courses !== '' ? Number(planForm.max_courses) : null,
                max_projects: planForm.max_projects !== '' ? Number(planForm.max_projects) : null,
                features: planForm.features.split('\n').filter(f => f.trim()),
            };

            if (editingPlan) {
                await api.put(`/admin/subscriptions/plans/${editingPlan.id}`, payload);
                setMessage({ type: 'success', text: 'Plan yenilendi' });
            } else {
                await api.post('/admin/subscriptions/plans', payload);
                setMessage({ type: 'success', text: 'Yeni plan yaradildi' });
            }
            setEditingPlan(null);
            resetForm();
            loadData();
        } catch (err) {
            setMessage({ type: 'error', text: err.response?.data?.message || 'Xeta' });
        } finally {
            setSaving(false);
        }
    };

    const handleEditPlan = (plan) => {
        setEditingPlan(plan);
        setPlanForm({
            name: plan.name,
            slug: plan.slug,
            description: plan.description || '',
            price: plan.price,
            price_annual: plan.price_annual || '',
            currency: plan.currency || 'AZN',
            features: Array.isArray(plan.features) ? plan.features.join('\n') : (typeof plan.features === 'string' ? JSON.parse(plan.features).join('\n') : ''),
            max_courses: plan.max_courses ?? '',
            max_projects: plan.max_projects ?? '',
            priority_support: plan.priority_support,
            certificate_access: plan.certificate_access,
            sort_order: plan.sort_order || 0,
        });
        setTab('plans');
    };

    const handleDeactivatePlan = async (id) => {
        if (!confirm('Plan deaktiv edilecek. Eminsiniz?')) return;
        try {
            await api.delete(`/admin/subscriptions/plans/${id}`);
            setMessage({ type: 'success', text: 'Plan deaktiv edildi' });
            loadData();
        } catch (err) {
            setMessage({ type: 'error', text: 'Xeta' });
        }
    };

    const resetForm = () => {
        setPlanForm({
            name: '', slug: '', description: '', price: '', price_annual: '',
            currency: 'AZN', features: '', max_courses: '', max_projects: '',
            priority_support: false, certificate_access: false, sort_order: 0,
        });
    };

    const statusColors = {
        active: isMatrix ? 'text-[#00ff41] border-[#00ff41]/30' : 'text-emerald-600 border-emerald-200',
        canceled: isMatrix ? 'text-[#ffaa00] border-[#ffaa00]/30' : 'text-amber-600 border-amber-200',
        expired: isMatrix ? 'text-[#ff0040] border-[#ff0040]/30' : 'text-red-600 border-red-200',
    };

    if (loading) {
        return (
            <div className="flex items-center justify-center h-64">
                <div className={`w-8 h-8 border ${isMatrix ? 'border-[#00ff41]/30 border-t-[#00ff41]' : 'border-gray-300 border-t-indigo-600'} animate-spin`} />
            </div>
        );
    }

    return (
        <div className="space-y-5">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className={`text-2xl font-bold ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'} tracking-wider`}>
                        ABUNELIKLER
                    </h1>
                    <p className={`text-xs ${isMatrix ? 'text-[#00ff41]/40' : 'text-gray-500'} tracking-wider mt-1`}>
                        PLANLAR VE ABUNELIKLERI IDARE EDIN
                    </p>
                </div>
            </div>

            {/* Message */}
            {message && (
                <div className={`p-3 text-xs border ${
                    message.type === 'success'
                        ? isMatrix ? 'border-[#00ff41]/30 bg-[#00ff41]/5 text-[#00ff41]' : 'border-emerald-200 bg-emerald-50 text-emerald-700'
                        : isMatrix ? 'border-[#ff0040]/30 bg-[#ff0040]/5 text-[#ff0040]' : 'border-red-200 bg-red-50 text-red-700'
                }`}>
                    <div className="flex items-center justify-between">
                        <span>{message.text}</span>
                        <button onClick={() => setMessage(null)} className="opacity-50 hover:opacity-100">X</button>
                    </div>
                </div>
            )}

            {/* Tabs */}
            <div className={`flex border ${isMatrix ? 'border-[#00ff41]/20' : 'border-gray-200'} divide-x ${isMatrix ? 'divide-[#00ff41]/20' : 'divide-gray-200'}`}>
                {[
                    { key: 'subscriptions', label: 'ABUNELIKLER', count: subscriptions.length },
                    { key: 'plans', label: 'PLANLAR', count: plans.length },
                ].map((t) => (
                    <button
                        key={t.key}
                        onClick={() => { setTab(t.key); setEditingPlan(null); resetForm(); }}
                        className={`flex-1 px-4 py-2.5 text-xs font-bold tracking-widest transition-all ${
                            tab === t.key
                                ? isMatrix ? 'bg-[#00ff41]/10 text-[#00ff41]' : 'bg-indigo-50 text-indigo-600'
                                : isMatrix ? 'text-[#00ff41]/40 hover:text-[#00ff41]/70' : 'text-gray-500 hover:text-gray-700'
                        }`}
                    >
                        {t.label} ({t.count})
                    </button>
                ))}
            </div>

            {/* Subscriptions Tab */}
            {tab === 'subscriptions' && (
                <div className={`border ${isMatrix ? 'border-[#00ff41]/20 bg-[#050505]/80' : 'border-gray-200 bg-white'} overflow-hidden`}>
                    {subscriptions.length === 0 ? (
                        <div className={`text-center py-12 text-xs ${isMatrix ? 'text-[#00ff41]/30' : 'text-gray-400'}`}>
                            Abunelik yoxdur
                        </div>
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-xs">
                                <thead>
                                    <tr className={`border-b ${isMatrix ? 'border-[#00ff41]/20' : 'border-gray-200'}`}>
                                        <th className={`text-left py-3 px-4 ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'} font-bold tracking-wider`}>ISTIFADƏCHI</th>
                                        <th className={`text-left py-3 px-4 ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'} font-bold tracking-wider`}>PLAN</th>
                                        <th className={`text-left py-3 px-4 ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'} font-bold tracking-wider`}>STATUS</th>
                                        <th className={`text-left py-3 px-4 ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'} font-bold tracking-wider`}>BASLAMA</th>
                                        <th className={`text-left py-3 px-4 ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'} font-bold tracking-wider`}>BITME</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {subscriptions.map((sub) => {
                                        const isExpired = sub.expires_at && new Date(sub.expires_at) < new Date();
                                        const displayStatus = isExpired && sub.status === 'active' ? 'expired' : sub.status;
                                        return (
                                            <tr key={sub.id} className={`border-b ${isMatrix ? 'border-[#00ff41]/5' : 'border-gray-100'} ${isMatrix ? 'hover:bg-[#00ff41]/[0.02]' : 'hover:bg-gray-50'} transition-colors`}>
                                                <td className="py-3 px-4">
                                                    <div className={`font-bold ${isMatrix ? 'text-[#c0c0c0]' : 'text-gray-900'}`}>{sub.user?.name || 'N/A'}</div>
                                                    <div className={`text-[10px] ${isMatrix ? 'text-[#00ff41]/30' : 'text-gray-400'}`}>{sub.user?.email}</div>
                                                </td>
                                                <td className={`py-3 px-4 ${isMatrix ? 'text-[#00ff41]/70' : 'text-gray-600'}`}>{sub.plan?.name || 'N/A'}</td>
                                                <td className="py-3 px-4">
                                                    <span className={`px-2 py-0.5 text-[10px] font-bold tracking-widest border ${statusColors[displayStatus] || statusColors.expired}`}>
                                                        {displayStatus === 'active' ? 'AKTIV' : displayStatus === 'canceled' ? 'LEGV' : 'BITIB'}
                                                    </span>
                                                </td>
                                                <td className={`py-3 px-4 ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>
                                                    {new Date(sub.started_at).toLocaleDateString('az-AZ')}
                                                </td>
                                                <td className={`py-3 px-4 ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>
                                                    {sub.expires_at ? new Date(sub.expires_at).toLocaleDateString('az-AZ') : '-'}
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            )}

            {/* Plans Tab */}
            {tab === 'plans' && (
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    {/* Plan List */}
                    <div className="space-y-3">
                        <div className="flex items-center justify-between mb-2">
                            <h3 className={`text-xs font-bold tracking-widest ${isMatrix ? 'text-[#00ff41]/60' : 'text-gray-500'}`}>MÖVCUD PLANLAR</h3>
                            {!editingPlan && (
                                <button
                                    onClick={() => { setEditingPlan(null); resetForm(); }}
                                    className={`text-[10px] font-bold tracking-widest px-3 py-1.5 border ${isMatrix ? 'border-[#00ff41]/30 text-[#00ff41]/70 hover:border-[#00ff41]' : 'border-gray-300 text-gray-600 hover:border-gray-400'} transition-all`}
                                >
                                    + YENI
                                </button>
                            )}
                        </div>
                        {plans.map((plan) => (
                            <div key={plan.id} className={`border ${isMatrix ? 'border-[#00ff41]/20 bg-[#050505]/80' : 'border-gray-200 bg-white'} p-4 ${editingPlan?.id === plan.id ? isMatrix ? 'border-[#00ff41]' : 'border-indigo-500' : ''}`}>
                                <div className="flex items-center justify-between mb-2">
                                    <div className="flex items-center gap-2">
                                        <span className={`font-bold ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'}`}>{plan.name}</span>
                                        {plan.is_active ? (
                                            <span className={`text-[9px] px-1.5 py-0.5 border ${isMatrix ? 'border-[#00ff41]/30 text-[#00ff41]' : 'border-emerald-200 text-emerald-600'}`}>AKTIV</span>
                                        ) : (
                                            <span className={`text-[9px] px-1.5 py-0.5 border ${isMatrix ? 'border-[#ff0040]/30 text-[#ff0040]' : 'border-red-200 text-red-500'}`}>DEAKTIV</span>
                                        )}
                                    </div>
                                    <div className="flex gap-2">
                                        <button onClick={() => handleEditPlan(plan)} className={`text-[10px] font-bold ${isMatrix ? 'text-[#00f0ff]' : 'text-indigo-600'}`}>EDIT</button>
                                        <button onClick={() => handleDeactivatePlan(plan.id)} className={`text-[10px] font-bold ${isMatrix ? 'text-[#ff0040]' : 'text-red-500'}`}>DEL</button>
                                    </div>
                                </div>
                                <div className={`text-sm font-bold ${isMatrix ? 'text-[#00ff41]' : 'text-gray-900'}`}>
                                    {plan.price > 0 ? `${plan.price} AZN/ay` : 'Pulsuz'}
                                    {plan.price_annual && <span className={`ml-2 text-[10px] ${isMatrix ? 'text-[#00ff41]/40' : 'text-gray-400'}`}>illik: {plan.price_annual}</span>}
                                </div>
                                <div className={`text-[10px] ${isMatrix ? 'text-[#00ff41]/30' : 'text-gray-400'} mt-1`}>{plan.description}</div>
                            </div>
                        ))}
                    </div>

                    {/* Plan Form */}
                    <div className={`border ${isMatrix ? 'border-[#00ff41]/20 bg-[#050505]/80' : 'border-gray-200 bg-white'} p-5`}>
                        <h3 className={`text-xs font-bold tracking-widest mb-4 ${isMatrix ? 'text-[#00ff41]/60' : 'text-gray-500'}`}>
                            {editingPlan ? 'PLANI DUZELT' : 'YENI PLAN'}
                        </h3>
                        <div className="space-y-3">
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>AD</label>
                                    <input value={planForm.name} onChange={(e) => setPlanForm({ ...planForm, name: e.target.value })}
                                        className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors`} />
                                </div>
                                <div>
                                    <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>SLUG</label>
                                    <input value={planForm.slug} onChange={(e) => setPlanForm({ ...planForm, slug: e.target.value })}
                                        className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors`} />
                                </div>
                            </div>
                            <div>
                                <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>ACIQLAMA</label>
                                <input value={planForm.description} onChange={(e) => setPlanForm({ ...planForm, description: e.target.value })}
                                    className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors`} />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>QIYMET (AYLIQ)</label>
                                    <input type="number" step="0.01" value={planForm.price} onChange={(e) => setPlanForm({ ...planForm, price: e.target.value })}
                                        className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors`} />
                                </div>
                                <div>
                                    <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>QIYMET (ILLIK)</label>
                                    <input type="number" step="0.01" value={planForm.price_annual} onChange={(e) => setPlanForm({ ...planForm, price_annual: e.target.value })}
                                        className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors`} />
                                </div>
                            </div>
                            <div>
                                <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>XUSUSIYYETLER (HER SETIR YENI)</label>
                                <textarea value={planForm.features} onChange={(e) => setPlanForm({ ...planForm, features: e.target.value })}
                                    rows={5}
                                    className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors font-mono`} />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>KURS LIMTI</label>
                                    <input type="number" value={planForm.max_courses} onChange={(e) => setPlanForm({ ...planForm, max_courses: e.target.value })}
                                        placeholder="limitsiz"
                                        className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors placeholder:${isMatrix ? 'text-[#00ff41]/20' : 'text-gray-300'}`} />
                                </div>
                                <div>
                                    <label className={`block text-[10px] tracking-widest mb-1 font-bold ${isMatrix ? 'text-[#00ff41]/50' : 'text-gray-500'}`}>LAYIHE LIMTI</label>
                                    <input type="number" value={planForm.max_projects} onChange={(e) => setPlanForm({ ...planForm, max_projects: e.target.value })}
                                        placeholder="limitsiz"
                                        className={`w-full bg-transparent border ${isMatrix ? 'border-[#00ff41]/20 text-[#c0c0c0]' : 'border-gray-200 text-gray-900'} px-3 py-2 text-xs outline-none focus:border-current transition-colors placeholder:${isMatrix ? 'text-[#00ff41]/20' : 'text-gray-300'}`} />
                                </div>
                            </div>
                            <div className="flex gap-4">
                                <label className="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" checked={planForm.priority_support} onChange={(e) => setPlanForm({ ...planForm, priority_support: e.target.checked })}
                                        className="w-4 h-4 accent-current" />
                                    <span className={`text-xs ${isMatrix ? 'text-[#00ff41]/60' : 'text-gray-600'}`}>Prioritet destek</span>
                                </label>
                                <label className="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" checked={planForm.certificate_access} onChange={(e) => setPlanForm({ ...planForm, certificate_access: e.target.checked })}
                                        className="w-4 h-4 accent-current" />
                                    <span className={`text-xs ${isMatrix ? 'text-[#00ff41]/60' : 'text-gray-600'}`}>Sertifikat</span>
                                </label>
                            </div>
                            <div className="flex gap-2 pt-2">
                                <button onClick={handleSavePlan} disabled={saving || !planForm.name || !planForm.slug}
                                    className={`flex-1 py-2 text-xs font-bold tracking-widest border ${isMatrix ? 'border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10' : 'border-indigo-600 text-indigo-600 hover:bg-indigo-50'} transition-all disabled:opacity-30`}>
                                    {saving ? 'YUKLENIR...' : editingPlan ? 'YENILE' : 'YARAT'}
                                </button>
                                {editingPlan && (
                                    <button onClick={() => { setEditingPlan(null); resetForm(); }}
                                        className={`px-4 py-2 text-xs font-bold tracking-widest border ${isMatrix ? 'border-[#00ff41]/30 text-[#00ff41]/50' : 'border-gray-300 text-gray-500'} transition-all`}>
                                        LEGV
                                    </button>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
