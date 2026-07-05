import React from 'react';

const ScanLine = ({ className = '' }) => {
    return (
        <div className={`absolute inset-0 pointer-events-none overflow-hidden ${className}`}>
            <div 
                className="absolute w-full h-px bg-gradient-to-r from-transparent via-matrix-green to-transparent opacity-30"
                style={{
                    animation: 'matrix-scan 4s linear infinite',
                }}
            />
        </div>
    );
};

export default ScanLine;
