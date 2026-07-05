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

        root.classList.remove('theme-matrix', 'theme-calm');

        if (theme === 'matrix') {
            root.classList.add('theme-matrix');
        } else {
            root.classList.add('theme-calm');
        }
    }, [theme]);

    const isMatrix = theme === 'matrix';
    const isCalm = theme === 'calm';

    return (
        <ThemeContext.Provider value={{
            theme,
            isMatrix,
            isCalm,
            setTheme,
            toggleTheme: () => setTheme(prev => prev === 'matrix' ? 'calm' : 'matrix'),
        }}>
            {children}
        </ThemeContext.Provider>
    );
}

export const useTheme = () => useContext(ThemeContext);
