import React from 'react';

const CornerDecorations = ({ className = '' }) => {
    return (
        <div className={`absolute inset-0 pointer-events-none ${className}`}>
            {/* Top-left corner */}
            <div className="absolute top-4 left-4">
                <div className="w-8 h-px bg-matrix-green/50"></div>
                <div className="w-px h-8 bg-matrix-green/50"></div>
            </div>
            
            {/* Top-right corner */}
            <div className="absolute top-4 right-4">
                <div className="w-8 h-px bg-matrix-green/50 ml-auto"></div>
                <div className="w-px h-8 bg-matrix-green/50 ml-auto"></div>
            </div>
            
            {/* Bottom-left corner */}
            <div className="absolute bottom-4 left-4">
                <div className="w-px h-8 bg-matrix-green/50"></div>
                <div className="w-8 h-px bg-matrix-green/50"></div>
            </div>
            
            {/* Bottom-right corner */}
            <div className="absolute bottom-4 right-4">
                <div className="w-px h-8 bg-matrix-green/50 ml-auto"></div>
                <div className="w-8 h-px bg-matrix-green/50 ml-auto"></div>
            </div>
        </div>
    );
};

export default CornerDecorations;
