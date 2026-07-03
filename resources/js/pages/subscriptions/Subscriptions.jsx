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

    if (loading) return <div className="flex justify-center py-12"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div></div>;

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div className="text-center mb-12">
                <h1 className="text-3xl md:text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">Abunəlik Planları</h1>
                <p className="text-lg text-gray-600 dark:text-gray-400">Öz səviyyənizə uyğun planı seçin</p>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {plans.map((plan) => (
                    <div key={plan.id} className={`card flex flex-col ${plan.slug === 'pro' ? 'ring-2 ring-indigo-500 shadow-lg' : ''}`}>
                        {plan.slug === 'pro' && <span className="text-xs font-semibold text-indigo-600 dark:text-indigo-400 mb-2">★ Ən Populyar</span>}
                        <h3 className="text-xl font-bold text-gray-900 dark:text-gray-100">{plan.name}</h3>
                        <p className="text-sm text-gray-600 dark:text-gray-400 mt-1 mb-4">{plan.description}</p>
                        <div className="mb-6">
                            <span className="text-3xl font-bold text-gray-900 dark:text-gray-100">{plan.price > 0 ? `${plan.price} AZN` : 'Pulsuz'}</span>
                            {plan.price > 0 && <span className="text-sm text-gray-500">/ay</span>}
                        </div>
                        {plan.features && (
                            <ul className="space-y-2 mb-6 flex-1">
                                {plan.features.map((feat, i) => (
                                    <li key={i} className="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                        <span className="mr-2 text-emerald-500">✓</span> {feat}
                                    </li>
                                ))}
                            </ul>
                        )}
                        <button onClick={() => handleSubscribe(plan)}
                            className={`w-full py-2.5 rounded-lg font-medium transition-all ${
                                plan.price === 0
                                    ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 cursor-default'
                                    : plan.slug === 'pro'
                                    ? 'bg-indigo-500 hover:bg-indigo-600 text-white'
                                    : 'border-2 border-indigo-500 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-500 hover:text-white'
                            }`}
                        >
                            {plan.price === 0 ? 'Pulsuz' : user ? 'Abunə Ol' : 'Qeydiyyatdan Keç'}
                        </button>
                    </div>
                ))}
            </div>
        </div>
    );
}
