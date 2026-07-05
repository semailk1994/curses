import React, { useEffect, useState, useCallback } from 'react';
import { Link } from 'react-router-dom';
import api from '../../utils/api';

const difficultyColors = {
    easy: '#00ff41',
    medium: '#ffaa00',
    hard: '#ff0040',
};

const languageLabels = {
    php: 'PHP',
    javascript: 'JS',
    python: 'PY',
};

export default function AdminExercises() {
    const [exercises, setExercises] = useState([]);
    const [loading, setLoading] = useState(true);

    const fetchExercises = useCallback(async () => {
        setLoading(true);
        try {
            const { data } = await api.get('/admin/courses', { params: { per_page: 100 } });
            const allExercises = [];
            for (const course of (data.data || [])) {
                try {
                    const { data: fullCourse } = await api.get(`/admin/courses/${course.id}`);
                    for (const lesson of (fullCourse.lessons || [])) {
                        if (lesson.exercises?.length) {
                            for (const exercise of lesson.exercises) {
                                allExercises.push({
                                    ...exercise,
                                    lesson_title: lesson.title,
                                    course_title: fullCourse.title,
                                    course_id: fullCourse.id,
                                    test_cases_count: exercise.test_cases?.length || 0,
                                    hints_count: exercise.hints?.length || 0,
                                });
                            }
                        }
                    }
                } catch {}
            }
            setExercises(allExercises);
        } catch (err) {
            console.error('Failed to fetch exercises:', err);
        }
        setLoading(false);
    }, []);

    useEffect(() => { fetchExercises(); }, [fetchExercises]);

    return (
        <div className="space-y-5">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-[#00ff41] tracking-wider" style={{ textShadow: '0 0 20px rgba(0,255,65,0.3)' }}>
                        УПРАЖНЕНИЯ
                    </h1>
                    <p className="text-xs text-[#00ff41]/40 tracking-wider mt-1">
                        {exercises.length} УПРАЖНЕНИЙ НАЙДЕНО
                    </p>
                </div>
            </div>

            <div className="border border-[#00ff41]/20 bg-[#050505]/80 overflow-hidden">
                {loading ? (
                    <div className="flex items-center justify-center h-48">
                        <div className="w-8 h-8 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin" />
                    </div>
                ) : exercises.length === 0 ? (
                    <div className="text-center py-12">
                        <div className="text-[#00ff41]/20 text-4xl mb-4">💻</div>
                        <div className="text-xs text-[#00ff41]/40 tracking-wider">УПРАЖНЕНИЯ НЕ НАЙДЕНЫ</div>
                        <p className="text-[10px] text-[#00ff41]/30 mt-2">Создайте упражнение в редакторе курса (тип урока: Coding)</p>
                    </div>
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-xs">
                            <thead>
                                <tr className="border-b border-[#00ff41]/20">
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">УПРАЖНЕНИЕ</th>
                                    <th className="text-left py-3 px-4 text-[#00ff41] font-bold tracking-wider">КУРС</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">ЯЗЫК</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">СЛОЖНОСТЬ</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">ТЕСТОВ</th>
                                    <th className="text-center py-3 px-4 text-[#00ff41] font-bold tracking-wider">ПОДСКАЗОК</th>
                                    <th className="text-right py-3 px-4 text-[#00ff41] font-bold tracking-wider">ДЕЙСТВИЯ</th>
                                </tr>
                            </thead>
                            <tbody>
                                {exercises.map((exercise) => (
                                    <tr key={exercise.id} className="border-b border-[#00ff41]/5 hover:bg-[#00ff41]/[0.02] transition-colors group">
                                        <td className="py-3 px-4">
                                            <div className="text-[#c0c0c0] font-bold">{exercise.title}</div>
                                            <div className="text-[10px] text-[#00ff41]/30">{exercise.lesson_title}</div>
                                        </td>
                                        <td className="py-3 px-4">
                                            <Link to={`/admin/courses/${exercise.course_id}`} className="text-[#00ff41]/60 hover:text-[#00ff41] no-underline transition-colors">
                                                {exercise.course_title}
                                            </Link>
                                        </td>
                                        <td className="py-3 px-4 text-center">
                                            <span className="text-[10px] tracking-widest font-bold text-[#00ff41]/50 border border-[#00ff41]/20 px-2 py-0.5">
                                                {languageLabels[exercise.language] || exercise.language}
                                            </span>
                                        </td>
                                        <td className="py-3 px-4 text-center">
                                            <span className="text-[10px] tracking-widest font-bold px-2 py-0.5 border" style={{
                                                color: difficultyColors[exercise.difficulty] || '#c0c0c0',
                                                borderColor: (difficultyColors[exercise.difficulty] || '#c0c0c0') + '33',
                                            }}>
                                                {exercise.difficulty?.toUpperCase() || 'EASY'}
                                            </span>
                                        </td>
                                        <td className="py-3 px-4 text-center text-[#00ff41]/60">{exercise.test_cases_count}</td>
                                        <td className="py-3 px-4 text-center text-[#00ff41]/60">{exercise.hints_count}</td>
                                        <td className="py-3 px-4">
                                            <div className="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <Link
                                                    to={`/admin/courses/${exercise.course_id}`}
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
