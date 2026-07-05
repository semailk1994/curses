import React, { useEffect, useState, useCallback } from 'react';
import { Link } from 'react-router-dom';
import api from '../../utils/api';

export default function AdminQuizzes() {
    const [quizzes, setQuizzes] = useState([]);
    const [loading, setLoading] = useState(true);
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [pagination, setPagination] = useState(null);

    const fetchQuizzes = useCallback(async () => {
        setLoading(true);
        try {
            const params = { page, per_page: 20 };
            if (search) params.search = search;
            const { data } = await api.get('/admin/courses', { params: { per_page: 100 } });
            // Extract quizzes from all courses
            const allQuizzes = [];
            for (const course of (data.data || [])) {
                try {
                    const { data: fullCourse } = await api.get(`/admin/courses/${course.id}`);
                    for (const lesson of (fullCourse.lessons || [])) {
                        if (lesson.type === 'quiz' && lesson.quiz) {
                            allQuizzes.push({
                                ...lesson.quiz,
                                lesson_title: lesson.title,
                                lesson_slug: lesson.slug,
                                course_title: fullCourse.title,
                                course_id: fullCourse.id,
                                questions_count: lesson.quiz.questions?.length || 0,
                            });
                        }
                    }
                } catch {}
            }
            setQuizzes(allQuizzes);
        } catch (err) {
            console.error('Failed to fetch quizzes:', err);
        }
        setLoading(false);
    }, [page, search]);

    useEffect(() => { fetchQuizzes(); }, [fetchQuizzes]);

    return (
        <div className="space-y-5">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-[#00ff41] tracking-wider" style={{ textShadow: '0 0 20px rgba(0,255,65,0.3)' }}>
                        ТЕСТЫ
                    </h1>
                    <p className="text-xs text-[#00ff41]/40 tracking-wider mt-1">
                        {quizzes.length} ТЕСТОВ НАЙДЕНО
                    </p>
                </div>
            </div>

            <div className="border border-[#00ff41]/20 bg-[#050505]/80 overflow-hidden">
                {loading ? (
                    <div className="flex items-center justify-center h-48">
                        <div className="w-8 h-8 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin" />
                    </div>
                ) : quizzes.length === 0 ? (
                    <div className="text-center py-12">
                        <div className="text-[#00ff41]/20 text-4xl mb-4">?</div>
                        <div className="text-xs text-[#00ff41]/40 tracking-wider">ТЕСТЫ НЕ НАЙДЕНЫ</div>
                        <p className="text-[10px] text-[#00ff41]/30 mt-2">Создайте тест в редакторе курса (тип урока: Quiz)</p>
                    </div>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-xs">
                            <thead>
                                <tr className="border-b border-[#00ff41]/20">
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">ТЕСТ</th>
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">КУРС</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">ВОПРОСЫ</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">ПРОХОЖДЕНИЕ</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">ЛИМИТ</th>
                                    <th className="text-right py-3 px-4 text-[#00ff41] font-bold tracking-wider">ДЕЙСТВИЯ</th>
                                </tr>
                            </thead>
                            <tbody>
                                {quizzes.map((quiz) => (
                                    <tr key={quiz.id} className="border-b border-[#00ff41]/5 hover:bg-[#00ff41]/[0.02] transition-colors group">
                                        <td className="py-3 px-4">
                                            <div className="text-[#c0c0c0] font-bold">{quiz.title}</div>
                                            <div className="text-[10px] text-[#00ff41]/30">{quiz.lesson_title}</div>
                                        </td>
                                        <td className="py-3 px-4">
                                            <Link to={`/admin/courses/${quiz.course_id}`} className="text-[#00ff41]/60 hover:text-[#00ff41] no-underline transition-colors">
                                                {quiz.course_title}
                                            </Link>
                                        </td>
                                        <td className="py-3 px-4 text-center text-[#00ff41]/60">{quiz.questions_count}</td>
                                        <td className="py-3 px-4 text-center text-[#00ff41]/60">{quiz.passing_score}%</td>
                                        <td className="py-3 px-4 text-center text-[#00ff41]/60">{quiz.time_limit ? `${quiz.time_limit} мин` : '—'}</td>
                                        <td className="py-3 px-4">
                                            <div className="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <Link
                                                    to={`/admin/courses/${quiz.course_id}`}
                                                    className="px-2 py-1 text-[10px] tracking-widest font-bold border border-[#00f0ff]/30 text-[#00f0ff]/70 hover:border-[#00f0ff] hover:text-[#00f0ff] transition-all no-underline"
                                                >
                                                    EDIT
                                                </Link>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </div>
    );
}
