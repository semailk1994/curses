import React from 'react';

const GridLines = ({ className = '' }) => {
    return (
        <div className={`absolute inset-0 overflow-hidden pointer-events-none ${className}`}>
            {/* Horizontal lines */}
            {Array.from({ length: 20 }).map((_, i) => (
                <div
                    key={`h-${i}`}
                    className="absolute w-full h-px bg-gradient-to-r from-transparent via-matrix-green/10 to-transparent"
                    style={{
                        top: `${(i + 1) * 5}%`,
                    }}
                />
            ))}
            
            {/* Vertical lines */}
            {Array.from({ length: 20 }).map((_, i) => (
                <div
                    key={`v-${i}`}
                    className="absolute h-full w-px bg-gradient-to-b from-transparent via-matrix-green/10 to-transparent"
                    style={{
                        left: `${(i + 1) * 5}%`,
                    }}
                />
            ))}
        </div>
    );
};

export default GridLines;
