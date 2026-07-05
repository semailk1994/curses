import React from 'react';

const RadarGrid = ({ className = '' }) => {
    return (
        <div className={`absolute inset-0 overflow-hidden pointer-events-none opacity-20 ${className}`}>
            <svg 
                width="100%" 
                height="100%" 
                viewBox="0 0 100 100" 
                preserveAspectRatio="xMidYMid slice"
                xmlns="http://www.w3.org/2000/svg"
            >
                {/* Concentric circles */}
                {[20, 40, 60, 80].map((r, i) => (
                    <circle
                        key={i}
                        cx="50"
                        cy="50"
                        r={r}
                        fill="none"
                        stroke="#00ff41"
                        strokeWidth="0.5"
                        opacity={0.3 - i * 0.05}
                    />
                ))}
                
                {/* Cross lines */}
                <line x1="50" y1="0" x2="50" y2="100" stroke="#00ff41" strokeWidth="0.5" opacity="0.3" />
                <line x1="0" y1="50" x2="100" y2="50" stroke="#00ff41" strokeWidth="0.5" opacity="0.3" />
                <line x1="0" y1="0" x2="100" y2="100" stroke="#00ff41" strokeWidth="0.5" opacity="0.2" />
                <line x1="100" y1="0" x2="0" y2="100" stroke="#00ff41" strokeWidth="0.5" opacity="0.2" />
                
                {/* Rotating line */}
                <line 
                    x1="50" 
                    y1="50" 
                    x2="50" 
                    y2="0" 
                    stroke="#00ff41" 
                    strokeWidth="1"
                    opacity="0.5"
                >
                    <animateTransform
                        attributeName="transform"
                        type="rotate"
                        from="0 50 50"
                        to="360 50 50"
                        dur="4s"
                        repeatCount="indefinite"
                    />
                </line>
            </svg>
        </div>
    );
};

export default RadarGrid;
