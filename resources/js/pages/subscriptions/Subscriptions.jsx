import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';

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
            <div className="relative">
                <div className="w-12 h-12 border-4 border-indigo-200 dark:border-indigo-800 rounded-full"></div>
                <div className="absolute top-0 left-0 w-12 h-12 border-4 border-indigo-500 rounded-full border-t-transparent animate-spin"></div>
            </div>
        </div>
    );

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            {/* Header */}
            <div className="text-center mb-12 lg:mb-16">
                <div className="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-sm font-medium mb-6">
                    💎 Abunəlik Planları
                </div>
                <h1 className="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                    Öz səviyyənizə uyğun planı seçin
                </h1>
                <p className="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Hər bir plan sizə uyğun imkanlar təklif edir. İstənilən vaxt planınızı dəyişə bilərsiniz.
                </p>
            </div>

            {/* Plans Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                {plans.map((plan) => (
                    <div
                        key={plan.id}
                        className={`relative bg-white dark:bg-gray-800 rounded-3xl p-6 lg:p-8 border transition-all hover:-translate-y-1 ${
                            plan.slug === 'pro'
                                ? 'border-indigo-500 shadow-2xl shadow-indigo-500/20 scale-105 lg:scale-105'
                                : 'border-gray-200 dark:border-gray-700 shadow-lg shadow-gray-200/50 dark:shadow-gray-900/50 hover:shadow-xl'
                        }`}
                    >
                        {plan.slug === 'pro' && (
                            <div className="absolute -top-4 left-1/2 -translate-x-1/2">
                                <span className="px-4 py-1.5 bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-xs font-bold rounded-full shadow-lg shadow-indigo-500/30">
                                    ƏN POPLYAR
                                </span>
                            </div>
                        )}
                        
                        <div className="mb-6">
                            <h3 className="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{plan.name}</h3>
                            <p className="text-sm text-gray-600 dark:text-gray-400">{plan.description}</p>
                        </div>

                        <div className="mb-8">
                            <div className="flex items-baseline">
                                <span className="text-4xl font-bold text-gray-900 dark:text-gray-100">
                                    {plan.price > 0 ? plan.price : '0'}
                                </span>
                                {plan.price > 0 && (
                                    <span className="text-lg text-gray-500 dark:text-gray-400 ml-1">AZN/ay</span>
                                )}
                            </div>
                            {plan.price === 0 && (
                                <span className="text-lg text-gray-500 dark:text-gray-400">Pulsuz</span>
                            )}
                        </div>

                        {plan.features && (
                            <ul className="space-y-3 mb-8">
                                {plan.features.map((feat, i) => (
                                    <li key={i} className="flex items-start text-sm">
                                        <svg className="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                        </svg>
                                        <span className="text-gray-600 dark:text-gray-400">{feat}</span>
                                    </li>
                                ))}
                            </ul>
                        )}

                        <button
                            onClick={() => handleSubscribe(plan)}
                            className={`w-full py-3.5 rounded-xl font-semibold transition-all ${
                                plan.price === 0
                                    ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 cursor-default'
                                    : plan.slug === 'pro'
                                    ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 hover:-translate-y-0.5'
                                    : 'bg-gray-900 dark:bg-white text-white dark:text-gray-900 hover:bg-gray-800 dark:hover:bg-gray-100'
                            }`}
                        >
                            {plan.price === 0 ? 'Pulsuz' : user ? 'Abunə Ol' : 'Qeydiyyatdan Keç'}
                        </button>
                    </div>
                ))}
            </div>

            {/* FAQ */}
            <div className="mt-16 lg:mt-20">
                <h2 className="text-2xl font-bold text-gray-900 dark:text-gray-100 text-center mb-8">
                    Tez-tez verilən suallar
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
                        <div key={i} className="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
                            <h3 className="font-semibold text-gray-900 dark:text-gray-100 mb-2">{faq.q}</h3>
                            <p className="text-sm text-gray-600 dark:text-gray-400">{faq.a}</p>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}
