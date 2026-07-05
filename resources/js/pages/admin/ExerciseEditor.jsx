import React, { useState, useEffect } from 'react';
import api from '../../utils/api';
import CodeMirror from '@uiw/react-codemirror';
import { javascript } from '@codemirror/lang-javascript';
import { oneDark } from '@codemirror/theme-one-dark';

const languageExtensions = {
    php: [javascript({ jsx: false })],
    javascript: [javascript()],
    python: [javascript({ jsx: false })],
};

export default function ExerciseEditor({ lesson, exercise: existingExercise, onClose, onSave }) {
    const [form, setForm] = useState({
        title: existingExercise?.title || '',
        description: existingExercise?.description || '',
        initial_code: existingExercise?.initial_code || '',
        solution_code: existingExercise?.solution_code || '',
        language: existingExercise?.language || 'php',
        difficulty: existingExercise?.difficulty || 'easy',
        test_cases: existingExercise?.test_cases?.length ? existingExercise.test_cases : [
            { name: 'Тест 1', function: '', args: [], expected: '' },
        ],
        hints: existingExercise?.hints?.length ? existingExercise.hints : [''],
    });
    const [saving, setSaving] = useState(false);
    const [toast, setToast] = useState(null);

    const showToast = (msg, type = 'success') => {
        setToast({ msg, type });
        setTimeout(() => setToast(null), 3000);
    };

    const handleChange = (field, value) => {
        setForm(prev => ({ ...prev, [field]: value }));
    };

    const handleTestCaseChange = (index, field, value) => {
        setForm(prev => {
            const testCases = [...prev.test_cases];
            testCases[index] = { ...testCases[index], [field]: value };
            return { ...prev, test_cases: testCases };
        });
    };

    const addTestCase = () => {
        setForm(prev => ({
            ...prev,
            test_cases: [...prev.test_cases, { name: `Тест ${prev.test_cases.length + 1}`, function: '', args: [], expected: '' }],
        }));
    };

    const removeTestCase = (index) => {
        setForm(prev => ({
            ...prev,
            test_cases: prev.test_cases.filter((_, i) => i !== index),
        }));
    };

    const handleHintChange = (index, value) => {
        setForm(prev => {
            const hints = [...prev.hints];
            hints[index] = value;
            return { ...prev, hints };
        });
    };

    const addHint = () => {
        setForm(prev => ({ ...prev, hints: [...prev.hints, ''] }));
    };

    const removeHint = (index) => {
        setForm(prev => ({ ...prev, hints: prev.hints.filter((_, i) => i !== index) }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const data = { ...form, lesson_id: lesson.id };
            if (existingExercise?.id) {
                await api.put(`/admin/exercises/${existingExercise.id}`, data);
                showToast('Упражнение обновлено');
            } else {
                await api.post('/admin/exercises', data);
                showToast('Упражнение создано');
            }
            onSave?.();
        } catch (err) {
            showToast('Ошибка: ' + (err.response?.data?.message || err.message), 'error');
        }
        setSaving(false);
    };

    return (
        <div className="fixed inset-0 bg-black/80 flex items-start justify-center z-50 overflow-y-auto py-10">
            <div className="border border-[#00ff41]/30 bg-[#0a0a0a] w-full max-w-5xl mx-4">
                {toast && (
                    <div className={`fixed top-4 right-4 z-[60] border px-4 py-3 text-xs tracking-wider font-bold transition-all ${
                        toast.type === 'error'
                            ? 'border-[#ff0040]/50 bg-[#ff0040]/10 text-[#ff0040]'
                            : 'border-[#00ff41]/50 bg-[#00ff41]/10 text-[#00ff41]'
                    }`}>
                        {toast.type === 'error' ? '⚠ ' : '✓ '}{toast.msg}
                    </div>
                )}

                <div className="border-b border-[#00ff41]/20 px-6 py-4 flex items-center justify-between">
                    <div>
                        <h2 className="text-sm font-bold text-[#00ff41] tracking-wider">РЕДАКТОР УПРАЖНЕНИЯ</h2>
                        <p className="text-[10px] text-[#00ff41]/40 tracking-wider mt-1">{lesson.title}</p>
                    </div>
                    <button onClick={onClose} className="text-[#ff0040] text-xs tracking-wider font-bold hover:opacity-80 transition-opacity">
                        ✕ ЗАКРЫТЬ
                    </button>
                </div>

                <form onSubmit={handleSubmit} className="p-6 space-y-4">
                    <div className="grid grid-cols-4 gap-4">
                        <div className="col-span-2">
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">НАЗВАНИЕ</label>
                            <input type="text" value={form.title} onChange={(e) => handleChange('title', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors" required />
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ЯЗЫК</label>
                            <select value={form.language} onChange={(e) => handleChange('language', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors">
                                <option value="php">PHP</option>
                                <option value="javascript">JavaScript</option>
                                <option value="python">Python</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">СЛОЖНОСТЬ</label>
                            <select value={form.difficulty} onChange={(e) => handleChange('difficulty', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors">
                                <option value="easy">Легко</option>
                                <option value="medium">Средне</option>
                                <option value="hard">Сложно</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ОПИСАНИЕ ЗАДАНИЯ</label>
                        <textarea value={form.description} onChange={(e) => handleChange('description', e.target.value)}
                            className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors h-24 resize-y"
                            placeholder="Описание задания для студента..." required />
                    </div>

                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">НАЧАЛЬНЫЙ КОД</label>
                            <CodeMirror value={form.initial_code} onChange={(val) => handleChange('initial_code', val)}
                                height="200px" theme={oneDark} extensions={languageExtensions[form.language] || []}
                                className="border border-[#00ff41]/20 text-xs" basicSetup={{ lineNumbers: true }} />
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">РЕШЕНИЕ</label>
                            <CodeMirror value={form.solution_code} onChange={(val) => handleChange('solution_code', val)}
                                height="200px" theme={oneDark} extensions={languageExtensions[form.language] || []}
                                className="border border-[#00ff41]/20 text-xs" basicSetup={{ lineNumbers: true }} />
                        </div>
                    </div>

                    {/* Test Cases */}
                    <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                        <div className="flex items-center justify-between mb-3">
                            <label className="text-[10px] tracking-widest text-[#00ff41]/50 font-bold">ТЕСТОВЫЕ СЛУЧАИ</label>
                            <button type="button" onClick={addTestCase} className="text-[#00ff41]/50 hover:text-[#00ff41] text-xs transition-colors">
                                + ДОБАВИТЬ
                            </button>
                        </div>
                        <div className="space-y-3">
                            {form.test_cases.map((tc, i) => (
                                <div key={i} className="border border-[#00ff41]/10 p-3 space-y-2">
                                    <div className="flex items-center justify-between">
                                        <span className="text-[10px] text-[#00ff41]/40 font-bold">Тест {i + 1}</span>
                                        {form.test_cases.length > 1 && (
                                            <button type="button" onClick={() => removeTestCase(i)} className="text-[#ff0040]/50 hover:text-[#ff0040] text-xs transition-colors">✕</button>
                                        )}
                                    </div>
                                    <div className="grid grid-cols-3 gap-2">
                                        <input type="text" value={tc.name} onChange={(e) => handleTestCaseChange(i, 'name', e.target.value)}
                                            className="bg-transparent border border-[#00ff41]/20 px-2 py-1.5 text-[10px] text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                            placeholder="Название" />
                                        <input type="text" value={tc.function} onChange={(e) => handleTestCaseChange(i, 'function', e.target.value)}
                                            className="bg-transparent border border-[#00ff41]/20 px-2 py-1.5 text-[10px] text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                            placeholder="Функция" />
                                        <input type="text" value={typeof tc.expected === 'string' ? tc.expected : JSON.stringify(tc.expected)}
                                            onChange={(e) => {
                                                let val = e.target.value;
                                                try { val = JSON.parse(val); } catch {}
                                                handleTestCaseChange(i, 'expected', val);
                                            }}
                                            className="bg-transparent border border-[#00ff41]/20 px-2 py-1.5 text-[10px] text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                            placeholder="Ожидаемый результат" />
                                    </div>
                                    <input type="text" value={JSON.stringify(tc.args)}
                                        onChange={(e) => {
                                            let val = e.target.value;
                                            try { val = JSON.parse(val); } catch {}
                                            handleTestCaseChange(i, 'args', val);
                                        }}
                                        className="w-full bg-transparent border border-[#00ff41]/20 px-2 py-1.5 text-[10px] text-[#00ff41]/60 outline-none focus:border-[#00ff41] transition-colors font-mono"
                                        placeholder='Аргументы: [1, 2]' />
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Hints */}
                    <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                        <div className="flex items-center justify-between mb-3">
                            <label className="text-[10px] tracking-widest text-[#00ff41]/50 font-bold">ПОДСКАЗКИ</label>
                            <button type="button" onClick={addHint} className="text-[#00ff41]/50 hover:text-[#00ff41] text-xs transition-colors">
                                + ДОБАВИТЬ
                            </button>
                        </div>
                        <div className="space-y-2">
                            {form.hints.map((hint, i) => (
                                <div key={i} className="flex space-x-2">
                                    <input type="text" value={hint} onChange={(e) => handleHintChange(i, e.target.value)}
                                        className="flex-1 bg-transparent border border-[#00ff41]/20 px-2 py-1.5 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                        placeholder={`Подсказка ${i + 1}...`} />
                                    {form.hints.length > 1 && (
                                        <button type="button" onClick={() => removeHint(i)} className="px-2 text-[#ff0040]/50 hover:text-[#ff0040] transition-colors">✕</button>
                                    )}
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="flex justify-end space-x-3 pt-4 border-t border-[#00ff41]/10">
                        <button type="button" onClick={onClose} className="px-4 py-2 text-xs tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] transition-all">
                            ОТМЕНА
                        </button>
                        <button type="submit" disabled={saving}
                            className="px-6 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all disabled:opacity-50"
                            style={{ boxShadow: '0 0 10px rgba(0,255,65,0.2)' }}>
                            {saving ? 'СОХРАНЕНИЕ...' : existingExercise?.id ? 'СОХРАНИТЬ' : 'СОЗДАТЬ'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}
