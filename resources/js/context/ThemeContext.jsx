import React, { createContext, useContext, useState, useEffect } from 'react';

const ThemeContext = createContext();

export function ThemeProvider({ children }) {
    const [theme, setTheme] = useState(() => {
        const saved = localStorage.getItem('app-theme');
        if (saved) return saved;
        return 'matrix';
    });

    useEffect(() => {
        localStorage.setItem('app-theme', theme);
        const root = document.documentElement;

        root.classList.remove('theme-matrix', 'theme-calm', 'theme-dark');

        if (theme === 'matrix') {
            root.classList.add('theme-matrix');
        } else if (theme === 'calm') {
            root.classList.add('theme-calm');
        } else if (theme === 'dark') {
            root.classList.add('theme-dark');
        }
    }, [theme]);

    const isMatrix = theme === 'matrix';
    const isCalm = theme === 'calm';
    const isDark = theme === 'dark';

    return (
        <ThemeContext.Provider value={{
            theme,
            isMatrix,
            isCalm,
            isDark,
            setTheme,
            toggleTheme: () => setTheme(prev => prev === 'matrix' ? 'calm' : prev === 'calm' ? 'dark' : 'matrix'),
        }}>
            {children}
        </ThemeContext.Provider>
    );
}

export const useTheme = () => useContext(ThemeContext);
