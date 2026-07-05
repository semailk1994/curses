import React from 'react';
import { useTranslation } from 'react-i18next';

const languages = [
    { code: 'az', label: 'AZ', name: 'Azərbaycan' },
    { code: 'ru', label: 'RU', name: 'Русский' },
];

export default function LanguageSwitcher() {
    const { i18n } = useTranslation();
    const currentLang = i18n.language?.split('-')[0] || 'az';

    const changeLang = (code) => {
        i18n.changeLanguage(code);
        localStorage.setItem('lang', code);
    };

    return (
        <div className="flex items-center border border-matrix-green/30 divide-x divide-matrix-green/30">
            {languages.map((lang) => (
                <button
                    key={lang.code}
                    onClick={() => changeLang(lang.code)}
                    className={`px-2.5 py-1.5 text-xs font-bold tracking-wider transition-all ${
                        currentLang === lang.code
                            ? 'bg-matrix-green/10 text-matrix-green'
                            : 'text-matrix-green/50 hover:text-matrix-green hover:bg-matrix-green/5'
                    }`}
                    title={lang.name}
                >
                    {lang.label}
                </button>
            ))}
        </div>
    );
}
