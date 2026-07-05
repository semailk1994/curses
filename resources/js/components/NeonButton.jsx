import React from 'react';

const NeonButton = ({ 
    children, 
    onClick, 
    variant = 'green', 
    size = 'md',
    disabled = false,
    className = '',
    ...props 
}) => {
    const variants = {
        green: 'border-matrix-green text-matrix-green hover:bg-matrix-green/10',
        blue: 'border-neon-blue text-neon-blue hover:bg-neon-blue/10',
        purple: 'border-neon-purple text-neon-purple hover:bg-neon-purple/10',
        pink: 'border-cyber-pink text-cyber-pink hover:bg-cyber-pink/10',
    };

    const sizes = {
        sm: 'px-4 py-2 text-xs',
        md: 'px-6 py-3 text-sm',
        lg: 'px-8 py-4 text-base',
    };

    return (
        <button
            onClick={onClick}
            disabled={disabled}
            className={`
                font-bold tracking-widest uppercase
                border-2 transition-all duration-300
                ${variants[variant]}
                ${sizes[size]}
                ${disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'}
                ${className}
            `}
            style={{
                textShadow: variant === 'green' ? '0 0 10px #00ff41' : 
                            variant === 'blue' ? '0 0 10px #00f0ff' :
                            variant === 'purple' ? '0 0 10px #bf00ff' :
                            '0 0 10px #ff0080',
                boxShadow: variant === 'green' ? '0 0 10px rgba(0, 255, 65, 0.3)' :
                          variant === 'blue' ? '0 0 10px rgba(0, 240, 255, 0.3)' :
                          variant === 'purple' ? '0 0 10px rgba(191, 0, 255, 0.3)' :
                          '0 0 10px rgba(255, 0, 128, 0.3)',
            }}
            {...props}
        >
            {children}
        </button>
    );
};

export default NeonButton;
