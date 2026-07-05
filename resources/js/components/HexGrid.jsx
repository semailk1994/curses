import React from 'react';

const HexGrid = ({ size = 60, className = '' }) => {
    const hexStyle = {
        '--hex-size': `${size}px`,
        '--hex-color': 'rgba(0, 255, 65, 0.1)',
        '--hex-border': 'rgba(0, 255, 65, 0.3)',
    };

    return (
        <div 
            className={`absolute inset-0 overflow-hidden pointer-events-none opacity-30 ${className}`}
            style={hexStyle}
        >
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="hexagons" width="56.57" height="49" patternUnits="userSpaceOnUse" patternTransform="scale(0.5)">
                        <polygon 
                            points="28.43 0, 56.57 14, 56.57 35, 28.43 49, 0 35, 0 14" 
                            fill="none" 
                            stroke="var(--hex-border)" 
                            strokeWidth="1"
                        />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hexagons)" />
            </svg>
        </div>
    );
};

export default HexGrid;
