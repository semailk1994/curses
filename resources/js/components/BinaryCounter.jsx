import React, { useState, useEffect } from 'react';

const BinaryCounter = ({ className = '' }) => {
    const [count, setCount] = useState(0);

    useEffect(() => {
        const interval = setInterval(() => {
            setCount(prev => (prev + 1) % 256);
        }, 100);
        return () => clearInterval(interval);
    }, []);

    const binary = count.toString(2).padStart(8, '0');

    return (
        <div className={`font-mono text-matrix-green/60 ${className}`}>
            {binary.split('').map((bit, i) => (
                <span 
                    key={i} 
                    className={`inline-block w-4 text-center ${
                        bit === '1' ? 'text-matrix-green neon-glow' : 'text-matrix-green/30'
                    }`}
                    style={{
                        transition: 'all 0.1s ease',
                    }}
                >
                    {bit}
                </span>
            ))}
        </div>
    );
};

export default BinaryCounter;
