import React from 'react';

const GlitchText = ({ children, className = '', tag: Tag = 'span' }) => {
    return (
        <Tag className={`glitch-text ${className}`} data-text={children}>
            {children}
        </Tag>
    );
};

export default GlitchText;
