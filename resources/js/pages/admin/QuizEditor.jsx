import React, { useState, useEffect } from 'react';
import api from '../../utils/api';
import {
    DndContext, closestCenter, KeyboardSensor, PointerSensor, useSensor, useSensors,
} from '@dnd-kit/core';
import {
    arrayMove, SortableContext, sortableKeyboardCoordinates, useSortable,
    verticalListSortingStrategy,
} from '@dnd-kit/sortable';
import { CSS } from '@dnd-kit/utilities';

function SortableQuestion({ question, index, onEdit, onDelete }) {
    const { attributes, listeners, setNodeRef, transform, transition, isDragging } = useSortable({ id: question.id });
    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
        opacity: isDragging ? 0.5 : 1,
    };

    const typeLabels = { single: 'SINGLE', multiple: 'MULTI', true_false: 'T/F' };

    return (
        <div ref={setNodeRef} style={style} className="group flex items-center border-b border-[#00ff41]/5 hover:bg-[#00ff41]/[0.02] transition-colors">
            <button {...attributes} {...listeners} className="px-3 py-3 cursor-grab active:cursor-grabbing text-[#00ff41]/20 hover:text-[#00ff41]/50 transition-colors">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <circle cx="4" cy="2" r="1.5" fill="currentColor"/>
                    <circle cx="8" cy="2" r="1.5" fill="currentColor"/>
                    <circle cx="4" cy="6" r="1.5" fill="currentColor"/>
                    <circle cx="8" cy="6" r="1.5" fill="currentColor"/>
                    <circle cx="4" cy="10" r="1.5" fill="currentColor"/>
                    <circle cx="8" cy="10" r="1.5" fill="currentColor"/>
                </svg>
            </button>
            <div className="w-8 text-[10px] text-[#00ff41]/30 font-mono">{index + 1}</div>
            <div className="w-14">
                <span className="text-[9px] tracking-widest font-bold text-[#00ff41]/50 border border-[#00ff41]/20 px-1.5 py-0.5">
                    {typeLabels[question.type] || 'SINGLE'}
                </span>
            </div>
            <div className="flex-1 px-2">
                <div className="text-xs text-[#c0c0c0] font-bold truncate max-w-md">{question.question}</div>
                <div className="text-[10px] text-[#00ff41]/30">
                    {question.options?.length || 0} вариантов · {question.score} XP
                </div>
            </div>
            <div className="flex items-center px-2 opacity-0 group-hover:opacity-100 transition-opacity space-x-1">
                <button onClick={() => onEdit(question)} className="px-2 py-1 text-[9px] tracking-widest font-bold border border-[#00f0ff]/30 text-[#00f0ff]/70 hover:border-[#00f0ff] hover:text-[#00f0ff] transition-all">
                    EDIT
                </button>
                <button onClick={() => onDelete(question)} className="px-2 py-1 text-[9px] tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] hover:text-[#ff0040] transition-all">
                    DEL
                </button>
            </div>
        </div>
    );
}

function QuestionEditor({ question, onSave, onClose }) {
    const [form, setForm] = useState({
        question: question?.question || '',
        type: question?.type || 'single',
        options: question?.options?.length ? [...question.options] : ['', ''],
        correct_answer: question?.correct_answer?.length ? [...question.correct_answer] : [0],
        explanation: question?.explanation || '',
        score: question?.score || 5,
    });

    const handleChange = (field, value) => {
        setForm(prev => ({ ...prev, [field]: value }));
    };

    const handleOptionChange = (index, value) => {
        setForm(prev => {
            const options = [...prev.options];
            options[index] = value;
            return { ...prev, options };
        });
    };

    const addOption = () => {
        setForm(prev => ({ ...prev, options: [...prev.options, ''] }));
    };

    const removeOption = (index) => {
        setForm(prev => {
            const options = prev.options.filter((_, i) => i !== index);
            const correct_answer = prev.correct_answer
                .filter(i => i !== index)
                .map(i => i > index ? i - 1 : i);
            return { ...prev, options, correct_answer };
        });
    };

    const toggleCorrect = (index) => {
        setForm(prev => {
            if (prev.type === 'single' || prev.type === 'true_false') {
                return { ...prev, correct_answer: [index] };
            }
            const correct = prev.correct_answer.includes(index)
                ? prev.correct_answer.filter(i => i !== index)
                : [...prev.correct_answer, index];
            return { ...prev, correct_answer: correct };
        });
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        onSave(form);
    };

    return (
        <div className="fixed inset-0 bg-black/80 flex items-start justify-center z-50 overflow-y-auto py-10">
            <div className="border border-[#00ff41]/30 bg-[#0a0a0a] w-full max-w-3xl mx-4">
                <div className="border-b border-[#00ff41]/20 px-6 py-4 flex items-center justify-between">
                    <h2 className="text-sm font-bold text-[#00ff41] tracking-wider">
                        {question?.id ? 'РЕДАКТИРОВАТЬ ВОПРОС' : 'НОВЫЙ ВОПРОС'}
                    </h2>
                    <button onClick={onClose} className="text-[#ff0040] text-xs tracking-wider font-bold hover:opacity-80 transition-opacity">
                        ✕ ЗАКРЫТЬ
                    </button>
                </div>

                <form onSubmit={handleSubmit} className="p-6 space-y-4">
                    <div>
                        <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ТЕКСТ ВОПРОСА</label>
                        <textarea
                            value={form.question}
                            onChange={(e) => handleChange('question', e.target.value)}
                            className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors h-20 resize-y"
                            placeholder="Введите текст вопроса..."
                            required
                        />
                    </div>

                    <div className="grid grid-cols-3 gap-4">
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ТИП</label>
                            <select
                                value={form.type}
                                onChange={(e) => handleChange('type', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                            >
                                <option value="single">Один ответ</option>
                                <option value="multiple">Несколько ответов</option>
                                <option value="true_false">Верно/Неверно</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">БАЛЛЫ (XP)</label>
                            <input
                                type="number"
                                value={form.score}
                                onChange={(e) => handleChange('score', Number(e.target.value))}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                min="1"
                                required
                            />
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">&nbsp;</label>
                            <div className="text-[10px] text-[#00ff41]/40 tracking-wider py-2">
                                {form.type === 'true_false' ? '2 варианта: Верно / Неверно' : `${form.options.length} вариантов`}
                            </div>
                        </div>
                    </div>

                    {/* Options */}
                    <div>
                        <div className="flex items-center justify-between mb-2">
                            <label className="text-[10px] tracking-widest text-[#00ff41]/50 font-bold">ВАРИАНТЫ ОТВЕТОВ</label>
                            {form.type !== 'true_false' && (
                                <button type="button" onClick={addOption} className="text-[#00ff41]/50 hover:text-[#00ff41] text-xs transition-colors">
                                    + ДОБАВИТЬ ВАРИАНТ
                                </button>
                            )}
                        </div>
                        <div className="space-y-2">
                            {form.options.map((option, i) => (
                                <div key={i} className="flex items-center space-x-2">
                                    <button
                                        type="button"
                                        onClick={() => toggleCorrect(i)}
                                        className={`w-8 h-8 flex items-center justify-center border text-xs font-bold transition-all flex-shrink-0 ${
                                            form.correct_answer.includes(i)
                                                ? 'border-[#00ff41] text-[#00ff41] bg-[#00ff41]/10'
                                                : 'border-[#00ff41]/20 text-[#00ff41]/30 hover:border-[#00ff41]/50'
                                        }`}
                                        title={form.correct_answer.includes(i) ? 'Правильный ответ' : 'Отметить как правильный'}
                                    >
                                        {String.fromCharCode(65 + i)}
                                    </button>
                                    <input
                                        type="text"
                                        value={option}
                                        onChange={(e) => handleOptionChange(i, e.target.value)}
                                        className="flex-1 bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                        placeholder={`Вариант ${String.fromCharCode(65 + i)}...`}
                                        disabled={form.type === 'true_false'}
                                        required
                                    />
                                    {form.type !== 'true_false' && form.options.length > 2 && (
                                        <button type="button" onClick={() => removeOption(i)} className="px-2 text-[#ff0040]/50 hover:text-[#ff0040] transition-colors">✕</button>
                                    )}
                                </div>
                            ))}
                        </div>
                        <div className="text-[10px] text-[#00ff41]/30 mt-2 tracking-wider">
                            Нажмите на букву (A, B, C...) чтобы отметить правильный ответ
                        </div>
                    </div>

                    <div>
                        <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ПОЯСНЕНИЕ</label>
                        <textarea
                            value={form.explanation}
                            onChange={(e) => handleChange('explanation', e.target.value)}
                            className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors h-16 resize-y"
                            placeholder="Пояснение к правильному ответу..."
                        />
                    </div>

                    <div className="flex justify-end space-x-3 pt-4 border-t border-[#00ff41]/10">
                        <button type="button" onClick={onClose} className="px-4 py-2 text-xs tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] transition-all">
                            ОТМЕНА
                        </button>
                        <button type="submit" className="px-6 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all"
                            style={{ boxShadow: '0 0 10px rgba(0,255,65,0.2)' }}>
                            {question?.id ? 'СОХРАНИТЬ' : 'СОЗДАТЬ'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}

export default function QuizEditor({ lesson, onClose }) {
    const [quiz, setQuiz] = useState(null);
    const [loading, setLoading] = useState(true);
    const [questionEditor, setQuestionEditor] = useState(null);
    const [quizForm, setQuizForm] = useState({
        title: '',
        description: '',
        time_limit: '',
        passing_score: 70,
        attempts_allowed: 1,
    });
    const [toast, setToast] = useState(null);

    const sensors = useSensors(
        useSensor(PointerSensor, { activationConstraint: { distance: 8 } }),
        useSensor(KeyboardSensor, { coordinateGetter: sortableKeyboardCoordinates })
    );

    const showToast = (msg, type = 'success') => {
        setToast({ msg, type });
        setTimeout(() => setToast(null), 3000);
    };

    useEffect(() => {
        loadQuiz();
    }, [lesson.id]);

    const loadQuiz = async () => {
        setLoading(true);
        try {
            if (lesson.quiz?.id) {
                const { data } = await api.get(`/admin/quizzes/${lesson.quiz.id}`);
                setQuiz(data);
                setQuizForm({
                    title: data.title || '',
                    description: data.description || '',
                    time_limit: data.time_limit || '',
                    passing_score: data.passing_score || 70,
                    attempts_allowed: data.attempts_allowed || 1,
                });
            } else {
                // Create new quiz for this lesson
                const { data } = await api.post('/admin/quizzes', {
                    lesson_id: lesson.id,
                    title: lesson.title,
                    passing_score: 70,
                    attempts_allowed: 1,
                });
                setQuiz(data);
                setQuizForm({
                    title: data.title || '',
                    description: data.description || '',
                    time_limit: '',
                    passing_score: 70,
                    attempts_allowed: 1,
                });
                showToast('Тест создан');
            }
        } catch (err) {
            showToast('Ошибка загрузки теста', 'error');
        }
        setLoading(false);
    };

    const handleSaveQuiz = async () => {
        try {
            await api.put(`/admin/quizzes/${quiz.id}`, quizForm);
            showToast('Тест сохранен');
        } catch (err) {
            showToast('Ошибка сохранения', 'error');
        }
    };

    const handleSaveQuestion = async (formData) => {
        try {
            if (questionEditor?.id) {
                await api.put(`/admin/questions/${questionEditor.id}`, formData);
                showToast('Вопрос обновлен');
            } else {
                await api.post('/admin/questions', { ...formData, quiz_id: quiz.id });
                showToast('Вопрос создан');
            }
            setQuestionEditor(null);
            loadQuiz();
        } catch (err) {
            showToast('Ошибка: ' + (err.response?.data?.message || err.message), 'error');
        }
    };

    const handleDeleteQuestion = async (question) => {
        if (!window.confirm('Удалить вопрос?')) return;
        try {
            await api.delete(`/admin/questions/${question.id}`);
            showToast('Вопрос удален');
            loadQuiz();
        } catch (err) {
            showToast('Ошибка удаления', 'error');
        }
    };

    const handleDragEnd = async (event) => {
        const { active, over } = event;
        if (!over || active.id === over.id) return;

        const questions = quiz.questions || [];
        const oldIndex = questions.findIndex(q => q.id === active.id);
        const newIndex = questions.findIndex(q => q.id === over.id);
        const reordered = arrayMove(questions, oldIndex, newIndex);
        const updated = reordered.map((q, i) => ({ ...q, sort_order: i }));

        setQuiz(prev => ({ ...prev, questions: updated }));

        try {
            await api.post('/admin/questions/reorder', {
                quiz_id: quiz.id,
                questions: updated.map(q => ({ id: q.id, sort_order: q.sort_order })),
            });
        } catch (err) {
            console.error('Reorder failed:', err);
        }
    };

    if (loading) {
        return (
            <div className="fixed inset-0 bg-black/80 flex items-center justify-center z-50">
                <div className="w-8 h-8 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin" />
            </div>
        );
    }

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

                {/* Header */}
                <div className="border-b border-[#00ff41]/20 px-6 py-4 flex items-center justify-between">
                    <div>
                        <h2 className="text-sm font-bold text-[#00ff41] tracking-wider">РЕДАКТОР ТЕСТА</h2>
                        <p className="text-[10px] text-[#00ff41]/40 tracking-wider mt-1">{lesson.title}</p>
                    </div>
                    <div className="flex items-center space-x-3">
                        <button onClick={handleSaveQuiz} className="px-4 py-2 text-[10px] tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all">
                            СОХРАНИТЬ ТЕСТ
                        </button>
                        <button onClick={onClose} className="text-[#ff0040] text-xs tracking-wider font-bold hover:opacity-80 transition-opacity">
                            ✕ ЗАКРЫТЬ
                        </button>
                    </div>
                </div>

                <div className="p-6 space-y-4">
                    {/* Quiz Settings */}
                    <div className="grid grid-cols-4 gap-4 border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                        <div className="col-span-2">
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">НАЗВАНИЕ ТЕСТА</label>
                            <input
                                type="text"
                                value={quizForm.title}
                                onChange={(e) => setQuizForm(prev => ({ ...prev, title: e.target.value }))}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                            />
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ПРОХОЖДЕНИЕ (%)</label>
                            <input
                                type="number"
                                value={quizForm.passing_score}
                                onChange={(e) => setQuizForm(prev => ({ ...prev, passing_score: Number(e.target.value) }))}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                min="0" max="100"
                            />
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ЛИМИТ (мин)</label>
                            <input
                                type="number"
                                value={quizForm.time_limit}
                                onChange={(e) => setQuizForm(prev => ({ ...prev, time_limit: e.target.value || '' }))}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                placeholder="Без лимита"
                                min="1"
                            />
                        </div>
                    </div>

                    {/* Questions List */}
                    <div className="border border-[#00ff41]/20 bg-[#050505]/80">
                        <div className="flex items-center justify-between px-4 py-3 border-b border-[#00ff41]/20">
                            <span className="text-[10px] tracking-widest text-[#00ff41]/40 font-bold">
                                ВОПРОСЫ ({quiz?.questions?.length || 0})
                            </span>
                            <button
                                onClick={() => setQuestionEditor({})}
                                className="px-3 py-1.5 text-[10px] tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all"
                            >
                                + НОВЫЙ ВОПРОС
                            </button>
                        </div>

                        {!quiz?.questions?.length ? (
                            <div className="text-center py-12">
                                <div className="text-[#00ff41]/20 text-4xl mb-4">?</div>
                                <div className="text-xs text-[#00ff41]/40 tracking-wider">ВОПРОСЫ НЕ ДОБАВЛЕНЫ</div>
                            </div>
                        ) : (
                            <DndContext sensors={sensors} collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
                                <SortableContext items={quiz.questions.map(q => q.id)} strategy={verticalListSortingStrategy}>
                                    <div className="divide-y divide-[#00ff41]/5">
                                        {quiz.questions.map((question, i) => (
                                            <SortableQuestion
                                                key={question.id}
                                                question={question}
                                                index={i}
                                                onEdit={(q) => setQuestionEditor(q)}
                                                onDelete={handleDeleteQuestion}
                                            />
                                        ))}
                                    </div>
                                </SortableContext>
                            </DndContext>
                        )}
                    </div>
                </div>
            </div>

            {questionEditor !== null && (
                <QuestionEditor
                    question={questionEditor.id ? questionEditor : null}
                    onSave={handleSaveQuestion}
                    onClose={() => setQuestionEditor(null)}
                />
            )}
        </div>
    );
}
