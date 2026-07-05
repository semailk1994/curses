import React, { useState, useEffect, useCallback, useRef } from 'react';
import { useTheme } from '../context/ThemeContext';
import api from '../utils/api';

const LANG_COLORS = {
    php: { bg: '#2d2b55', text: '#8892BE', label: 'PHP' },
    javascript: { bg: '#f7df1e', text: '#000', label: 'JS' },
    python: { bg: '#3776AB', text: '#fff', label: 'Python' },
};

export default function ExerciseTrainer({ exerciseId, lessonSlug, onPassed }) {
    const { isMatrix } = useTheme();
    const [exercise, setExercise] = useState(null);
    const [testResults, setTestResults] = useState(null);
    const [running, setRunning] = useState(false);
    const [submitting, setSubmitting] = useState(false);
    const [showSolution, setShowSolution] = useState(false);
    const [solutionCode, setSolutionCode] = useState('');
    const [activeHint, setActiveHint] = useState(-1);
    const [activeTab, setActiveTab] = useState('task');
    const [exercisePassed, setExercisePassed] = useState(false);
    const [showPassAnim, setShowPassAnim] = useState(false);
    const [lineCount, setLineCount] = useState(1);
    const editorRef = useRef(null);

    useEffect(() => {
        const fetchExercise = async () => {
            try {
                let data;
                if (exerciseId) {
                    const res = await api.get(`/exercises/${exerciseId}`);
                    data = res.data;
                } else if (lessonSlug) {
                    const res = await api.get(`/lessons/${lessonSlug}/exercise`);
                    data = res.data;
                }
                if (data) {
                    setExercise(data.exercise);
                    setSolutionCode(data.exercise.solution_code || '');
                    const initCode = data.exercise.initial_code || '';
                    setLineCount(initCode.split('\n').length);
                    if (data.passed) {
                        setExercisePassed(true);
                    }
                }
            } catch (err) {
                console.error('Failed to load exercise:', err);
            }
        };
        fetchExercise();
    }, [exerciseId, lessonSlug]);

    // Read code directly from textarea DOM
    const getCode = useCallback(() => {
        if (editorRef.current) {
            return editorRef.current.value;
        }
        return '';
    }, []);

    const handleRun = useCallback(async () => {
        if (!exercise || running) return;
        const code = getCode();
        setRunning(true);
        setTestResults(null);
        try {
            // Always use /submit so progress is saved
            const { data } = await api.post(`/exercises/${exercise.id}/submit`, { code });
            setTestResults(data);
            if (data.passed) {
                setExercisePassed(true);
                setShowPassAnim(true);
                setTimeout(() => setShowPassAnim(false), 2000);
                if (onPassed) onPassed();
            }
        } catch (err) {
            if (err.response?.status === 401) {
                // Not logged in — fall back to /run (no progress saved)
                try {
                    const { data } = await api.post(`/exercises/${exercise.id}/run`, { code });
                    setTestResults(data);
                    if (data.passed) {
                        setExercisePassed(true);
                        setShowPassAnim(true);
                        setTimeout(() => setShowPassAnim(false), 2000);
                        if (onPassed) onPassed();
                    }
                } catch (err2) {
                    setTestResults({ passed: false, tests: [], message: err2.response?.data?.message || 'Failed to run code' });
                }
            } else {
                setTestResults({ passed: false, tests: [], message: err.response?.data?.message || 'Failed to run code' });
            }
        } finally {
            setRunning(false);
        }
    }, [exercise, running, onPassed, getCode]);

    const handleSubmit = useCallback(async () => {
        if (!exercise || submitting) return;
        const code = getCode();
        setSubmitting(true);
        setTestResults(null);
        try {
            const { data } = await api.post(`/exercises/${exercise.id}/submit`, { code });
            setTestResults(data);
            if (data.passed) {
                setExercisePassed(true);
                setShowPassAnim(true);
                setTimeout(() => setShowPassAnim(false), 2000);
                if (onPassed) onPassed();
            }
        } catch (err) {
            if (err.response?.status === 401) {
                setTestResults({ passed: false, tests: [], message: 'Please log in to submit your solution.' });
            } else {
                setTestResults({ passed: false, tests: [], message: err.response?.data?.message || 'Failed to submit' });
            }
        } finally {
            setSubmitting(false);
        }
    }, [exercise, submitting, onPassed, getCode]);

    const handleShowSolution = useCallback(async () => {
        if (!exercise) return;
        if (showSolution) { setShowSolution(false); return; }
        try {
            const { data } = await api.get(`/exercises/${exercise.id}/solution`);
            setSolutionCode(data.solution_code);
            setShowSolution(true);
        } catch (err) {}
    }, [exercise, showSolution]);

    const handleReset = useCallback(() => {
        if (editorRef.current && exercise) {
            editorRef.current.value = exercise.initial_code || '';
            setLineCount((exercise.initial_code || '').split('\n').length);
        }
        setTestResults(null);
        setShowSolution(false);
    }, [exercise]);

    const handleEditorInput = useCallback(() => {
        if (editorRef.current) {
            setLineCount(editorRef.current.value.split('\n').length);
        }
    }, []);

    const handleEditorKeyDown = useCallback((e) => {
        if (e.key === 'Tab') {
            e.preventDefault();
            const ta = e.target;
            const start = ta.selectionStart;
            const end = ta.selectionEnd;
            ta.value = ta.value.substring(0, start) + '    ' + ta.value.substring(end);
            ta.selectionStart = ta.selectionEnd = start + 4;
            setLineCount(ta.value.split('\n').length);
        }
    }, []);

    if (!exercise) {
        return (
            <div className={`flex items-center justify-center h-96 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                <div className="text-center">
                    <div className="w-10 h-10 border-2 border-current border-t-transparent rounded-full animate-spin mx-auto mb-3" />
                    <p className="font-mono text-xs tracking-wider">Loading exercise...</p>
                </div>
            </div>
        );
    }

    const langInfo = LANG_COLORS[exercise.language] || LANG_COLORS.javascript;
    const tests = testResults?.tests || [];
    const hints = exercise.hints || [];
    const passedCount = tests.filter(t => t.passed).length;
    const totalCount = tests.length;

    return (
        <div className={`flex flex-col h-full relative ${isMatrix ? 'bg-[#0a0e14]' : 'bg-[#fafbfc]'}`}>
            {showPassAnim && (
                <div className="absolute inset-0 flex items-center justify-center pointer-events-none z-10">
                    <div className="text-center animate-bounce">
                        <div className="text-6xl mb-2">&#10003;</div>
                        <div className={`text-lg font-mono font-bold ${isMatrix ? 'text-[var(--success)]' : 'text-green-600'}`}>All tests passed!</div>
                    </div>
                </div>
            )}

            {/* Header */}
            <div className={`flex items-center justify-between px-4 h-12 border-b shrink-0 ${
                isMatrix ? 'border-matrix-green/15 bg-[#0d1117]' : 'border-[#e1e4e8] bg-[#f6f8fa]'
            }`}>
                <div className="flex items-center gap-2.5">
                    <span className={`w-2 h-2 rounded-full ${exercisePassed ? 'bg-green-500' : 'bg-gray-400'}`} />
                    <span className={`text-sm font-semibold ${isMatrix ? 'text-matrix-green' : 'text-[#24292e]'}`}>{exercise.title}</span>
                    <span className={`px-2 py-0.5 text-[10px] font-mono font-bold uppercase rounded ${
                        exercise.difficulty === 'easy' ? 'bg-green-100 text-green-700' :
                        exercise.difficulty === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700'
                    }`}>{exercise.difficulty}</span>
                </div>
                <div className="flex items-center gap-1.5">
                    <button onClick={handleReset}
                        className={`px-2.5 py-1 text-[11px] font-mono rounded transition-colors ${
                            isMatrix ? 'text-matrix-green/50 hover:text-matrix-green hover:bg-matrix-green/10' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'
                        }`}>Reset</button>
                    <button onClick={handleShowSolution}
                        className={`px-2.5 py-1 text-[11px] font-mono rounded transition-colors ${
                            showSolution
                                ? isMatrix ? 'bg-matrix-green/15 text-matrix-green' : 'bg-blue-50 text-blue-600'
                                : isMatrix ? 'text-matrix-green/50 hover:text-matrix-green hover:bg-matrix-green/10' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'
                        }`}>{showSolution ? 'Hide' : 'Solution'}</button>
                    <div className={`w-px h-5 ${isMatrix ? 'bg-matrix-green/15' : 'bg-gray-200'}`} />
                    <button onClick={handleRun} disabled={running || submitting}
                        className={`flex items-center gap-1.5 px-3 py-1 text-[11px] font-mono font-bold uppercase tracking-wide rounded transition-all ${
                            running ? 'opacity-50 cursor-wait' :
                            isMatrix ? 'bg-matrix-green/10 text-matrix-green border border-matrix-green/40 hover:bg-matrix-green/20' :
                            'bg-white text-gray-700 border border-gray-300 hover:border-blue-400 hover:text-blue-600'
                        }`}>
                        {running && <span className="w-3 h-3 border-2 border-current border-t-transparent rounded-full animate-spin" />}
                        {running ? 'Running' : 'Check'}
                    </button>
                    <button onClick={handleSubmit} disabled={running || submitting}
                        className={`flex items-center gap-1.5 px-3 py-1 text-[11px] font-mono font-bold uppercase tracking-wide rounded transition-all ${
                            submitting ? 'opacity-50 cursor-wait' :
                            isMatrix ? 'bg-matrix-green text-black hover:bg-matrix-green/90' :
                            'bg-[#2ea44f] text-white hover:bg-[#2c974b]'
                        }`}>
                        {submitting && <span className="w-3 h-3 border-2 border-current border-t-transparent rounded-full animate-spin" />}
                        {submitting ? 'Checking' : 'Submit'}
                    </button>
                </div>
            </div>

            {/* Main split */}
            <div className="flex-1 flex flex-col lg:flex-row overflow-hidden">

                {/* Left: Task + Hints */}
                <div className={`w-full lg:w-[380px] flex-shrink-0 flex flex-col border-r overflow-hidden ${
                    isMatrix ? 'border-matrix-green/15 bg-[#0d1117]' : 'border-[#e1e4e8] bg-white'
                }`}>
                    <div className={`flex border-b ${isMatrix ? 'border-matrix-green/15' : 'border-[#e1e4e8]'}`}>
                        {[
                            { id: 'task', label: 'Task' },
                            { id: 'hints', label: hints.length > 0 ? `Hints (${hints.length})` : 'Hints' },
                        ].map(tab => (
                            <button key={tab.id} onClick={() => setActiveTab(tab.id)}
                                className={`flex-1 py-2.5 text-[11px] font-mono font-medium uppercase tracking-wider transition-all border-b-2 ${
                                    activeTab === tab.id
                                        ? isMatrix ? 'text-matrix-green border-matrix-green' : 'text-blue-600 border-blue-600'
                                        : isMatrix ? 'text-matrix-green/40 border-transparent hover:text-matrix-green/60' : 'text-gray-400 border-transparent hover:text-gray-600'
                                }`}>{tab.label}</button>
                        ))}
                    </div>
                    <div className="flex-1 overflow-y-auto">
                        {activeTab === 'task' && (
                            <div className="p-5">
                                <div className={`text-[13px] leading-relaxed whitespace-pre-wrap ${
                                    isMatrix ? 'text-matrix-green/75' : 'text-[#586069]'
                                }`}>{exercise.description}</div>
                                <div className="mt-6 flex items-center gap-2">
                                    <span className={`text-[10px] font-mono uppercase tracking-wider ${isMatrix ? 'text-matrix-green/40' : 'text-gray-400'}`}>Language</span>
                                    <span className="px-2 py-0.5 text-[10px] font-mono font-bold uppercase rounded"
                                        style={{ background: langInfo.bg, color: langInfo.text }}>{langInfo.label}</span>
                                </div>
                            </div>
                        )}
                        {activeTab === 'hints' && (
                            <div className="p-4 space-y-2">
                                {hints.length === 0 ? (
                                    <p className={`text-xs font-mono ${isMatrix ? 'text-matrix-green/40' : 'text-gray-400'}`}>No hints available.</p>
                                ) : hints.map((hint, i) => (
                                    <div key={i}>
                                        <button onClick={() => setActiveHint(activeHint === i ? -1 : i)}
                                            className={`w-full text-left flex items-center justify-between px-3 py-2.5 text-xs font-mono rounded transition-all ${
                                                activeHint === i
                                                    ? isMatrix ? 'bg-matrix-green/10 text-matrix-green' : 'bg-blue-50 text-blue-700'
                                                    : isMatrix ? 'text-matrix-green/60 hover:bg-matrix-green/5' : 'text-gray-600 hover:bg-gray-50'
                                            }`}>
                                            <span className="flex items-center gap-2">
                                                <span className={`w-5 h-5 flex items-center justify-center text-[10px] font-bold rounded ${
                                                    isMatrix ? 'bg-matrix-green/20' : 'bg-gray-200'
                                                }`}>{i + 1}</span>
                                                Hint {i + 1}
                                            </span>
                                            <svg className={`w-3.5 h-3.5 transition-transform ${activeHint === i ? 'rotate-180' : ''}`}
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        {activeHint === i && (
                                            <div className={`mx-3 mb-2 p-3 text-xs leading-relaxed rounded-b-lg border ${
                                                isMatrix ? 'text-matrix-green/70 bg-matrix-green/5 border-matrix-green/15 border-t-0' :
                                                'text-gray-600 bg-gray-50 border-gray-200 border-t-0'
                                            }`}>{hint}</div>
                                        )}
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>

                {/* Right: Editor + Results */}
                <div className="flex-1 flex flex-col overflow-hidden min-w-0">

                    {/* Code editor */}
                    <div className="flex-1 flex overflow-hidden">
                        <div className={`select-none shrink-0 text-right pr-3 pt-4 pb-4 pl-3 font-mono text-[12px] leading-[1.6] overflow-hidden ${
                            isMatrix ? 'text-matrix-green/20 bg-[#0a0e14]' : 'text-[#b0b8c4] bg-[#f6f8fa]'
                        }`} style={{ borderRight: `1px solid ${isMatrix ? 'rgba(0,255,65,0.08)' : '#e8ecf0'}` }}>
                            {Array.from({ length: lineCount }, (_, i) => <div key={i}>{i + 1}</div>)}
                        </div>
                        <div className="flex-1 relative">
                            {showSolution ? (
                                <pre className={`h-full overflow-auto p-4 font-mono text-[13px] leading-[1.6] m-0 ${
                                    isMatrix ? 'bg-[#0a0e14] text-matrix-green/80' : 'bg-white text-[#24292e]'
                                }`}>{solutionCode}</pre>
                            ) : (
                                <textarea
                                    ref={editorRef}
                                    defaultValue={exercise.initial_code || ''}
                                    onInput={handleEditorInput}
                                    onKeyDown={handleEditorKeyDown}
                                    className={`w-full h-full resize-none p-4 font-mono text-[13px] leading-[1.6] focus:outline-none border-0 ${
                                        isMatrix ? 'bg-[#0a0e14] text-matrix-green/90 caret-matrix-green' : 'bg-white text-[#24292e]'
                                    }`}
                                    spellCheck={false}
                                    autoComplete="off"
                                    autoCorrect="off"
                                    autoCapitalize="off"
                                />
                            )}
                        </div>
                    </div>

                    {/* Results */}
                    <div className={`shrink-0 border-t ${isMatrix ? 'border-matrix-green/15 bg-[#0d1117]' : 'border-[#e1e4e8] bg-[#f6f8fa]'}`}>
                        <div className={`flex items-center justify-between px-4 py-2 border-b ${
                            isMatrix ? 'border-matrix-green/10' : 'border-[#e1e4e8]'
                        }`}>
                            <div className="flex items-center gap-2">
                                <svg className={`w-3.5 h-3.5 ${isMatrix ? 'text-matrix-green/50' : 'text-gray-400'}`}
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2}
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span className={`text-[11px] font-mono font-medium uppercase tracking-wider ${
                                    isMatrix ? 'text-matrix-green/50' : 'text-gray-500'
                                }`}>{totalCount > 0 ? `Tests ${passedCount}/${totalCount}` : 'Tests'}</span>
                            </div>
                            {testResults && !running && (
                                <span className={`text-[11px] font-mono font-bold ${
                                    testResults.passed
                                        ? isMatrix ? 'text-[var(--success)]' : 'text-green-600'
                                        : isMatrix ? 'text-[var(--error)]' : 'text-red-600'
                                }`}>{testResults.passed ? 'PASSED' : 'FAILED'}</span>
                            )}
                        </div>

                        <div className={`overflow-y-auto ${isMatrix ? 'bg-[#0a0e14]' : 'bg-white'}`}
                            style={{ maxHeight: '200px', minHeight: '60px' }}>
                            {!testResults && !running && (
                                <div className={`flex items-center justify-center h-[60px] text-[11px] font-mono ${
                                    isMatrix ? 'text-matrix-green/30' : 'text-gray-400'
                                }`}>Write your code and click Check</div>
                            )}
                            {running && (
                                <div className={`flex items-center justify-center gap-2 h-[60px] text-[11px] font-mono ${
                                    isMatrix ? 'text-matrix-green/50' : 'text-gray-500'
                                }`}>
                                    <span className="w-3.5 h-3.5 border-2 border-current border-t-transparent rounded-full animate-spin" />
                                    Executing...
                                </div>
                            )}
                            {testResults && !running && (
                                <div className="p-2">
                                    {totalCount > 0 ? (
                                        <div className="space-y-0.5">
                                            {tests.map((test, i) => (
                                                <div key={i}
                                                    className={`flex items-start gap-2.5 px-3 py-2 rounded text-[12px] font-mono ${
                                                        test.passed
                                                            ? isMatrix ? 'hover:bg-matrix-green/5' : 'hover:bg-green-50'
                                                            : isMatrix ? 'bg-red-500/5 hover:bg-red-500/10' : 'bg-red-50 hover:bg-red-100'
                                                    }`}>
                                                    <div className={`mt-0.5 w-4 h-4 rounded-full flex items-center justify-center shrink-0 ${
                                                        test.passed
                                                            ? isMatrix ? 'bg-matrix-green/20 text-matrix-green' : 'bg-green-100 text-green-600'
                                                            : 'bg-red-100 text-red-600'
                                                    }`}>
                                                        {test.passed ? (
                                                            <svg className="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                                                            </svg>
                                                        ) : (
                                                            <svg className="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        )}
                                                    </div>
                                                    <div className="min-w-0 flex-1">
                                                        <span className={test.passed
                                                            ? isMatrix ? 'text-matrix-green/70' : 'text-gray-700'
                                                            : 'text-red-700'
                                                        }>{test.test}</span>
                                                        {!test.passed && test.error && (
                                                            <div className="mt-1 text-[11px] text-red-500/80 break-all">{test.error}</div>
                                                        )}
                                                        {!test.passed && !test.error && test.actual && (
                                                            <div className="mt-1 text-[11px] text-red-500/80">
                                                                Expected: <span className="font-bold">{JSON.stringify(test.expected)}</span>
                                                                {' '}Got: <span className="font-bold">{test.actual}</span>
                                                            </div>
                                                        )}
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    ) : (
                                        <div className={`px-3 py-3 text-[12px] font-mono ${
                                            testResults.passed
                                                ? isMatrix ? 'text-[var(--success)]' : 'text-green-600'
                                                : 'text-red-600'
                                        }`}>{testResults.message || (testResults.passed ? 'Passed!' : 'Failed')}</div>
                                    )}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
