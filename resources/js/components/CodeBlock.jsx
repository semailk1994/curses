import React, { useState } from 'react';

const CodeBlock = ({ code, language = 'javascript', showLineNumbers = true }) => {
    const [copied, setCopied] = useState(false);

    const handleCopy = () => {
        navigator.clipboard.writeText(code);
        setCopied(true);
        setTimeout(() => setCopied(false), 2000);
    };

    const lines = code.split('\n');

    return (
        <div className="card-matrix overflow-hidden">
            {/* Header */}
            <div className="flex items-center justify-between px-4 py-2 border-b border-matrix-green/20 bg-matrix-green/5">
                <div className="flex items-center space-x-2">
                    <div className="flex space-x-1">
                        <div className="w-3 h-3 rounded-full bg-cyber-pink"></div>
                        <div className="w-3 h-3 rounded-full bg-warning"></div>
                        <div className="w-3 h-3 rounded-full bg-matrix-green"></div>
                    </div>
                    <span className="text-xs text-matrix-green/60 font-bold tracking-wider uppercase">
                        {language}
                    </span>
                </div>
                <button
                    onClick={handleCopy}
                    className="text-xs text-matrix-green/60 hover:text-matrix-green transition-colors"
                >
                    {copied ? 'KOPEKLENDI!' : 'KOPEKLE'}
                </button>
            </div>

            {/* Code */}
            <div className="p-4 overflow-x-auto">
                <pre className="text-sm">
                    {lines.map((line, index) => (
                        <div key={index} className="flex">
                            {showLineNumbers && (
                                <span className="text-matrix-green/30 w-8 flex-shrink-0 select-none text-right mr-4">
                                    {index + 1}
                                </span>
                            )}
                            <span className="text-matrix-green">{line}</span>
                        </div>
                    ))}
                </pre>
            </div>
        </div>
    );
};

export default CodeBlock;
