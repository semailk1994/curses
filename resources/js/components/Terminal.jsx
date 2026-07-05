import React, { useState, useEffect } from 'react';

const Terminal = ({ commands = [], speed = 50 }) => {
    const [displayedLines, setDisplayedLines] = useState([]);
    const [currentLine, setCurrentLine] = useState(0);
    const [currentChar, setCurrentChar] = useState(0);
    const [showCursor, setShowCursor] = useState(true);

    useEffect(() => {
        const cursorInterval = setInterval(() => {
            setShowCursor(prev => !prev);
        }, 500);
        return () => clearInterval(cursorInterval);
    }, []);

    useEffect(() => {
        if (currentLine >= commands.length) return;

        const command = commands[currentLine];
        
        if (currentChar < command.text.length) {
            const timeout = setTimeout(() => {
                setDisplayedLines(prev => {
                    const newLines = [...prev];
                    if (newLines[currentLine]) {
                        newLines[currentLine] = {
                            ...newLines[currentLine],
                            text: command.text.substring(0, currentChar + 1)
                        };
                    } else {
                        newLines[currentLine] = {
                            prompt: command.prompt || '> ',
                            text: command.text.substring(0, currentChar + 1),
                            output: command.output
                        };
                    }
                    return newLines;
                });
                setCurrentChar(prev => prev + 1);
            }, speed);
            return () => clearTimeout(timeout);
        } else {
            const timeout = setTimeout(() => {
                setCurrentLine(prev => prev + 1);
                setCurrentChar(0);
            }, 500);
            return () => clearTimeout(timeout);
        }
    }, [currentLine, currentChar, commands, speed]);

    return (
        <div className="terminal-effect font-mono">
            {displayedLines.map((line, index) => (
                <div key={index} className="mb-2">
                    <span className="text-matrix-green">{line.prompt}</span>
                    <span className="text-matrix-green neon-glow">{line.text}</span>
                    {line.text === line.text && line.output && currentLine > index && (
                        <div className="text-matrix-green/60 mt-1 ml-4">
                            {line.output}
                        </div>
                    )}
                </div>
            ))}
            {currentLine < commands.length && (
                <div className="flex items-center">
                    <span className="text-matrix-green">{commands[currentLine].prompt || '> '}</span>
                    <span className={`w-2 h-4 bg-matrix-green ml-1 ${showCursor ? 'opacity-100' : 'opacity-0'}`}></span>
                </div>
            )}
        </div>
    );
};

export default Terminal;
