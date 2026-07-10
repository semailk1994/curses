import React, { useRef, useEffect, useCallback } from 'react';
import { useTheme } from '../context/ThemeContext';

const SNIPPETS = [
  [
    'import { useState, useEffect } from "react";',
    'import { motion } from "framer-motion";',
    '',
    'export function App() {',
    '  const [count, setCount] = useState(0);',
    '',
    '  useEffect(() => {',
    '    document.title = `Clicks: ${count}`;',
    '  }, [count]);',
    '',
    '  return (',
    '    <motion.div',
    '      initial={{ opacity: 0 }}',
    '      animate={{ opacity: 1 }}',
    '    >',
    '      <h1>Hello World</h1>',
    '      <button onClick={() => setCount(c => c + 1)}>',
    '        Count: {count}',
    '      </button>',
    '    </motion.div>',
    '  );',
    '}',
  ],
  [
    'interface Course {',
    '  id: string;',
    '  title: string;',
    '  level: "beginner" | "advanced";',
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
  [
    'from dataclasses import dataclass',
    'from typing import List, Optional',
    '',
    '@dataclass',
    'class Task:',
    '    title: str',
    '    done: bool = False',
    '',
    'class TodoList:',
    '    def __init__(self):',
    '        self.tasks: List[Task] = []',
    '',
    '    def add(self, title: str) -> None:',
    '        self.tasks.append(Task(title))',
    '',
    '    def complete(self, index: int):',
    '        if 0 <= index < len(self.tasks):',
    '            self.tasks[index].done = True',
    '            return self.tasks[index]',
    '        return None',
  ],
  [
    'use std::collections::HashMap;',
    '',
    '#[derive(Debug)]',
    'struct Cache<V: Clone> {',
    '    store: HashMap<String, V>,',
    '}',
    '',
    'impl<V: Clone> Cache<V> {',
    '    fn new() -> Self {',
    '        Self {',
    '            store: HashMap::new(),',
    '        }',
    '    }',
    '',
    '    fn get(&self, key: &str) -> Option<V> {',
    '        self.store.get(key).cloned()',
    '    }',
    '}',
  ],
];

const TOKENS = new Set([
  'import','from','export','default','function','const','let','var','return',
  'if','else','for','while','try','catch','finally','async','await','class',
  'extends','new','this','interface','type','enum','struct','impl','fn','use',
  'mod','pub','self','mut','ref','where','loop','match','def','with','as','is',
  'true','false','null','undefined','None','True','False',
]);

const COLORS = {
  matrix: {
    kw: '#ff0080', str: '#ffaa00', cmt: 'rgba(0,255,65,0.4)',
    fn: '#39ff14', num: '#00f0ff', ty: '#00f0ff',
    text: 'rgba(0,255,65,0.55)', lineNum: 'rgba(0,255,65,0.2)',
    activeBg: 'rgba(0,255,65,0.06)', activeNum: 'rgba(0,255,65,0.45)',
    cursor: '#00ff41', glow: 'rgba(0,255,65,0.5)',
    bodyBg: 'rgba(0,10,0,0.9)', headerBg: 'rgba(0,20,0,0.95)',
    border: 'rgba(0,255,65,0.15)', dot1: '#ff5f57', dot2: '#febc2e', dot3: '#28c840',
  },
  calm: {
    kw: '#c084fc', str: '#86efac', cmt: '#64748b',
    fn: '#67e8f9', num: '#fbbf24', ty: '#67e8f9',
    text: 'rgba(226,232,240,0.6)', lineNum: 'rgba(148,163,184,0.3)',
    activeBg: 'rgba(99,102,241,0.06)', activeNum: 'rgba(148,163,184,0.55)',
    cursor: '#818cf8', glow: 'rgba(129,140,248,0.5)',
    bodyBg: '#0f172a', headerBg: '#1e293b',
    border: 'rgba(255,255,255,0.08)', dot1: '#ff5f57', dot2: '#febc2e', dot3: '#28c840',
  },
  dark: {
    kw: '#c084fc', str: '#86efac', cmt: '#475569',
    fn: '#67e8f9', num: '#fbbf24', ty: '#67e8f9',
    text: 'rgba(226,232,240,0.55)', lineNum: 'rgba(148,163,184,0.25)',
    activeBg: 'rgba(34,211,238,0.06)', activeNum: 'rgba(148,163,184,0.5)',
    cursor: '#22d3ee', glow: 'rgba(34,211,238,0.5)',
    bodyBg: '#0a0e17', headerBg: '#111827',
    border: 'rgba(148,163,184,0.12)', dot1: '#ff5f57', dot2: '#febc2e', dot3: '#28c840',
  },
};

function tokenize(text, colors) {
  if (!text) return [{ t: ' ', c: colors.text }];
  const out = [];
  let i = 0;
  while (i < text.length) {
    if (text[i] === ' ' || text[i] === '\t') {
      let ws = '';
      while (i < text.length && (text[i] === ' ' || text[i] === '\t')) { ws += text[i]; i++; }
      out.push({ t: ws, c: colors.text });
      continue;
    }
    if (text[i] === '"' || text[i] === "'" || text[i] === '`') {
      const q = text[i]; let s = q; i++;
      while (i < text.length && text[i] !== q) { s += text[i]; i++; }
      if (i < text.length) { s += text[i]; i++; }
      out.push({ t: s, c: colors.str });
      continue;
    }
    if (text[i] === '/' && text[i+1] === '/') { out.push({ t: text.slice(i), c: colors.cmt }); break; }
    if (text[i] === '#') { out.push({ t: text.slice(i), c: colors.cmt }); break; }
    if (/[a-zA-Z_]/.test(text[i])) {
      let w = '';
      while (i < text.length && /[a-zA-Z0-9_]/.test(text[i])) { w += text[i]; i++; }
      const c = TOKENS.has(w) ? colors.kw : (i < text.length && text[i] === '(' ? colors.fn : colors.text);
      out.push({ t: w, c });
      continue;
    }
    if (/[0-9]/.test(text[i])) {
      let n = '';
      while (i < text.length && /[0-9.]/.test(text[i])) { n += text[i]; i++; }
      out.push({ t: n, c: colors.num });
      continue;
    }
    out.push({ t: text[i], c: colors.text });
    i++;
  }
  return out;
}

export default function CodeTypingAnimation({ className = '' }) {
  const canvasRef = useRef(null);
  const { theme } = useTheme();
  const stateRef = useRef({
    lines: [], snippetIdx: 0, lineIdx: 0, charIdx: 0,
    visibleCount: 0, deleting: false, delTarget: 0,
    lastTs: 0, delay: 0, thought: 0, mistake: false,
    animId: null, started: false,
  });

  const getColors = useCallback(() => COLORS[theme] || COLORS.matrix, [theme]);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const s = stateRef.current;
    s.lines = []; s.snippetIdx = 0; s.lineIdx = 0; s.charIdx = 0;
    s.visibleCount = 0; s.deleting = false; s.lastTs = 0; s.started = true;

    const fontSize = 12.5;
    const lineH = fontSize * 1.7;
    const padL = 14, padT = 12, headerH = 36;
    let W, H, maxLines;

    function resize() {
      const r = canvas.parentElement.getBoundingClientRect();
      const dpr = window.devicePixelRatio || 1;
      W = r.width; H = r.height;
      canvas.width = W * dpr; canvas.height = H * dpr;
      canvas.style.width = W + 'px'; canvas.style.height = H + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      maxLines = Math.floor((H - headerH - padT * 2) / lineH);
    }
    resize();
    window.addEventListener('resize', resize);

    const rand = (a, b) => Math.floor(Math.random() * (b - a + 1)) + a;

    function typeDelay(ch) {
      if (s.thought > 0) { s.thought--; return 160 + Math.random() * 300; }
      if (ch === ' ') return 20 + Math.random() * 30;
      if ('(){}[];,'.includes(ch)) return 30 + Math.random() * 45;
      return 38 + Math.random() * 65;
    }

    function drawHeader(colors) {
      ctx.fillStyle = colors.headerBg;
      ctx.fillRect(0, 0, W, headerH);
      ctx.fillStyle = colors.border;
      ctx.fillRect(0, headerH, W, 1);

      // Traffic lights
      const cy = headerH / 2;
      [[14, colors.dot1], [28, colors.dot2], [42, colors.dot3]].forEach(([x, c]) => {
        ctx.beginPath(); ctx.arc(x, cy, 4.5, 0, Math.PI * 2);
        ctx.fillStyle = c; ctx.fill();
      });

      // Filename
      const names = ['App.tsx', 'api.ts', 'main.py', 'cache.rs'];
      ctx.font = `11px "JetBrains Mono", "Fira Code", monospace`;
      ctx.fillStyle = colors.text.replace(/[\d.]+\)$/, '0.35)');
      ctx.textAlign = 'left';
      ctx.fillText(names[s.snippetIdx % names.length], 58, cy + 4);
    }

    function tick(ts) {
      if (!s.lastTs) s.lastTs = ts;
      const dt = ts - s.lastTs;
      if (dt < s.delay) { s.animId = requestAnimationFrame(tick); return; }
      s.lastTs = ts;

      const colors = getColors();
      const snippet = SNIPPETS[s.snippetIdx % SNIPPETS.length];

      // Deletion
      if (s.deleting) {
        if (s.delTarget > 0 && s.lines.length > 0) {
          const last = s.lines[s.lines.length - 1];
          if (last.length > 0) { s.lines[s.lines.length - 1] = last.slice(0, -1); }
          else { s.lines.pop(); s.visibleCount--; }
          s.delTarget--;
          s.delay = 8 + Math.random() * 12;
        } else {
          s.deleting = false;
          s.snippetIdx++; s.lineIdx = 0; s.charIdx = 0;
          s.delay = 350 + Math.random() * 700;
        }
        s.animId = requestAnimationFrame(tick);
        return;
      }

      // Done with snippet
      if (s.lineIdx >= snippet.length) {
        s.deleting = true;
        s.delTarget = rand(4, 9);
        s.delay = 180 + Math.random() * 350;
        s.animId = requestAnimationFrame(tick);
        return;
      }

      const lineText = snippet[s.lineIdx];

      // Thought pause
      if (s.thought === 0 && Math.random() < 0.035) {
        s.thought = rand(3, 7); s.delay = 80;
        s.animId = requestAnimationFrame(tick);
        return;
      }

      // Mistake correction
      if (s.mistake) {
        const last = s.lines[s.lines.length - 1];
        if (last !== undefined) { s.lines[s.lines.length - 1] = last.slice(0, -1); }
        s.mistake = false;
        s.delay = 25 + Math.random() * 35;
        s.animId = requestAnimationFrame(tick);
        return;
      }

      // New line
      if (s.charIdx === 0) {
        s.lines.push('');
        s.visibleCount++;
      }

      if (s.charIdx < lineText.length) {
        let ch = lineText[s.charIdx];
        // Occasional typo
        if (s.charIdx > 0 && s.charIdx < lineText.length - 1 && Math.random() < 0.028) {
          ch = 'abcdefghijklmnopqrstuvwxyz'[rand(0, 25)];
          s.mistake = true;
        }
        s.lines[s.lines.length - 1] += ch;
        s.charIdx++;
        if (Math.random() < 0.045) s.thought = rand(2, 5);
        s.delay = typeDelay(ch);
      } else {
        s.lineIdx++; s.charIdx = 0;
        s.delay = rand(25, 85);
      }

      // Trim old lines
      if (s.lines.length > maxLines) {
        s.lines.splice(0, s.lines.length - maxLines);
      }

      // --- RENDER ---
      ctx.clearRect(0, 0, W, H);
      drawHeader(colors);

      ctx.font = `${fontSize}px "JetBrains Mono","Fira Code","SF Mono",Consolas,monospace`;
      const visible = s.lines.slice(-maxLines);

      visible.forEach((line, i) => {
        const y = headerH + padT + i * lineH;
        const globalIdx = s.visibleCount - visible.length + i;
        const isActive = (s.lines.length - visible.length + i) === s.lines.length - 1 && !s.deleting;
        const lineNum = String(globalIdx + 1).padStart(3, ' ');

        // Line number
        ctx.textAlign = 'right';
        ctx.fillStyle = isActive ? colors.activeNum : colors.lineNum;
        ctx.fillText(lineNum, padL + 28, y + fontSize);

        // Active line highlight
        if (isActive) {
          ctx.fillStyle = colors.activeBg;
          ctx.fillRect(0, y - 1, W, lineH + 2);
        }

        // Tokenized code
        const tokens = tokenize(line, colors);
        let x = padL + 38;
        ctx.textAlign = 'left';
        tokens.forEach(tok => {
          ctx.fillStyle = isActive
            ? tok.c.replace(/[\d.]+\)$/, m => Math.min(parseFloat(m) * 2.5, 0.45).toFixed(2) + ')')
            : tok.c;
          ctx.fillText(tok.t, x, y + fontSize);
          x += ctx.measureText(tok.t).width;
        });

        // Cursor
        if (isActive) {
          const blink = Math.sin(ts / 380) > 0;
          if (blink) {
            ctx.shadowColor = colors.glow;
            ctx.shadowBlur = 10;
            ctx.fillStyle = colors.cursor;
            ctx.fillRect(x + 2, y + 2, 1.5, fontSize - 2);
            ctx.shadowBlur = 0;
          }
        }
      });

      s.animId = requestAnimationFrame(tick);
    }

    s.animId = requestAnimationFrame(tick);

    return () => {
      if (s.animId) cancelAnimationFrame(s.animId);
      window.removeEventListener('resize', resize);
    };
  }, [theme, getColors]);

  return (
    <div className={`relative overflow-hidden rounded-xl ${className}`} style={{ width: '100%', maxWidth: 520 }}>
      <canvas
        ref={canvasRef}
        className="w-full block"
        style={{ height: 380 }}
      />
    </div>
  );
}
