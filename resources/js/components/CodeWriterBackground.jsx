import React, { useRef, useEffect, useCallback } from 'react';
import { useTheme } from '../context/ThemeContext';

const CODE_SNIPPETS = [
  // JavaScript / React
  [
    'import { useState, useEffect } from "react";',
    'import { motion } from "framer-motion";',
    '',
    'export function useCourses(filter) {',
    '  const [courses, setCourses] = useState([];',
    '  const [loading, setLoading] = useState(true);',
    '',
    '  useEffect(() => {',
    '    async function fetchCourses() {',
    '      try {',
    '        const res = await fetch("/api/courses");',
    '        const data = await res.json();',
    '        setCourses(data);',
    '      } catch (err) {',
    '        console.error("Fetch failed:", err);',
    '      } finally {',
    '        setLoading(false);',
    '      }',
    '    }',
    '    fetchCourses();',
    '  }, [filter]);',
    '',
    '  return { courses, loading };',
    '}',
  ],
  // TypeScript
  [
    'interface Course {',
    '  id: string;',
    '  title: string;',
    '  level: "beginner" | "intermediate" | "advanced";',
    '  lessons: Lesson[];',
    '}',
    '',
    'function filterCourses(',
    '  courses: Course[],',
    '  query: string',
    '): Course[] {',
    '  const lower = query.toLowerCase();',
    '  return courses.filter(c =>',
    '    c.title.toLowerCase().includes(lower)',
    '  );',
    '}',
    '',
    'export default filterCourses;',
  ],
  // React component
  [
    'function LessonCard({ lesson, onComplete }) {',
    '  const [progress, setProgress] = useState(0);',
    '  const [isComplete, setIsComplete] = useState(false);',
    '',
    '  const handleClick = async () => {',
    '    setProgress(100);',
    '    setIsComplete(true);',
    '    await onComplete(lesson.id);',
    '  };',
    '',
    '  return (',
    '    <div className="lesson-card">',
    '      <h3>{lesson.title}</h3>',
    '      <span>{lesson.duration} min</span>',
    '      <button onClick={handleClick}>',
    '        {isComplete ? "Done" : "Start"}',
    '      </button>',
    '    </div>',
    '  );',
    '}',
  ],
  // Python
  [
    'from dataclasses import dataclass',
    'from typing import List, Optional',
    '',
    '@dataclass',
    'class Student:',
    '    name: str',
    '    score: float',
    '    enrolled: bool = True',
    '',
    'def rank_students(students: List[Student]):',
    '    ranked = sorted(',
    '        students,',
    '        key=lambda s: -s.score',
    '    )',
    '    for i, s in enumerate(ranked, 1):',
    '        print(f"{i}. {s.name} - {s.score}")',
    '    return ranked',
  ],
];

const COLORS = {
  matrix: {
    bg: '#050505',
    text: 'rgba(0, 255, 65, 0.08)',
    textActive: 'rgba(0, 255, 65, 0.18)',
    lineNum: 'rgba(0, 255, 65, 0.06)',
    cursor: '#00ff41',
    cursorGlow: 'rgba(0, 255, 65, 0.3)',
    keyword: 'rgba(192, 132, 252, 0.12)',
    string: 'rgba(134, 239, 172, 0.10)',
    comment: 'rgba(71, 85, 105, 0.08)',
    func: 'rgba(103, 232, 249, 0.10)',
  },
  calm: {
    bg: '#f8fafc',
    text: 'rgba(30, 41, 59, 0.07)',
    textActive: 'rgba(30, 41, 59, 0.14)',
    lineNum: 'rgba(30, 41, 59, 0.05)',
    cursor: '#0891b2',
    cursorGlow: 'rgba(8, 145, 178, 0.25)',
    keyword: 'rgba(124, 58, 237, 0.08)',
    string: 'rgba(5, 150, 105, 0.08)',
    comment: 'rgba(148, 163, 184, 0.10)',
    func: 'rgba(8, 145, 178, 0.08)',
  },
  dark: {
    bg: '#0a0e17',
    text: 'rgba(226, 232, 240, 0.07)',
    textActive: 'rgba(226, 232, 240, 0.15)',
    lineNum: 'rgba(148, 163, 184, 0.06)',
    cursor: '#22d3ee',
    cursorGlow: 'rgba(34, 211, 238, 0.3)',
    keyword: 'rgba(192, 132, 252, 0.10)',
    string: 'rgba(134, 239, 172, 0.08)',
    comment: 'rgba(71, 85, 105, 0.08)',
    func: 'rgba(103, 232, 249, 0.08)',
  },
};

function getKeywords() {
  return new Set([
    'import', 'from', 'export', 'default', 'function', 'const', 'let',
    'var', 'return', 'if', 'else', 'for', 'while', 'try', 'catch',
    'finally', 'async', 'await', 'class', 'extends', 'new', 'this',
    'interface', 'type', 'def', 'async', 'await', 'yield', 'return',
    'true', 'false', 'null', 'undefined', 'None', 'True', 'False',
  ]);
}

function tokenizeLine(text, colors) {
  if (!text) return [{ text: ' ', color: colors.text }];

  const tokens = [];
  const keywords = getKeywords();
  let i = 0;

  while (i < text.length) {
    // Whitespace
    if (text[i] === ' ' || text[i] === '\t') {
      let ws = '';
      while (i < text.length && (text[i] === ' ' || text[i] === '\t')) {
        ws += text[i];
        i++;
      }
      tokens.push({ text: ws, color: colors.text });
      continue;
    }

    // Strings
    if (text[i] === '"' || text[i] === "'" || text[i] === '`') {
      const quote = text[i];
      let str = quote;
      i++;
      while (i < text.length && text[i] !== quote) {
        str += text[i];
        i++;
      }
      if (i < text.length) { str += text[i]; i++; }
      tokens.push({ text: str, color: colors.string });
      continue;
    }

    // Comments
    if (text[i] === '/' && text[i + 1] === '/') {
      tokens.push({ text: text.slice(i), color: colors.comment });
      break;
    }
    if (text[i] === '#') {
      tokens.push({ text: text.slice(i), color: colors.comment });
      break;
    }

    // Words (keywords, identifiers)
    if (/[a-zA-Z_]/.test(text[i])) {
      let word = '';
      while (i < text.length && /[a-zA-Z0-9_]/.test(text[i])) {
        word += text[i];
        i++;
      }
      const color = keywords.has(word) ? colors.keyword
        : (i < text.length && text[i] === '(') ? colors.func
        : colors.text;
      tokens.push({ text: word, color });
      continue;
    }

    // Numbers
    if (/[0-9]/.test(text[i])) {
      let num = '';
      while (i < text.length && /[0-9.]/.test(text[i])) {
        num += text[i];
        i++;
      }
      tokens.push({ text: num, color: colors.string });
      continue;
    }

    // Operators and other chars
    tokens.push({ text: text[i], color: colors.text });
    i++;
  }

  return tokens;
}

export default function CodeWriterBackground({ opacity = 0.6, className = '' }) {
  const canvasRef = useRef(null);
  const { theme } = useTheme();
  const stateRef = useRef({
    lines: [],
    currentSnippet: 0,
    currentLine: 0,
    currentChar: 0,
    linesVisible: 0,
    maxVisibleLines: 0,
    deleting: false,
    deleteCount: 0,
    lastTime: 0,
    typingDelay: 0,
    animId: null,
    thoughtPause: 0,
    mistakeMode: false,
    mistakeChar: '',
  });

  const getColors = useCallback(() => {
    return COLORS[theme] || COLORS.matrix;
  }, [theme]);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let dpr = window.devicePixelRatio || 1;
    let width, height;
    const fontSize = 13;
    const lineHeight = 1.75;
    const lineH = fontSize * lineHeight;
    const padLeft = 20;
    const padTop = 16;

    function resize() {
      dpr = window.devicePixelRatio || 1;
      const rect = canvas.parentElement.getBoundingClientRect();
      width = rect.width;
      height = rect.height;
      canvas.width = width * dpr;
      canvas.height = height * dpr;
      canvas.style.width = width + 'px';
      canvas.style.height = height + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      stateRef.current.maxVisibleLines = Math.floor((height - padTop * 2) / lineH);
    }

    resize();
    window.addEventListener('resize', resize);

    const state = stateRef.current;
    const snippet = CODE_SNIPPETS[state.currentSnippet % CODE_SNIPPETS.length];

    function randomBetween(min, max) {
      return Math.floor(Math.random() * (max - min + 1)) + min;
    }

    function getTypeDelay(char) {
      if (state.thoughtPause > 0) {
        state.thoughtPause--;
        return 180 + Math.random() * 320;
      }
      if (char === ' ') return 25 + Math.random() * 35;
      if ('(){}[];,'.includes(char)) return 35 + Math.random() * 50;
      if ('=<>!&|'.includes(char)) return 40 + Math.random() * 60;
      return 45 + Math.random() * 75;
    }

    function tick(timestamp) {
      if (!state.lastTime) state.lastTime = timestamp;
      const delta = timestamp - state.lastTime;

      if (delta < state.typingDelay) {
        state.animId = requestAnimationFrame(tick);
        return;
      }
      state.lastTime = timestamp;

      const colors = getColors();
      const currentSnippet = CODE_SNIPPETS[state.currentSnippet % CODE_SNIPPETS.length];

      // Deletion phase
      if (state.deleting) {
        if (state.deleteCount > 0 && state.lines.length > 0) {
          const lastLine = state.lines[state.lines.length - 1];
          if (lastLine.text.length > 0) {
            lastLine.text = lastLine.text.slice(0, -1);
          } else {
            state.lines.pop();
            state.linesVisible--;
          }
          state.deleteCount--;
          state.typingDelay = 10 + Math.random() * 15;
        } else {
          state.deleting = false;
          state.currentSnippet++;
          state.currentLine = 0;
          state.currentChar = 0;
          state.typingDelay = 400 + Math.random() * 800;
        }
        state.animId = requestAnimationFrame(tick);
        return;
      }

      // Typing phase
      if (state.currentLine >= currentSnippet.length) {
        // Done with snippet — start deleting some lines
        state.deleting = true;
        state.deleteCount = randomBetween(4, 10);
        state.typingDelay = 200 + Math.random() * 400;
        state.animId = requestAnimationFrame(tick);
        return;
      }

      const lineText = currentSnippet[state.currentLine];

      // Occasional thinking pause
      if (state.thoughtPause === 0 && Math.random() < 0.03) {
        state.thoughtPause = randomBetween(3, 8);
        state.typingDelay = 100;
        state.animId = requestAnimationFrame(tick);
        return;
      }

      // Mistake simulation
      if (state.mistakeMode) {
        const lastLine = state.lines[state.lines.length - 1];
        if (lastLine) {
          lastLine.text = lastLine.text.slice(0, -1);
          state.mistakeMode = false;
          state.typingDelay = 30 + Math.random() * 40;
          state.animId = requestAnimationFrame(tick);
          return;
        }
      }

      if (state.currentChar === 0) {
        // Start new line
        state.lines.push({ text: '', active: true });
        // Deactivate previous line
        if (state.lines.length > 1) {
          state.lines[state.lines.length - 2].active = false;
        }
        state.linesVisible++;
      }

      const currentLineObj = state.lines[state.lines.length - 1];

      if (state.currentChar < lineText.length) {
        // Type a character
        let char = lineText[state.currentChar];

        // Occasional typo
        if (state.currentChar > 0 && state.currentChar < lineText.length - 1 && Math.random() < 0.025) {
          const wrongChars = 'abcdefghijklmnopqrstuvwxyz';
          char = wrongChars[Math.floor(Math.random() * wrongChars.length)];
          state.mistakeMode = true;
          state.mistakeChar = char;
        }

        currentLineObj.text += char;
        state.currentChar++;

        // Occasional longer pause mid-line
        if (Math.random() < 0.04) {
          state.thoughtPause = randomBetween(2, 5);
        }

        state.typingDelay = getTypeDelay(char);
      } else {
        // Line complete
        currentLineObj.active = false;
        state.currentLine++;
        state.currentChar = 0;
        state.typingDelay = randomBetween(30, 100);

        // Scroll if too many lines
        if (state.lines.length > state.maxVisibleLines) {
          const excess = state.lines.length - state.maxVisibleLines;
          state.lines.splice(0, excess);
        }
      }

      // --- RENDER ---
      ctx.clearRect(0, 0, width, height);

      const visibleLines = state.lines.slice(-state.maxVisibleLines);

      visibleLines.forEach((line, i) => {
        const y = padTop + i * lineH;
        const lineNum = String(state.linesVisible - visibleLines.length + i + 1).padStart(3, ' ');

        // Line number
        ctx.font = `${fontSize}px "JetBrains Mono", "Fira Code", "SF Mono", Consolas, monospace`;
        ctx.fillStyle = line.active ? colors.textActive : colors.lineNum;
        ctx.textAlign = 'right';
        ctx.fillText(lineNum, padLeft + 30, y + fontSize);

        // Code text — render each token
        const tokens = tokenizeLine(line.text, colors);
        let x = padLeft + 42;
        ctx.textAlign = 'left';

        tokens.forEach(token => {
          ctx.fillStyle = line.active ? token.color.replace(/[\d.]+\)$/, (m) => {
            const v = parseFloat(m);
            return Math.min(v * 2.2, 0.35).toFixed(2) + ')';
          }) : token.color;
          ctx.fillText(token.text, x, y + fontSize);
          x += ctx.measureText(token.text).width;
        });

        // Cursor on active line
        if (line.active) {
          const cursorX = x + 2;
          const cursorY = y + 2;
          const blink = Math.sin(timestamp / 400) > 0;

          if (blink) {
            ctx.shadowColor = colors.cursorGlow;
            ctx.shadowBlur = 8;
            ctx.fillStyle = colors.cursor;
            ctx.fillRect(cursorX, cursorY, 2, fontSize - 2);
            ctx.shadowBlur = 0;
          }
        }
      });

      state.animId = requestAnimationFrame(tick);
    }

    state.animId = requestAnimationFrame(tick);

    return () => {
      if (state.animId) cancelAnimationFrame(state.animId);
      window.removeEventListener('resize', resize);
    };
  }, [theme, getColors]);

  return (
    <canvas
      ref={canvasRef}
      className={`absolute inset-0 pointer-events-none ${className}`}
      style={{ opacity }}
    />
  );
}
