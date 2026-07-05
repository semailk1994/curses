import React, { useEffect, useRef } from 'react';

const DataStream = ({ className = '' }) => {
    const containerRef = useRef(null);

    useEffect(() => {
        const container = containerRef.current;
        if (!container) return;

        const createChar = () => {
            const char = document.createElement('span');
            char.textContent = String.fromCharCode(0x30A0 + Math.random() * 96);
            char.className = 'absolute text-matrix-green/20 text-xs';
            char.style.left = `${Math.random() * 100}%`;
            char.style.animation = `matrix-scan ${3 + Math.random() * 4}s linear infinite`;
            container.appendChild(char);

            setTimeout(() => {
                char.remove();
            }, 7000);
        };

        const interval = setInterval(createChar, 100);

        return () => clearInterval(interval);
    }, []);

    return (
        <div 
            ref={containerRef}
            className={`absolute inset-0 overflow-hidden pointer-events-none ${className}`}
        />
    );
};

export default DataStream;
