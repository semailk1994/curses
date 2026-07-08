import React, { useEffect, useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';

export default function Subscriptions() {
    const [plans, setPlans] = useState([]);
    const [loading, setLoading] = useState(true);
    const [period, setPeriod] = useState('monthly');
    const [subscribing, setSubscribing] = useState(null);
    const [currentPlan, setCurrentPlan] = useState(null);
    const { user } = useAuth();
    const navigate = useNavigate();

    useEffect(() => {
        api.get('/subscriptions/plans')
            .then(({ data }) => {
                const parsed = data.map(p => ({
                    ...p,
                    features: typeof p.features === 'string' ? JSON.parse(p.features) : (p.features || []),
                }));
                setPlans(parsed);
            })
            .finally(() => setLoading(false));
    }, []);

    useEffect(() => {
        if (user) {
            api.get('/subscriptions/status')
                .then(({ data }) => {
                    if (data.subscription?.plan) {
                        setCurrentPlan(data.subscription.plan);
                    }
                })
                .catch(() => {});
        }
    }, [user]);

    const handleSubscribe = async (plan) => {
        if (!user) { navigate('/login'); return; }
        if (plan.price === 0) return;
        setSubscribing(plan.id);
        try {
            await api.post('/subscriptions/subscribe', {
                plan_id: plan.id,
                payment_method: 'card',
                period,
            });
            navigate('/my-subscription');
        } catch (err) {
            alert(err.response?.data?.message || 'Xeta bas verdi');
        } finally {
            setSubscribing(null);
        }
    };

    const getDiscount = (plan) => {
        if (!plan.price_annual || plan.price === 0) return null;
        const monthly12 = plan.price * 12;
        const annual = plan.price_annual;
        const discount = Math.round((1 - annual / monthly12) * 100);
        return discount > 0 ? discount : null;
    };

    const isCurrentPlan = (plan) => currentPlan?.id === plan.id;

    if (loading) return (
        <div className="flex justify-center py-20">
            <div className="w-10 h-10 border-2 border-matrix-green/30 border-t-matrix-green rounded-full animate-spin" />
        </div>
    );

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            {/* Header */}
            <div className="text-center mb-12">
                <div className="inline-flex items-center px-3 py-1.5 border border-matrix-green/40 text-matrix-green/80 text-xs font-bold tracking-widest mb-6 bg-matrix-green/5">
                    ABUNELIK
                </div>
                <h1 className="text-3xl md:text-4xl font-bold text-matrix-green mb-3">
                    Oz planinizi sechin
                </h1>
                <p className="text-matrix-green/50 max-w-xl mx-auto">
                    Her bir plan size uygun imkanlar teklif edir. Istenilen vaxt planinizi deyise bilersiniz.
                </p>
            </div>

            {/* Period Toggle */}
            <div className="flex justify-center mb-10">
                <div className="inline-flex border border-matrix-green/30 p-0.5 bg-matrix-green/5">
                    <button
                        onClick={() => setPeriod('monthly')}
                        className={`px-5 py-2 text-xs font-bold tracking-widest transition-all ${
                            period === 'monthly'
                                ? 'bg-matrix-green/10 text-matrix-green border border-matrix-green/30'
                                : 'text-matrix-green/40 hover:text-matrix-green/70 border border-transparent'
                        }`}
                    >
                        AYLIQ
                    </button>
                    <button
                        onClick={() => setPeriod('annual')}
                        className={`px-5 py-2 text-xs font-bold tracking-widest transition-all relative ${
                            period === 'annual'
                                ? 'bg-matrix-green/10 text-matrix-green border border-matrix-green/30'
                                : 'text-matrix-green/40 hover:text-matrix-green/70 border border-transparent'
                        }`}
                    >
                        ILLIK
                        <span className="absolute -top-2 -right-2 text-[9px] bg-matrix-green text-matrix-darker px-1.5 py-0.5 font-bold">
                            -20%
                        </span>
                    </button>
                </div>
            </div>

            {/* Plans Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                {plans.map((plan, index) => {
                    const discount = getDiscount(plan);
                    const price = period === 'annual' && plan.price_annual
                        ? plan.price_annual
                        : plan.price;
                    const isPopular = plan.slug === 'pro';
                    const isCurrent = isCurrentPlan(plan);

                    return (
                        <div
                            key={plan.id}
                            className={`relative flex flex-col border transition-all duration-300 ${
                                isPopular
                                    ? 'border-matrix-green bg-[#001a00]/40 shadow-lg shadow-matrix-green/10'
                                    : 'border-matrix-green/20 bg-[#050505]/80 hover:border-matrix-green/40'
                            } ${isCurrent ? 'ring-2 ring-matrix-green/50' : ''}`}
                            style={{ animationDelay: `${index * 0.05}s` }}
                        >
                            {isPopular && (
                                <div className="absolute -top-3 left-1/2 -translate-x-1/2">
                                    <span className="px-3 py-1 bg-matrix-green text-matrix-darker text-[10px] font-bold tracking-widest">
                                        POPULAR
                                    </span>
                                </div>
                            )}

                            <div className="p-5 flex-1 flex flex-col">
                                {/* Plan name */}
                                <div className="mb-4">
                                    <h3 className="text-lg font-bold text-matrix-green tracking-wider">{plan.name}</h3>
                                    <p className="text-xs text-matrix-green/40 mt-1">{plan.description}</p>
                                </div>

                                {/* Price */}
                                <div className="mb-5">
                                    {plan.price === 0 ? (
                                        <div>
                                            <span className="text-3xl font-bold text-matrix-green">0</span>
                                            <span className="text-sm text-matrix-green/40 ml-1">AZN</span>
                                        </div>
                                    ) : (
                                        <div>
                                            <span className="text-3xl font-bold text-matrix-green">
                                                {Number(price).toFixed(2)}
                                            </span>
                                            <span className="text-sm text-matrix-green/40 ml-1">
                                                AZN/{period === 'annual' ? 'il' : 'ay'}
                                            </span>
                                            {period === 'annual' && discount && (
                                                <div className="text-[10px] text-matrix-green/60 mt-1">
                                                    <span className="line-through text-matrix-green/30">
                                                        {(plan.price * 12).toFixed(0)} AZN
                                                    </span>
                                                    <span className="ml-2 text-matrix-green">-{discount}%</span>
                                                </div>
                                            )}
                                        </div>
                                    )}
                                </div>

                                {/* Features */}
                                {plan.features && (
                                    <ul className="space-y-2.5 mb-6 flex-1">
                                        {plan.features.map((feat, i) => (
                                            <li key={i} className="flex items-start text-xs">
                                                <svg className="w-4 h-4 text-matrix-green mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clipRule="evenodd" />
                                                </svg>
                                                <span className="text-matrix-green/60">{feat}</span>
                                            </li>
                                        ))}
                                    </ul>
                                )}

                                {/* Limits */}
                                <div className="text-[10px] text-matrix-green/30 mb-4 space-y-1">
                                    {plan.max_courses !== null && (
                                        <div>Kurs limiti: {plan.max_courses}</div>
                                    )}
                                    {plan.max_projects !== null && (
                                        <div>Layihe limiti: {plan.max_projects}</div>
                                    )}
                                    {plan.max_courses === null && (
                                        <div>Limitssiz kurs</div>
                                    )}
                                    {plan.priority_support && (
                                        <div>Prioritet destek</div>
                                    )}
                                    {plan.certificate_access && (
                                        <div>Sertifikat erisimi</div>
                                    )}
                                </div>

                                {/* CTA */}
                                {isCurrent ? (
                                    <div className="w-full py-3 text-center text-xs font-bold tracking-widest border border-matrix-green/30 text-matrix-green/60 bg-matrix-green/5">
                                        AKTIV PLANINIZ
                                    </div>
                                ) : plan.price === 0 ? (
                                    <div className="w-full py-3 text-center text-xs font-bold tracking-widest border border-matrix-green/20 text-matrix-green/30">
                                        PULSUZ
                                    </div>
                                ) : (
                                    <button
                                        onClick={() => handleSubscribe(plan)}
                                        disabled={subscribing === plan.id}
                                        className={`w-full py-3 text-xs font-bold tracking-widest transition-all border ${
                                            isPopular
                                                ? 'border-matrix-green bg-matrix-green text-matrix-darker hover:bg-matrix-green/90'
                                                : 'border-matrix-green text-matrix-green hover:bg-matrix-green/10'
                                        } ${subscribing === plan.id ? 'opacity-50 cursor-not-allowed' : ''}`}
                                    >
                                        {subscribing === plan.id ? 'YUKLENIR...' : user ? 'ABUNE OL' : 'QEYDIDDAN KEC'}
                                    </button>
                                )}
                            </div>
                        </div>
                    );
                })}
            </div>

            {/* FAQ */}
            <div className="mt-16">
                <h2 className="text-xl font-bold text-matrix-green text-center mb-8">
                    Tez-tez verilen suallar
                </h2>
                <div className="max-w-2xl mx-auto space-y-3">
                    {[
                        {
                            q: 'Abuneliyi nece leğv ede bilerem?',
                            a: 'Istenilen vaxt hesabinizdan abuneliyi leğv ede bilersiniz. Legv etdikden sonra cari odenis dovrinin sonuna qeder xidmetlerden istifade ede bilersiniz.'
                        },
                        {
                            q: 'Pulsuz plan ne teklif edir?',
                            a: 'Pulsuz plan secilmis kurslarin bir hissesine giris, esas videolara baxis ve icma desteyi imkanlari teklif edir.'
                        },
                        {
                            q: 'Odennis usullari hansilardir?',
                            a: 'Biz Visa, MasterCard ve diger esas kredit kartlarini qebul edirik. Butun odennisler SSL ile qorunur.'
                        }
                    ].map((faq, i) => (
                        <div key={i} className="border border-matrix-green/20 bg-[#050505]/60 p-4">
                            <h3 className="font-bold text-matrix-green text-sm mb-1">{faq.q}</h3>
                            <p className="text-xs text-matrix-green/50">{faq.a}</p>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}
