import React from 'react';

const MatrixLoader = ({ size = 'md', text = 'ЗАГРУЗКА...' }) => {
    const sizeClasses = {
        sm: 'w-6 h-6',
        md: 'w-10 h-10',
        lg: 'w-16 h-16',
    };

    return (
        <div className="flex flex-col items-center justify-center gap-4">
            <div className={`${sizeClasses[size]} relative`}>
                {/* Outer ring */}
                <div className="absolute inset-0 border-2 border-matrix-green/30 rounded-full"></div>
                {/* Spinning ring */}
                <div className="absolute inset-0 border-2 border-transparent border-t-matrix-green rounded-full animate-spin"></div>
                {/* Inner glow */}
                <div className="absolute inset-2 bg-matrix-green/20 rounded-full animate-pulse"></div>
            </div>
            {text && (
                <p className="text-matrix-green/60 text-sm font-bold tracking-widest animate-matrix-flicker">
                    {text}
                </p>
            )}
        </div>
    );
};

export default MatrixLoader;
