import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

export default function Subscriptions() {
    const [plans, setPlans] = useState([]);
    const [loading, setLoading] = useState(true);
    const { user } = useAuth();
    const navigate = useNavigate();

    useEffect(() => {
        api.get('/subscriptions/plans')
            .then(({ data }) => setPlans(data))
            .finally(() => setLoading(false));
    }, []);

    const handleSubscribe = async (plan) => {
        if (!user) { navigate('/login'); return; }
        if (plan.price === 0) return;
        try {
            await api.post('/subscriptions/subscribe', {
                plan_id: plan.id,
                payment_method: 'mock',
                period: 'monthly',
            });
            navigate('/dashboard');
        } catch (err) {
            alert('Xəta baş verdi');
        }
    };

    if (loading) return (
        <div className="flex justify-center py-20">
            <div className="w-12 h-12 border-2 border-matrix-green/30 border-t-matrix-green rounded-full animate-spin"></div>
        </div>
    );

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            {/* Header */}
            <div className="text-center mb-12 lg:mb-16">
                <div className="inline-flex items-center px-4 py-2 border border-matrix-green/50 text-matrix-green text-sm font-bold mb-6 bg-matrix-green/5">
                    💎 ABUNƏLİK PLANLARI
                </div>
                <h1 className="text-3xl md:text-4xl lg:text-5xl font-bold text-matrix-green mb-4">
                    <GlitchText>ÖZ SƏVİYYƏNİZƏ UYĞUN PLANI SEÇİN</GlitchText>
                </h1>
                <p className="text-lg text-matrix-green/60 max-w-2xl mx-auto">
                    Hər bir plan sizə uyğun imkanlar təklif edir. İstənilən vaxt planınızı dəyişə bilərsiniz.
                </p>
            </div>

            {/* Plans Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                {plans.map((plan, index) => (
                    <div
                        key={plan.id}
                        className={`relative card-matrix transition-all hover:-translate-y-1 animate-matrix-fade-in ${
                            plan.slug === 'pro'
                                ? 'border-matrix-green shadow-lg shadow-matrix-green/20 scale-105 lg:scale-105'
                                : 'hover:shadow-lg'
                        }`}
                        style={{ animationDelay: `${index * 0.1}s` }}
                    >
                        {plan.slug === 'pro' && (
                            <div className="absolute -top-4 left-1/2 -translate-x-1/2">
                                <span className="px-4 py-1.5 bg-matrix-green text-matrix-darker text-xs font-bold tracking-wider">
                                    ƏN POPLYAR
                                </span>
                            </div>
                        )}
                        
                        <div className="mb-6">
                            <h3 className="text-xl font-bold text-matrix-green mb-2">{plan.name}</h3>
                            <p className="text-sm text-matrix-green/60">{plan.description}</p>
                        </div>

                        <div className="mb-8">
                            <div className="flex items-baseline">
                                <span className="text-4xl font-bold text-matrix-green neon-glow">
                                    {plan.price > 0 ? plan.price : '0'}
                                </span>
                                {plan.price > 0 && (
                                    <span className="text-lg text-matrix-green/60 ml-1">AZN/ay</span>
                                )}
                            </div>
                            {plan.price === 0 && (
                                <span className="text-lg text-matrix-green/60">Pulsuz</span>
                            )}
                        </div>

                        {plan.features && (
                            <ul className="space-y-3 mb-8">
                                {plan.features.map((feat, i) => (
                                    <li key={i} className="flex items-start text-sm">
                                        <svg className="w-5 h-5 text-matrix-green mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                        </svg>
                                        <span className="text-matrix-green/60">{feat}</span>
                                    </li>
                                ))}
                            </ul>
                        )}

                        <button
                            onClick={() => handleSubscribe(plan)}
                            className={`w-full py-3.5 font-bold tracking-wider transition-all border ${
                                plan.price === 0
                                    ? 'border-matrix-green/30 text-matrix-green/60 cursor-default'
                                    : plan.slug === 'pro'
                                    ? 'border-matrix-green bg-matrix-green text-matrix-darker hover:bg-matrix-green/90'
                                    : 'border-matrix-green text-matrix-green hover:bg-matrix-green/10'
                            }`}
                        >
                            {plan.price === 0 ? 'PULSUZ' : user ? 'ABUNƏ OL' : 'QEYDİYYATDAN KEÇ'}
                        </button>
                    </div>
                ))}
            </div>

            {/* FAQ */}
            <div className="mt-16 lg:mt-20">
                <h2 className="text-2xl font-bold text-matrix-green text-center mb-8">
                    <GlitchText>TEZ-TEZ VERİLƏN SUALLAR</GlitchText>
                </h2>
                <div className="max-w-3xl mx-auto space-y-4">
                    {[
                        {
                            q: 'Abunəliyi necə ləğv edə bilərəm?',
                            a: 'İstənilən vaxt hesabınızdan abunəliyi ləğv edə bilərsiniz. Ləğv etdikdən sonra cari ödəniş dövrünün sonuna qədər xidmətlərdən istifadə edə bilərsiniz.'
                        },
                        {
                            q: 'Pulsuz plan nə təklif edir?',
                            a: 'Pulsuz plan seçilmiş kursların bir hissəsinə giriş, əsas videolara baxış və icma dəstəyi imkanları təklif edir.'
                        },
                        {
                            q: 'Ödəniş üsulları hansılardır?',
                            a: 'Biz Visa, MasterCard və digər əsas kredit kartlarını qəbul edirik. Bütün ödənişlər SSL ilə qorunur.'
                        }
                    ].map((faq, i) => (
                        <div key={i} className="card-matrix">
                            <h3 className="font-bold text-matrix-green mb-2">{faq.q}</h3>
                            <p className="text-sm text-matrix-green/60">{faq.a}</p>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}
