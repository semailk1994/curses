import React, { useState, useEffect } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useAuth } from '../../context/AuthContext';
import GlitchText from '../../components/GlitchText';

export default function Login() {
    const { t } = useTranslation();
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);
    const [showPassword, setShowPassword] = useState(false);
    const [testAccounts, setTestAccounts] = useState([]);
    const { login } = useAuth();
    const navigate = useNavigate();

    useEffect(() => {
        fetch('/api/auth/test-accounts')
            .then(res => res.json())
            .then(setTestAccounts)
            .catch(() => {});
    }, []);

    const fillCredentials = (acc) => {
        setEmail(acc.email);
        setPassword(acc.password);
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);
        try {
            await login(email, password);
            navigate('/dashboard');
        } catch (err) {
            setError(err.response?.data?.message || t('common.loginError', 'Giriş zamanı xəta baş verdi'));
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-[80vh] flex items-center justify-center px-4 py-12">
            <div className="w-full max-w-md">
                {/* Header */}
                <div className="text-center mb-8">
                    <Link to="/" className="inline-flex items-center space-x-2 mb-6">
                        <div className="w-12 h-12 border-2 border-matrix-green flex items-center justify-center bg-matrix-darker">
                            <span className="text-matrix-green font-bold text-2xl neon-glow">D</span>
                        </div>
                    </Link>
                    <h1 className="text-2xl font-bold text-matrix-green mb-2">
                        <GlitchText>{t('auth.login.title', 'XOŞ GƏLMISİNİZ')}</GlitchText>
                    </h1>
                    <p className="text-matrix-green/60">
                        {t('auth.login.subtitle', 'Hesabınıza daxil olun')}
                    </p>
                </div>

                {/* Form Card */}
                <div className="card-matrix">
                    {error && (
                        <div className="flex items-center p-4 bg-error/10 text-error mb-6 text-sm border border-error/30">
                            <svg className="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clipRule="evenodd" />
                            </svg>
                            {error}
                        </div>
                    )}

                    <form onSubmit={handleSubmit} className="space-y-5">
                        <div>
                            <label className="block text-sm font-bold text-matrix-green mb-2 tracking-wider">
                                {t('auth.login.email', 'EMAIL ÜNVANI')}
                            </label>
                            <div className="relative">
                                <input
                                    type="email"
                                    className="input-matrix pl-11"
                                    value={email}
                                    onChange={(e) => setEmail(e.target.value)}
                                    required
                                    placeholder="email@example.com"
                                />
                                <svg className="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-matrix-green/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label className="block text-sm font-bold text-matrix-green mb-2 tracking-wider">
                                {t('auth.login.password', 'ŞİFRƏ')}
                            </label>
                            <div className="relative">
                                <input
                                    type={showPassword ? 'text' : 'password'}
                                    className="input-matrix pl-11 pr-11"
                                    value={password}
                                    onChange={(e) => setPassword(e.target.value)}
                                    required
                                    placeholder="••••••••"
                                />
                                <svg className="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-matrix-green/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <button
                                    type="button"
                                    onClick={() => setShowPassword(!showPassword)}
                                    className="absolute right-4 top-1/2 -translate-y-1/2 text-matrix-green/50 hover:text-matrix-green"
                                >
                                    {showPassword ? (
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    ) : (
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    )}
                                </button>
                            </div>
                        </div>

                        <div className="flex items-center justify-between">
                            <label className="flex items-center">
                                <input type="checkbox" className="w-4 h-4 border-matrix-green/50 bg-matrix-darker accent-matrix-green" />
                                <span className="ml-2 text-sm text-matrix-green/60">{t('auth.login.remember', 'Məni xatırla')}</span>
                            </label>
                            <a href="#" className="text-sm text-matrix-green hover:neon-glow font-bold tracking-wider">
                                {t('auth.login.forgot', 'ŞİFRƏNİ UNUTDUNUZ?')}
                            </a>
                        </div>

                        <button type="submit" disabled={loading} className="btn-matrix w-full py-3">
                            {loading ? (
                                <div className="flex items-center justify-center">
                                    <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-matrix-green" fill="none" viewBox="0 0 24 24">
                                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {t('auth.login.loading', 'DAXİL OLUR...')}
                                </div>
                            ) : (
                                t('auth.login.submit', 'DAXİL OL')
                            )}
                        </button>
                    </form>

                    {/* Divider */}
                    <div className="relative my-6">
                        <div className="absolute inset-0 flex items-center">
                            <div className="w-full border-t border-matrix-green/20"></div>
                        </div>
                        <div className="relative flex justify-center text-sm">
                            <span className="px-4 bg-matrix-darker text-matrix-green/40">{t('auth.or', 'VƏ YA')}</span>
                        </div>
                    </div>

                    {/* Social Login */}
                    <div className="grid grid-cols-2 gap-3">
                        <button className="flex items-center justify-center px-4 py-2.5 border border-matrix-green/30 hover:border-matrix-green hover:bg-matrix-green/10 transition-all">
                            <svg className="w-5 h-5 mr-2" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span className="text-matrix-green/70">Google</span>
                        </button>
                        <button className="flex items-center justify-center px-4 py-2.5 border border-matrix-green/30 hover:border-matrix-green hover:bg-matrix-green/10 transition-all">
                            <svg className="w-5 h-5 mr-2 text-matrix-green/70" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            <span className="text-matrix-green/70">GitHub</span>
                        </button>
                    </div>
                </div>

                {/* Test Credentials */}
                <div className="card-matrix mt-6 border-dashed border-matrix-green/40">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-sm font-bold text-matrix-green/80 tracking-wider flex items-center gap-2">
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                            {t('auth.login.testAccounts', 'TEST HESABLARI')}
                        </h3>
                        <span className="text-[10px] text-matrix-green/40 px-2 py-0.5 border border-matrix-green/30">
                            BÜTÜN ŞİFRƏLƏR: <span className="font-mono font-bold">password</span>
                        </span>
                    </div>
                    {testAccounts.length === 0 && (
                        <p className="text-[11px] text-matrix-green/30 text-center">{t('common.loading', 'Yüklənir...')}</p>
                    )}
                    <div className="space-y-2">
                        {testAccounts.map((acc) => (
                            <button
                                key={acc.email}
                                type="button"
                                onClick={() => fillCredentials(acc)}
                                className="w-full flex items-center justify-between px-3 py-2.5 border border-matrix-green/20 hover:border-matrix-green/60 hover:bg-matrix-green/5 transition-all text-left group cursor-pointer"
                            >
                                <div className="flex items-center gap-3 min-w-0">
                                    <span className="text-[10px] font-bold tracking-widest text-matrix-green/60 px-1.5 py-0.5 border border-matrix-green/30 flex-shrink-0">
                                        {acc.badge}
                                    </span>
                                    <span className="text-sm text-matrix-green/70 truncate font-mono">
                                        {acc.email}
                                    </span>
                                </div>
                                <svg className="w-4 h-4 text-matrix-green/30 group-hover:text-matrix-green/70 transition-all flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </button>
                        ))}
                    </div>
                    <p className="text-[11px] text-matrix-green/30 mt-3 text-center">
                        {t('auth.login.testHint', 'Təlim məqsədləri üçün — klikləyin və daxil olun')}
                    </p>
                </div>

                {/* Footer */}
                <p className="text-center mt-6 text-sm text-matrix-green/60">
                    {t('auth.login.noAccount', 'Hesabınız yoxdur?')}{' '}
                    <Link to="/register" className="text-matrix-green font-bold hover:neon-glow tracking-wider">
                        {t('auth.login.register', 'PULSUZ QEYDİYYATDAN KEÇİN')}
                    </Link>
                </p>
            </div>
        </div>
    );
}
