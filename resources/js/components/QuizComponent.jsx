import React, { useState, useEffect, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { useTranslation } from 'react-i18next';
import { useTheme } from '../context/ThemeContext';
import api from '../utils/api';

export default function QuizComponent({ quizId, onComplete, nextLessonSlug, lessonSlug }) {
    const { t } = useTranslation();
    const { isMatrix } = useTheme();
    const navigate = useNavigate();
    const [quiz, setQuiz] = useState(null);
    const [currentQ, setCurrentQ] = useState(0);
    const [answers, setAnswers] = useState({});
    const [submitted, setSubmitted] = useState(false);
    const [result, setResult] = useState(null);
    const [loading, setLoading] = useState(true);
    const [submitting, setSubmitting] = useState(false);
    const [attemptId, setAttemptId] = useState(null);

    useEffect(() => {
        if (!quizId) { setLoading(false); return; }
        api.get(`/quizzes/${quizId}`).then(({ data }) => {
            // Parse questions if stored as JSON string
            if (data && typeof data.questions === 'string') {
                try { data.questions = JSON.parse(data.questions); } catch {}
            }
            // Parse each question's options and correct_answer if needed
            if (data?.questions) {
                data.questions = data.questions.map(q => {
                    if (typeof q.options === 'string') { try { q.options = JSON.parse(q.options); } catch {} }
                    if (typeof q.correct_answer === 'string') { try { q.correct_answer = JSON.parse(q.correct_answer); } catch {} }
                    return q;
                });
            }
            setQuiz(data);
            setLoading(false);
        }).catch(() => setLoading(false));
    }, [quizId]);

    // Start quiz attempt on backend
    const startAttempt = useCallback(async () => {
        try {
            const { data } = await api.post(`/quizzes/${quizId}/start`);
            setAttemptId(data.attempt?.id);
        } catch (err) {
            console.error('Failed to start quiz attempt:', err);
        }
    }, [quizId]);

    useEffect(() => {
        if (quiz?.id && !attemptId) {
            startAttempt();
        }
    }, [quiz?.id, attemptId, startAttempt]);

    const handleAnswer = (qIndex, answer) => {
        setAnswers(prev => ({ ...prev, [qIndex]: answer }));
    };

    const handleSubmit = async () => {
        if (!quiz?.questions) return;
        setSubmitting(true);

        let correct = 0;
        let total = quiz.questions.length;
        let xpEarned = 0;

        quiz.questions.forEach((q, i) => {
            const userAnswer = answers[i];
            const correctAnswer = typeof q.correct_answer === 'string' ? JSON.parse(q.correct_answer) : q.correct_answer;
            if (userAnswer !== undefined && userAnswer === correctAnswer) {
                correct++;
                xpEarned += q.score || 5;
            }
        });

        const pct = total > 0 ? Math.round((correct / total) * 100) : 0;
        const passed = pct >= (quiz.passing_score || 70);

        // Send to backend
        try {
            if (attemptId) {
                const formattedAnswers = quiz.questions.map((q, i) => ({
                    question_id: q.id,
                    answer: answers[i] !== undefined ? answers[i] : null,
                }));

                await api.post(`/quizzes/${quizId}/submit`, {
                    attempt_id: attemptId,
                    answers: formattedAnswers,
                });
            }

            // Mark lesson as completed if passed
            if (passed && lessonSlug) {
                try {
                    await api.post(`/lessons/${lessonSlug}/complete`);
                } catch (err) {
                    console.error('Failed to complete lesson:', err);
                }
            }
        } catch (err) {
            console.error('Failed to submit quiz:', err);
        }

        setResult({
            correct_answers: correct,
            total_questions: total,
            score_percent: pct,
            passed,
            xp_earned: xpEarned,
        });
        setSubmitted(true);
        setSubmitting(false);

        if (passed && onComplete) {
            onComplete();
        }
    };

    const handleContinue = () => {
        if (nextLessonSlug) {
            navigate(`/lessons/${nextLessonSlug}`);
        }
    };

    const handleRetake = () => {
        setSubmitted(false);
        setCurrentQ(0);
        setAnswers({});
        setResult(null);
        setAttemptId(null);
    };

    if (loading) return (
        <div className="flex justify-center py-8">
            <div className="w-10 h-10 border-2 border-matrix-green/30 border-t-matrix-green rounded-full animate-spin"></div>
        </div>
    );

    if (!quiz) return <div className={`text-center py-8 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>Тест не найден</div>;

    if (submitted && result) {
        return (
            <div className="card-matrix p-8 text-center">
                <div className="text-6xl mb-4">{result.passed ? '🎉' : '😔'}</div>
                <h3 className={`text-2xl font-bold mb-3 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                    {result.passed ? 'Тест пройден!' : 'Тест не пройден'}
                </h3>
                <div className={`text-5xl font-bold mb-4 ${result.passed ? (isMatrix ? 'text-matrix-green neon-glow' : 'text-[var(--accent)]') : 'text-[var(--error)]'}`}>
                    {result.score_percent}%
                </div>
                <p className={`mb-2 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-secondary)]'}`}>
                    {result.correct_answers} из {result.total_questions} правильных ответов
                </p>
                {result.xp_earned > 0 && (
                    <p className="font-bold mb-4 text-[var(--success)]">+{result.xp_earned} XP</p>
                )}

                {/* Show correct/wrong for each question */}
                <div className="text-left mt-6 space-y-4">
                    {quiz.questions.map((q, i) => {
                        const userAnswer = answers[i];
                        const correctAnswer = typeof q.correct_answer === 'string' ? JSON.parse(q.correct_answer) : q.correct_answer;
                        const isCorrect = userAnswer === correctAnswer;
                        const options = typeof q.options === 'string' ? JSON.parse(q.options) : q.options || [];
                        return (
                            <div key={i} className={`p-4 rounded-lg border ${isCorrect
                                ? isMatrix ? 'border-[var(--success)] bg-[var(--success)]/10' : 'border-green-300 bg-green-50'
                                : isMatrix ? 'border-[var(--error)] bg-[var(--error)]/10' : 'border-red-300 bg-red-50'
                            }`}>
                                <p className={`font-bold mb-2 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                                    {i + 1}. {q.question}
                                </p>
                                <p className={`text-sm mb-1 ${isCorrect ? 'text-[var(--success)]' : 'text-[var(--error)]'}`}>
                                    Ваш ответ: {options[userAnswer] ?? 'Не отвечено'}
                                </p>
                                {!isCorrect && (
                                    <p className="text-sm text-[var(--success)]">
                                        Правильный ответ: {options[correctAnswer]}
                                    </p>
                                )}
                                {q.explanation && (
                                    <p className={`text-sm mt-2 ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                                        💡 {q.explanation}
                                    </p>
                                )}
                            </div>
                        );
                    })}
                </div>

                {/* Action buttons */}
                <div className="flex items-center justify-center gap-4 mt-8">
                    {!result.passed && (
                        <button onClick={handleRetake}
                            className={`px-6 py-3 text-sm font-mono transition-all ${
                                isMatrix
                                    ? 'border border-matrix-green/30 text-matrix-green/70 hover:border-matrix-green hover:text-matrix-green'
                                    : 'border border-[var(--border-color)] text-[var(--text-secondary)] hover:border-[var(--accent)] hover:text-[var(--accent)] rounded-lg'
                            }`}>
                            Пройти заново
                        </button>
                    )}
                    {result.passed && nextLessonSlug && (
                        <button onClick={handleContinue}
                            className={`px-6 py-3 text-sm font-mono transition-all ${
                                isMatrix
                                    ? 'btn-matrix'
                                    : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-lg'
                            }`}>
                            Далее →
                        </button>
                    )}
                    {result.passed && !nextLessonSlug && (
                        <button onClick={handleContinue}
                            className={`px-6 py-3 text-sm font-mono transition-all ${
                                isMatrix
                                    ? 'btn-matrix'
                                    : 'bg-[var(--accent)] text-white hover:bg-[var(--accent-hover)] rounded-lg'
                            }`}>
                            🎓 Курс завершён!
                        </button>
                    )}
                </div>
            </div>
        );
    }

    const q = quiz.questions?.[currentQ];
    if (!q) return null;

    const options = typeof q.options === 'string' ? JSON.parse(q.options) : q.options || [];
    const totalQuestions = quiz.questions?.length || 0;

    return (
        <div className="card-matrix p-6">
            <div className="flex items-center justify-between mb-6">
                <h3 className={`text-lg font-bold ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                    {quiz.title}
                </h3>
                <span className={`text-sm ${isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'}`}>
                    {Object.keys(answers).length}/{totalQuestions}
                </span>
            </div>

            <div className={`h-2 rounded-full mb-6 ${isMatrix ? 'bg-matrix-green/10' : 'bg-[var(--border-color)]'}`}>
                <div className={`h-2 rounded-full transition-all ${isMatrix ? 'bg-matrix-green' : 'bg-[var(--accent)]'}`}
                    style={{ width: `${((currentQ + 1) / totalQuestions) * 100}%` }} />
            </div>

            <p className={`text-lg mb-6 ${isMatrix ? 'text-matrix-green' : 'text-[var(--text-primary)]'}`}>
                <span className="font-bold mr-2">{currentQ + 1}.</span>{q.question}
            </p>

            <div className="space-y-3 mb-6">
                {options.map((opt, i) => (
                    <button key={i} onClick={() => handleAnswer(currentQ, i)}
                        className={`w-full text-left p-4 rounded-lg border-2 transition-all ${
                            answers[currentQ] === i
                                ? isMatrix
                                    ? 'border-matrix-green bg-matrix-green/10 text-matrix-green'
                                    : 'border-[var(--accent)] bg-[var(--accent-light)] text-[var(--accent)]'
                                : isMatrix
                                    ? 'border-matrix-green/20 text-matrix-green/70 hover:border-matrix-green/50 hover:bg-matrix-green/5'
                                    : 'border-[var(--border-color)] text-[var(--text-secondary)] hover:border-[var(--border-hover)] hover:bg-[var(--bg-tertiary)]'
                        }`}>
                        <span className="font-bold mr-3">{String.fromCharCode(65 + i)}.</span>{opt}
                    </button>
                ))}
            </div>

            <div className="flex justify-between">
                <button onClick={() => setCurrentQ(q => Math.max(0, q - 1))} disabled={currentQ === 0}
                    className={`btn-matrix text-sm ${currentQ === 0 ? 'opacity-40 cursor-not-allowed' : ''}`}>
                    ← Назад
                </button>
                {currentQ < totalQuestions - 1 ? (
                    <button onClick={() => setCurrentQ(q => q + 1)} className="btn-matrix text-sm">Далее →</button>
                ) : (
                    <button onClick={handleSubmit}
                        className={`btn-matrix text-sm ${submitting ? 'opacity-40 cursor-not-allowed' : ''}`}
                        disabled={submitting}>
                        {submitting ? 'Отправка...' : `Завершить тест (${Object.keys(answers).length}/${totalQuestions})`}
                    </button>
                )}
            </div>
        </div>
    );
}
