import React, { useState, useEffect } from 'react';

const TypewriterText = ({ text, speed = 50, delay = 0, className = '' }) => {
    const [displayedText, setDisplayedText] = useState('');
    const [isTyping, setIsTyping] = useState(false);

    useEffect(() => {
        const startTimeout = setTimeout(() => {
            setIsTyping(true);
        }, delay);

        return () => clearTimeout(startTimeout);
    }, [delay]);

    useEffect(() => {
        if (!isTyping) return;

        let currentIndex = 0;
        const interval = setInterval(() => {
            if (currentIndex < text.length) {
                setDisplayedText(text.substring(0, currentIndex + 1));
                currentIndex++;
            } else {
                clearInterval(interval);
            }
        }, speed);

        return () => clearInterval(interval);
    }, [text, speed, isTyping]);

    return (
        <span className={className}>
            {displayedText}
            {isTyping && displayedText.length < text.length && (
                <span className="animate-pulse">|</span>
            )}
        </span>
    );
};

export default TypewriterText;
