import React from 'react';

const MatrixStripes = ({ count = 5, className = '' }) => {
    return (
        <div className={`absolute inset-0 overflow-hidden pointer-events-none ${className}`}>
            {Array.from({ length: count }).map((_, i) => (
                <div
                    key={i}
                    className="absolute w-px bg-gradient-to-b from-transparent via-matrix-green to-transparent opacity-20"
                    style={{
                        left: `${(i + 1) * (100 / (count + 1))}%`,
                        height: '100%',
                        animation: `matrix-scan ${3 + i * 0.5}s linear infinite`,
                        animationDelay: `${i * 0.2}s`,
                    }}
                />
            ))}
        </div>
    );
};

export default MatrixStripes;
