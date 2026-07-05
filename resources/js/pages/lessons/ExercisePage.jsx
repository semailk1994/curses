import React from 'react';
import { useParams, Link } from 'react-router-dom';
import { useTheme } from '../../context/ThemeContext';
import ExerciseTrainer from '../../components/ExerciseTrainer';

export default function ExercisePage() {
    const { slug } = useParams();
    const { isMatrix } = useTheme();

    return (
        <div className={`min-h-screen ${isMatrix ? 'bg-matrix-darker' : 'bg-[var(--bg-secondary)]'}`}>
            {/* Top Bar */}
            <div className={`border-b ${
                isMatrix ? 'border-matrix-green/20 bg-matrix-darker/80' : 'border-[var(--border-color)] bg-white/80'
            } backdrop-blur-sm`}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center justify-between h-12">
                        <nav className="flex items-center gap-2 text-xs font-mono">
                            <Link
                                to={`/lessons/${slug}`}
                                className={`transition-colors ${
                                    isMatrix
                                        ? 'text-matrix-green/50 hover:text-matrix-green'
                                        : 'text-[var(--text-muted)] hover:text-[var(--accent)]'
                                }`}
                            >
                                Back to Lesson
                            </Link>
                        </nav>
                        <div className={`text-xs font-mono ${
                            isMatrix ? 'text-matrix-green/60' : 'text-[var(--text-muted)]'
                        }`}>
                            Interactive Exercise
                        </div>
                    </div>
                </div>
            </div>

            {/* Exercise Trainer */}
            <div className="max-w-7xl mx-auto" style={{ height: 'calc(100vh - 48px)' }}>
                <ExerciseTrainer lessonSlug={slug} />
            </div>
        </div>
    );
}
