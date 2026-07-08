import React from 'react';
import { useTheme } from '../context/ThemeContext';

const themes = [
    {
        key: 'matrix',
        label: 'MATRIX',
        icon: (
            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        ),
    },
    {
        key: 'dark',
        label: 'DARK',
        icon: (
            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        ),
    },
    {
        key: 'calm',
        label: 'LIGHT',
        icon: (
            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        ),
    },
];

export default function ThemeSwitcher() {
    const { theme, setTheme } = useTheme();

    return (
        <div className="flex items-center border border-matrix-green/30 divide-x divide-matrix-green/30">
            {themes.map((t) => (
                <button
                    key={t.key}
                    onClick={() => setTheme(t.key)}
                    className={`px-2.5 py-1.5 text-[10px] font-bold tracking-wider transition-all flex items-center gap-1.5 ${
                        theme === t.key
                            ? 'bg-matrix-green/10 text-matrix-green'
                            : 'text-matrix-green/50 hover:text-matrix-green hover:bg-matrix-green/5'
                    }`}
                    title={t.label}
                >
                    {t.icon}
                    <span className="hidden lg:inline">{t.label}</span>
                </button>
            ))}
        </div>
    );
}
