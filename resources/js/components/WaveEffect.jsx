import React from 'react';

const WaveEffect = ({ className = '' }) => {
    return (
        <div className={`absolute inset-0 overflow-hidden pointer-events-none ${className}`}>
            <svg 
                className="absolute bottom-0 left-0 w-full"
                viewBox="0 0 1440 200" 
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                {/* Wave 1 */}
                <path 
                    d="M0,100 C360,150 720,50 1080,100 C1260,125 1380,75 1440,100 L1440,200 L0,200 Z" 
                    fill="rgba(0, 255, 65, 0.1)"
                >
                    <animate 
                        attributeName="d" 
                        dur="8s" 
                        repeatCount="indefinite"
                        values="
                            M0,100 C360,150 720,50 1080,100 C1260,125 1380,75 1440,100 L1440,200 L0,200 Z;
                            M0,100 C360,50 720,150 1080,100 C1260,75 1380,125 1440,100 L1440,200 L0,200 Z;
                            M0,100 C360,150 720,50 1080,100 C1260,125 1380,75 1440,100 L1440,200 L0,200 Z
                        "
                    />
                </path>
                
                {/* Wave 2 */}
                <path 
                    d="M0,120 C480,80 960,160 1440,120 L1440,200 L0,200 Z" 
                    fill="rgba(0, 240, 255, 0.08)"
                >
                    <animate 
                        attributeName="d" 
                        dur="6s" 
                        repeatCount="indefinite"
                        values="
                            M0,120 C480,80 960,160 1440,120 L1440,200 L0,200 Z;
                            M0,120 C480,160 960,80 1440,120 L1440,200 L0,200 Z;
                            M0,120 C480,80 960,160 1440,120 L1440,200 L0,200 Z
                        "
                    />
                </path>
                
                {/* Wave 3 */}
                <path 
                    d="M0,140 C720,100 1440,180 1440,140 L1440,200 L0,200 Z" 
                    fill="rgba(0, 255, 65, 0.05)"
                >
                    <animate 
                        attributeName="d" 
                        dur="10s" 
                        repeatCount="indefinite"
                        values="
                            M0,140 C720,100 1440,180 1440,140 L1440,200 L0,200 Z;
                            M0,140 C720,180 1440,100 1440,140 L1440,200 L0,200 Z;
                            M0,140 C720,100 1440,180 1440,140 L1440,200 L0,200 Z
                        "
                    />
                </path>
            </svg>
        </div>
    );
};

export default WaveEffect;
