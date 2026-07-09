import React, { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';

export default function MySubscription() {
    const { user } = useAuth();
    const { t, i18n } = useTranslation();
    const navigate = useNavigate();
    const [subscription, setSubscription] = useState(null);
    const [plans, setPlans] = useState([]);
    const [history, setHistory] = useState([]);
    const [loading, setLoading] = useState(true);
    const [cancelling, setCancelling] = useState(false);
    const [showCancelConfirm, setShowCancelConfirm] = useState(false);
    const [testPlan, setTestPlan] = useState('');
    const [testDays, setTestDays] = useState(30);
    const [testLoading, setTestLoading] = useState(false);
    const [message, setMessage] = useState(null);

    useEffect(() => {
        Promise.all([
            api.get('/subscriptions/status'),
            api.get('/subscriptions/plans'),
            api.get('/subscriptions/history'),
        ]).then(([statusRes, plansRes, historyRes]) => {
            setSubscription(statusRes.data.subscription);
            setPlans(plansRes.data.map(p => ({
                ...p,
                features: typeof p.features === 'string' ? JSON.parse(p.features) : (p.features || []),
            })));
            setHistory(historyRes.data);
        }).catch(() => {}).finally(() => setLoading(false));
    }, []);

    const handleCancel = async () => {
        setCancelling(true);
        try {
            await api.post('/subscriptions/cancel');
            setSubscription(prev => prev ? { ...prev, status: 'canceled', canceled_at: new Date().toISOString() } : null);
            setShowCancelConfirm(false);
            setMessage({ type: 'success', text: t('mySubscription.cancelSuccess', 'Abunəlik ləğv edildi. Cari dövrün sonuna qədər erişiminiz qalacaq.') });
        } catch (err) {
            setMessage({ type: 'error', text: err.response?.data?.message || t('mySubscription.cancelError', 'Xəta baş verdi') });
        } finally {
            setCancelling(false);
        }
    };

    const handleTestOverride = async () => {
        if (!testPlan) return;
        setTestLoading(true);
        try {
            const { data } = await api.post('/subscriptions/test-override', {
                plan_id: Number(testPlan),
                days: testDays,
            });
            setSubscription(data);
            setMessage({ type: 'success', text: `Test abuneliyi yaradildi: ${data.plan?.name} (${testDays} gun)` });
        } catch (err) {
            setMessage({ type: 'error', text: err.response?.data?.message || t('mySubscription.cancelError', 'Xəta baş verdi') });
        } finally {
            setTestLoading(false);
        }
    };

    const isActive = subscription?.status === 'active' && subscription?.expires_at && new Date(subscription.expires_at) > new Date();
    const daysLeft = subscription?.expires_at
        ? Math.max(0, Math.ceil((new Date(subscription.expires_at) - new Date()) / (1000 * 60 * 60 * 24)))
        : 0;

    if (loading) {
        return (
            <div className="flex justify-center py-20">
                <div className="w-10 h-10 border-2 border-matrix-green/30 border-t-matrix-green rounded-full animate-spin" />
            </div>
        );
    }

    if (!user) {
        navigate('/login');
        return null;
    }

    return (
        <div className="max-w-4xl mx-auto px-4 sm:px-6 py-8 lg:py-12">
            {/* Header */}
            <div className="mb-8">
                <h1 className="text-2xl font-bold text-matrix-green mb-1">{t('mySubscription.title', 'Abunəliyim')}</h1>
                <p className="text-sm text-matrix-green/40">{t('mySubscription.desc', 'Abunəliyinizi idarə edin, plan dəyişin və ya ləğv edin.')}</p>
            </div>

            {/* Message */}
            {message && (
                <div className={`mb-6 p-4 border text-sm ${
                    message.type === 'success'
                        ? 'border-matrix-green/30 bg-matrix-green/5 text-matrix-green'
                        : 'border-[#ff0040]/30 bg-[#ff0040]/5 text-[#ff0040]'
                }`}>
                    <div className="flex items-center justify-between">
                        <span>{message.text}</span>
                        <button onClick={() => setMessage(null)} className="text-current opacity-50 hover:opacity-100">X</button>
                    </div>
                </div>
            )}

            {/* Current Status */}
            <div className="border border-matrix-green/20 bg-[#050505]/80 p-6 mb-6">
                <div className="flex items-center justify-between mb-4">
                    <h2 className="text-sm font-bold text-matrix-green tracking-wider">{t('mySubscription.currentPlan', 'CARI ABUNƏLİK')}</h2>
                    {isActive && (
                        <span className="px-2 py-0.5 text-[10px] font-bold tracking-widest border border-matrix-green text-matrix-green bg-matrix-green/10">
                            {t('mySubscription.active', 'AKTIV')}
                        </span>
                    )}
                    {!isActive && subscription && (
                        <span className="px-2 py-0.5 text-[10px] font-bold tracking-widest border border-matrix-green/30 text-matrix-green/40">
                            {subscription.status === 'canceled' ? t('mySubscription.canceled', 'LƏĞV EDİLİB') : t('mySubscription.expired', 'BİTİB')}
                        </span>
                    )}
                </div>

                {subscription?.plan ? (
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <div className="text-[10px] text-matrix-green/30 tracking-widest mb-1">{t('mySubscription.plan', 'PLAN')}</div>
                            <div className="text-lg font-bold text-matrix-green">{subscription.plan.name}</div>
                            <div className="text-xs text-matrix-green/40">{subscription.plan.price > 0 ? `${subscription.plan.price} AZN/ay` : t('mySubscription.free', 'Pulsuz')}</div>
                        </div>
                        <div>
                            <div className="text-[10px] text-matrix-green/30 tracking-widest mb-1">{t('mySubscription.startDate', 'BAŞLAMA')}</div>
                            <div className="text-sm text-matrix-green">
                                {new Date(subscription.started_at).toLocaleDateString(i18n.language === 'ru' ? 'ru-RU' : 'az-AZ')}
                            </div>
                        </div>
                        <div>
                            <div className="text-[10px] text-matrix-green/30 tracking-widest mb-1">{t('mySubscription.endDate', 'BİTMƏ')}</div>
                            <div className="text-sm text-matrix-green">
                                {new Date(subscription.expires_at).toLocaleDateString(i18n.language === 'ru' ? 'ru-RU' : 'az-AZ')}
                            </div>
                            {isActive && (
                                <div className="text-[10px] text-matrix-green/50 mt-0.5">{t('mySubscription.daysLeft', { count: daysLeft })}</div>
                            )}
                        </div>
                    </div>
                ) : (
                    <div className="text-center py-6">
                        <p className="text-matrix-green/40 mb-4">{t('mySubscription.noSubscription', 'Hələ abunəliyiniz yoxdur')}</p>
                        <Link to="/subscriptions" className="inline-block px-5 py-2 text-xs font-bold tracking-widest border border-matrix-green text-matrix-green hover:bg-matrix-green/10 transition-all">
                            {t('mySubscription.choosePlan', 'PLAN SEÇİN')}
                        </Link>
                    </div>
                )}

                {isActive && (
                    <div className="mt-4 pt-4 border-t border-matrix-green/10 flex items-center gap-3">
                        <Link
                            to="/subscriptions"
                            className="px-4 py-2 text-xs font-bold tracking-widest border border-matrix-green/30 text-matrix-green/70 hover:border-matrix-green hover:text-matrix-green transition-all"
                        >
                            {t('mySubscription.changePlan', 'PLAN DƏYİŞ')}
                        </Link>
                        <button
                            onClick={() => setShowCancelConfirm(true)}
                            className="px-4 py-2 text-xs font-bold tracking-widest border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] hover:text-[#ff0040] transition-all"
                        >
                            {t('mySubscription.cancel', 'LƏĞV ET')}
                        </button>
                    </div>
                )}
            </div>

            {/* Cancel Confirmation */}
            {showCancelConfirm && (
                <div className="fixed inset-0 bg-black/70 flex items-center justify-center z-50">
                    <div className="border border-[#ff0040]/30 bg-[#0a0a0a] p-6 max-w-sm w-full mx-4">
                        <div className="text-[#ff0040] text-lg text-center mb-2">!</div>
                        <h3 className="text-sm font-bold text-[#ff0040] text-center tracking-wider mb-2">{t('mySubscription.cancelConfirm', 'ABUNƏLİĞI LƏĞV ETMƏK?')}</h3>
                        <p className="text-xs text-matrix-green/60 text-center mb-6">
                            {t('mySubscription.cancelDesc', 'Cari dövrün sonuna qədər erişiminiz qalacaq. Yeni ödəniş olmayacaq.')}
                        </p>
                        <div className="flex gap-3">
                            <button
                                onClick={() => setShowCancelConfirm(false)}
                                className="flex-1 py-2 text-xs tracking-widest font-bold border border-matrix-green/30 text-matrix-green/70 hover:border-matrix-green transition-all"
                            >
                                {t('mySubscription.cancelBack', 'GERI')}
                            </button>
                            <button
                                onClick={handleCancel}
                                disabled={cancelling}
                                className="flex-1 py-2 text-xs tracking-widest font-bold border border-[#ff0040] text-[#ff0040] hover:bg-[#ff0040]/10 transition-all disabled:opacity-50"
                            >
                                {cancelling ? t('mySubscription.cancelLoading', 'LƏĞV...') : t('mySubscription.cancel', 'LƏĞV ET')}
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {/* Test Override (dev tool) */}
            <div className="border border-dashed border-matrix-green/20 bg-[#050505]/40 p-5 mb-6">
                <div className="flex items-center gap-2 mb-3">
                    <span className="text-[10px] font-bold tracking-widest text-matrix-green/50">TEST</span>
                    <span className="text-[10px] text-matrix-green/30">-</span>
                    <span className="text-[10px] text-matrix-green/40">{t('mySubscription.testCreate', 'Test abunəliyi yaradın')}</span>
                </div>
                <div className="flex flex-wrap items-end gap-3">
                    <div>
                        <label className="block text-[10px] text-matrix-green/40 mb-1 tracking-widest">PLAN</label>
                        <select
                            value={testPlan}
                            onChange={(e) => setTestPlan(e.target.value)}
                            className="bg-transparent border border-matrix-green/20 px-3 py-2 text-xs text-matrix-green outline-none focus:border-matrix-green transition-colors tracking-wider"
                        >
                            <option value="">{t('mySubscription.selectPlan', 'Seçin')}</option>
                            {plans.filter(p => p.price > 0).map(p => (
                                <option key={p.id} value={p.id}>{p.name} ({p.price} AZN)</option>
                            ))}
                        </select>
                    </div>
                    <div>
                        <label className="block text-[10px] text-matrix-green/40 mb-1 tracking-widest">GUN</label>
                        <input
                            type="number"
                            value={testDays}
                            onChange={(e) => setTestDays(Number(e.target.value))}
                            min="1"
                            max="3650"
                            className="bg-transparent border border-matrix-green/20 px-3 py-2 text-xs text-matrix-green outline-none focus:border-matrix-green transition-colors w-20 tracking-wider"
                        />
                    </div>
                    <button
                        onClick={handleTestOverride}
                        disabled={!testPlan || testLoading}
                        className="px-4 py-2 text-xs font-bold tracking-widest border border-matrix-green/30 text-matrix-green/70 hover:border-matrix-green hover:text-matrix-green transition-all disabled:opacity-30"
                    >
                        {testLoading ? t('mySubscription.testLoading', 'YÜKLƏNİR...') : t('mySubscription.testApply', 'TƏTBİQ ET')}
                    </button>
                </div>
            </div>

            {/* History */}
            {history.length > 0 && (
                <div className="border border-matrix-green/20 bg-[#050505]/80 p-5">
                    <h2 className="text-sm font-bold text-matrix-green tracking-wider mb-4">{t('mySubscription.history', 'KEÇMİŞ')}</h2>
                    <div className="space-y-2">
                        {history.map((sub) => (
                            <div key={sub.id} className="flex items-center justify-between py-2 border-b border-matrix-green/5 last:border-0 text-xs">
                                <div className="flex items-center gap-3">
                                    <span className="text-matrix-green font-bold">{sub.plan?.name || 'N/A'}</span>
                                    <span className={`px-1.5 py-0.5 text-[9px] font-bold tracking-widest border ${
                                        sub.status === 'active'
                                            ? 'border-matrix-green/30 text-matrix-green'
                                            : 'border-matrix-green/10 text-matrix-green/30'
                                    }`}>
                                        {sub.status === 'active' ? t('mySubscription.active', 'AKTIV') : t('mySubscription.canceled', 'LƏĞV')}
                                    </span>
                                </div>
                                <div className="text-matrix-green/30">
                                    {new Date(sub.created_at).toLocaleDateString(i18n.language === 'ru' ? 'ru-RU' : 'az-AZ')}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            )}
        </div>
    );
}
