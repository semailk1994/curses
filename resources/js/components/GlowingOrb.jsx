import React from 'react';

const GlowingOrb = ({ 
    color = '#00ff41', 
    size = 100, 
    className = '',
    animate = true 
}) => {
    return (
        <div 
            className={`absolute rounded-full blur-3xl ${animate ? 'animate-pulse' : ''} ${className}`}
            style={{
                width: `${size}px`,
                height: `${size}px`,
                background: `radial-gradient(circle, ${color}40 0%, transparent 70%)`,
                boxShadow: `0 0 ${size / 2}px ${color}20`,
            }}
        />
    );
};

export default GlowingOrb;
