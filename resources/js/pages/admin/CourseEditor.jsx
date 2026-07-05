import React, { useEffect, useState, useCallback } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import api from '../../utils/api';
import CodeMirror from '@uiw/react-codemirror';
import { markdown as markdownLang } from '@codemirror/lang-markdown';
import { html as htmlLang } from '@codemirror/lang-html';
import { javascript } from '@codemirror/lang-javascript';
import { oneDark } from '@codemirror/theme-one-dark';
import { useDropzone } from 'react-dropzone';
import {
    DndContext, closestCenter, KeyboardSensor, PointerSensor, useSensor, useSensors,
} from '@dnd-kit/core';
import {
    arrayMove, SortableContext, sortableKeyboardCoordinates, useSortable,
    verticalListSortingStrategy,
} from '@dnd-kit/sortable';
import { CSS } from '@dnd-kit/utilities';
import QuizEditor from './QuizEditor';
import ExerciseEditor from './ExerciseEditor';

// ─── Sortable Lesson Item ───
function SortableLesson({ lesson, index, onEdit, onDelete, onEditQuiz, onEditExercise }) {
    const { attributes, listeners, setNodeRef, transform, transition, isDragging } = useSortable({ id: lesson.id });
    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
        opacity: isDragging ? 0.5 : 1,
    };

    const typeLabels = { text: 'TEXT', video: 'VIDEO', quiz: 'QUIZ', coding: 'CODE', project: 'PROJ' };

    return (
        <div ref={setNodeRef} style={style} className="group flex items-center border-b border-[#00ff41]/5 hover:bg-[#00ff41]/[0.02] transition-colors">
            {/* Drag handle */}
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

            {/* Index number */}
            <div className="w-8 text-[10px] text-[#00ff41]/30 font-mono">{index + 1}</div>

            {/* Type badge */}
            <div className="w-12">
                <span className="text-[9px] tracking-widest font-bold text-[#00ff41]/50 border border-[#00ff41]/20 px-1.5 py-0.5">
                    {typeLabels[lesson.type] || 'TEXT'}
                </span>
            </div>

            {/* Title */}
            <div className="flex-1 px-2">
                <div className="text-xs text-[#c0c0c0] font-bold">{lesson.title}</div>
                <div className="text-[10px] text-[#00ff41]/30">{lesson.slug}</div>
            </div>

            {/* Badges */}
            <div className="flex items-center space-x-2">
                {lesson.is_free && (
                    <span className="text-[9px] tracking-wider text-[#00ff41]/50 border border-[#00ff41]/20 px-1.5 py-0.5">FREE</span>
                )}
            </div>

            {/* Actions */}
            <div className="flex items-center px-2 opacity-0 group-hover:opacity-100 transition-opacity space-x-1">
                {lesson.type === 'quiz' && (
                    <button onClick={() => onEditQuiz(lesson)} className="px-2 py-1 text-[9px] tracking-widest font-bold border border-[#ffaa00]/30 text-[#ffaa00]/70 hover:border-[#ffaa00] hover:text-[#ffaa00] transition-all">
                        TEST
                    </button>
                )}
                {lesson.type === 'coding' && (
                    <button onClick={() => onEditExercise(lesson)} className="px-2 py-1 text-[9px] tracking-widest font-bold border border-[#a855f7]/30 text-[#a855f7]/70 hover:border-[#a855f7] hover:text-[#a855f7] transition-all">
                        CODE
                    </button>
                )}
                <button onClick={() => onEdit(lesson)} className="px-2 py-1 text-[9px] tracking-widest font-bold border border-[#00f0ff]/30 text-[#00f0ff]/70 hover:border-[#00f0ff] hover:text-[#00f0ff] transition-all">
                    EDIT
                </button>
                <button onClick={() => onDelete(lesson)} className="px-2 py-1 text-[9px] tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] hover:text-[#ff0040] transition-all">
                    DEL
                </button>
            </div>
        </div>
    );
}

// ─── Image Dropzone ───
function ImageDropzone({ currentImage, onUpload, onRemove }) {
    const [uploading, setUploading] = useState(false);

    const onDrop = useCallback(async (acceptedFiles) => {
        if (acceptedFiles.length === 0) return;
        setUploading(true);
        const file = acceptedFiles[0];
        const formData = new FormData();
        formData.append('image', file);
        formData.append('folder', 'courses');
        try {
            const { data } = await api.post('/admin/upload', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            onUpload(data.url);
        } catch (err) {
            console.error('Upload failed:', err);
        }
        setUploading(false);
    }, [onUpload]);

    const { getRootProps, getInputProps, isDragActive } = useDropzone({
        onDrop,
        accept: { 'image/*': ['.jpeg', '.jpg', '.png', '.gif', '.webp'] },
        maxFiles: 1,
        maxSize: 10 * 1024 * 1024,
    });

    if (currentImage) {
        return (
            <div className="relative group">
                <img src={currentImage} alt="Preview" className="w-full h-48 object-cover border border-[#00ff41]/20" />
                <div className="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center space-x-3">
                    <button onClick={onRemove} className="px-3 py-1.5 text-[10px] tracking-widest font-bold border border-[#ff0040]/50 text-[#ff0040] hover:bg-[#ff0040]/10 transition-all">
                        УДАЛИТЬ
                    </button>
                    <button {...getRootProps()} className="px-3 py-1.5 text-[10px] tracking-widest font-bold border border-[#00ff41]/50 text-[#00ff41] hover:bg-[#00ff41]/10 transition-all">
                        ЗАМЕНИТЬ
                    </button>
                </div>
                <input {...getInputProps()} />
            </div>
        );
    }

    return (
        <div
            {...getRootProps()}
            className={`border-2 border-dashed p-8 text-center cursor-pointer transition-all ${
                isDragActive ? 'border-[#00ff41] bg-[#00ff41]/5' : 'border-[#00ff41]/20 hover:border-[#00ff41]/50'
            }`}
        >
            <input {...getInputProps()} />
            {uploading ? (
                <div className="flex items-center justify-center space-x-2">
                    <div className="w-4 h-4 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin" />
                    <span className="text-xs text-[#00ff41]/60 tracking-wider">ЗАГРУЗКА...</span>
                </div>
            ) : (
                <>
                    <div className="text-2xl text-[#00ff41]/30 mb-2">⊞</div>
                    <p className="text-xs text-[#00ff41]/50 tracking-wider">
                        {isDragActive ? 'DROP HERE' : 'ПЕРЕТАЩИТЕ ИЗОБРАЖЕНИЕ СЮДА'}
                    </p>
                    <p className="text-[10px] text-[#00ff41]/30 mt-1">JPEG, PNG, WebP до 10MB</p>
                </>
            )}
        </div>
    );
}

// ─── Lesson Editor Modal ───
function LessonEditor({ lesson, onSave, onClose }) {
    const [form, setForm] = useState({
        title: lesson?.title || '',
        slug: lesson?.slug || '',
        type: lesson?.type || 'text',
        content: lesson?.content || '',
        video_url: lesson?.video_url || '',
        is_free: lesson?.is_free || false,
        sort_order: lesson?.sort_order || 0,
    });

    const [preview, setPreview] = useState(false);

    const handleChange = (field, value) => {
        setForm(prev => ({ ...prev, [field]: value }));
        if (field === 'title' && !lesson) {
            // Auto-generate slug
            setForm(prev => ({
                ...prev,
                title: value,
                slug: value.toLowerCase().replace(/[^a-zа-яё0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').substring(0, 80),
            }));
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        onSave(form);
    };

    const codeMirrorExtensions = {
        text: [markdownLang()],
        video: [markdownLang()],
        coding: [javascript()],
        quiz: [markdownLang()],
        project: [markdownLang()],
    };

    const renderPreview = (content) => {
        // Simple markdown-like preview
        const html = content
            .replace(/^### (.+)$/gm, '<h3 class="text-sm font-bold text-[#00ff41] mt-4 mb-2">$1</h3>')
            .replace(/^## (.+)$/gm, '<h2 class="text-base font-bold text-[#00ff41] mt-5 mb-2">$1</h2>')
            .replace(/^# (.+)$/gm, '<h1 class="text-lg font-bold text-[#00ff41] mt-6 mb-3">$1</h1>')
            .replace(/\*\*(.+?)\*\*/g, '<strong class="text-[#c0c0c0]">$1</strong>')
            .replace(/`(.+?)`/g, '<code class="text-[#00ff41] bg-[#00ff41]/10 px-1 text-[10px]">$1</code>')
            .replace(/^- (.+)$/gm, '<li class="text-xs text-[#c0c0c0]/80 ml-4 list-disc">$1</li>')
            .replace(/\n\n/g, '</p><p class="text-xs text-[#c0c0c0]/80 mb-2">')
            .replace(/^---$/gm, '<hr class="border-[#00ff41]/20 my-4">');
        return `<p class="text-xs text-[#c0c0c0]/80 mb-2">${html}</p>`;
    };

    return (
        <div className="fixed inset-0 bg-black/80 flex items-start justify-center z-50 overflow-y-auto py-10">
            <div className="border border-[#00ff41]/30 bg-[#0a0a0a] w-full max-w-4xl mx-4">
                {/* Header */}
                <div className="border-b border-[#00ff41]/20 px-6 py-4 flex items-center justify-between">
                    <h2 className="text-sm font-bold text-[#00ff41] tracking-wider">
                        {lesson ? 'РЕДАКТИРОВАТЬ УРОК' : 'НОВЫЙ УРОК'}
                    </h2>
                    <div className="flex items-center space-x-3">
                        <button
                            onClick={() => setPreview(!preview)}
                            className={`px-3 py-1.5 text-[10px] tracking-widest font-bold border transition-all ${
                                preview
                                    ? 'border-[#00ff41] text-[#00ff41] bg-[#00ff41]/10'
                                    : 'border-[#00ff41]/30 text-[#00ff41]/70 hover:border-[#00ff41]'
                            }`}
                        >
                            {preview ? 'EDIT' : 'PREVIEW'}
                        </button>
                        <button onClick={onClose} className="text-[#ff0040] text-xs tracking-wider font-bold hover:opacity-80 transition-opacity">
                            ✕ ЗАКРЫТЬ
                        </button>
                    </div>
                </div>

                <form onSubmit={handleSubmit} className="p-6 space-y-4">
                    <div className="grid grid-cols-3 gap-4">
                        <div className="col-span-2">
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">НАЗВАНИЕ УРОКА</label>
                            <input
                                type="text"
                                value={form.title}
                                onChange={(e) => handleChange('title', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors placeholder:text-[#00ff41]/20"
                                placeholder="Введите название урока..."
                                required
                            />
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ТИП</label>
                            <select
                                value={form.type}
                                onChange={(e) => handleChange('type', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                            >
                                <option value="text">Text</option>
                                <option value="video">Video</option>
                                <option value="coding">Coding</option>
                                <option value="quiz">Quiz</option>
                                <option value="project">Project</option>
                            </select>
                        </div>
                    </div>

                    <div className="grid grid-cols-3 gap-4">
                        <div className="col-span-2">
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">SLUG</label>
                            <input
                                type="text"
                                value={form.slug}
                                onChange={(e) => handleChange('slug', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#00ff41]/60 outline-none focus:border-[#00ff41] transition-colors placeholder:text-[#00ff41]/20 font-mono"
                                placeholder="slug-uroka"
                            />
                        </div>
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">&nbsp;</label>
                            <label className="flex items-center space-x-2 px-3 py-2 border border-[#00ff41]/20 cursor-pointer hover:border-[#00ff41]/50 transition-colors">
                                <input
                                    type="checkbox"
                                    checked={form.is_free}
                                    onChange={(e) => handleChange('is_free', e.target.checked)}
                                    className="accent-[#00ff41]"
                                />
                                <span className="text-xs text-[#00ff41]/70 tracking-wider">БЕСПЛАТНЫЙ</span>
                            </label>
                        </div>
                    </div>

                    {form.type === 'video' && (
                        <div>
                            <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">VIDEO URL</label>
                            <input
                                type="text"
                                value={form.video_url}
                                onChange={(e) => handleChange('video_url', e.target.value)}
                                className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors placeholder:text-[#00ff41]/20"
                                placeholder="https://youtube.com/watch?v=..."
                            />
                        </div>
                    )}

                    {/* Content Editor */}
                    <div>
                        <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">СОДЕРЖИМОЕ УРОКА (MARKDOWN)</label>
                        {preview ? (
                            <div className="border border-[#00ff41]/20 bg-[#050505] p-4 min-h-[300px] overflow-y-auto"
                                dangerouslySetInnerHTML={{ __html: renderPreview(form.content) }}
                            />
                        ) : (
                            <CodeMirror
                                value={form.content}
                                onChange={(val) => handleChange('content', val)}
                                height="400px"
                                theme={oneDark}
                                extensions={[markdownLang()]}
                                className="border border-[#00ff41]/20 text-xs"
                                basicSetup={{
                                    lineNumbers: true,
                                    foldGutter: true,
                                    highlightActiveLine: true,
                                    autocompletion: true,
                                }}
                            />
                        )}
                    </div>

                    {/* Action buttons */}
                    <div className="flex justify-end space-x-3 pt-4 border-t border-[#00ff41]/10">
                        <button type="button" onClick={onClose} className="px-4 py-2 text-xs tracking-widest font-bold border border-[#ff0040]/30 text-[#ff0040]/70 hover:border-[#ff0040] transition-all">
                            ОТМЕНА
                        </button>
                        <button type="submit" className="px-6 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all"
                            style={{ boxShadow: '0 0 10px rgba(0,255,65,0.2)' }}>
                            {lesson ? 'СОХРАНИТЬ' : 'СОЗДАТЬ'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}

// ─── Main CourseEditor Component ───
export default function CourseEditor() {
    const { id } = useParams();
    const navigate = useNavigate();
    const isNew = !id || id === 'create';

    const [course, setCourse] = useState({
        title: '', description: '', full_description: '', category_id: '',
        level: 'beginner', language: 'ru', price: 0, subscription_required: false,
        featured: false, status: 'draft', requirements: [], what_you_will_learn: [],
        target_audience: [], featured_image: '', instructor_id: null,
    });
    const [lessons, setLessons] = useState([]);
    const [formData, setFormData] = useState({ categories: [], technologies: [], instructors: [] });
    const [selectedTechs, setSelectedTechs] = useState([]);
    const [saving, setSaving] = useState(false);
    const [loading, setLoading] = useState(!isNew);
    const [lessonEditor, setLessonEditor] = useState(null);
    const [quizEditor, setQuizEditor] = useState(null);
    const [exerciseEditor, setExerciseEditor] = useState(null);
    const [showNewLesson, setShowNewLesson] = useState(false);
    const [tab, setTab] = useState('details');
    const [toast, setToast] = useState(null);

    const sensors = useSensors(
        useSensor(PointerSensor, { activationConstraint: { distance: 8 } }),
        useSensor(KeyboardSensor, { coordinateGetter: sortableKeyboardCoordinates })
    );

    // Show toast messages
    const showToast = (msg, type = 'success') => {
        setToast({ msg, type });
        setTimeout(() => setToast(null), 3000);
    };

    // Load form data (categories, technologies, instructors)
    useEffect(() => {
        api.get('/admin/form-data').then(({ data }) => setFormData(data)).catch(console.error);
    }, []);

    // Load course if editing
    useEffect(() => {
        if (isNew) return;
        setLoading(true);
        api.get(`/admin/courses/${id}`)
            .then(({ data }) => {
                setCourse(data);
                setLessons(data.lessons || []);
                setSelectedTechs(data.technologies?.map(t => t.id) || []);
                setLoading(false);
            })
            .catch(() => {
                setLoading(false);
                showToast('Ошибка загрузки курса', 'error');
            });
    }, [id, isNew]);

    // Handle course form changes
    const handleCourseChange = (field, value) => {
        setCourse(prev => ({ ...prev, [field]: value }));
    };

    // Handle array fields (requirements, what_you_will_learn, target_audience)
    const handleArrayField = (field, index, value) => {
        setCourse(prev => {
            const arr = [...(prev[field] || [])];
            arr[index] = value;
            return { ...prev, [field]: arr };
        });
    };

    const addArrayField = (field) => {
        setCourse(prev => ({ ...prev, [field]: [...(prev[field] || []), ''] }));
    };

    const removeArrayField = (field, index) => {
        setCourse(prev => {
            const arr = [...(prev[field] || [])];
            arr.splice(index, 1);
            return { ...prev, [field]: arr };
        });
    };

    // Toggle technology
    const toggleTech = (techId) => {
        setSelectedTechs(prev =>
            prev.includes(techId) ? prev.filter(t => t !== techId) : [...prev, techId]
        );
    };

    // Save course
    const handleSaveCourse = async () => {
        setSaving(true);
        try {
            let savedCourse;
            if (isNew) {
                const { data } = await api.post('/admin/courses', course);
                savedCourse = data;
            } else {
                const { data } = await api.put(`/admin/courses/${id}`, course);
                savedCourse = data;
            }

            // Save technologies
            await api.put(`/admin/courses/${savedCourse.id}`, { technologies: selectedTechs });

            showToast(isNew ? 'Курс создан!' : 'Курс сохранен!');

            if (isNew) {
                navigate(`/admin/courses/${savedCourse.id}`, { replace: true });
            }
        } catch (err) {
            showToast('Ошибка сохранения: ' + (err.response?.data?.message || err.message), 'error');
        }
        setSaving(false);
    };

    // Save lesson
    const handleSaveLesson = async (lessonData) => {
        try {
            if (lessonData.id) {
                await api.put(`/admin/lessons/${lessonData.id}`, lessonData);
                setLessons(prev => prev.map(l => l.id === lessonData.id ? { ...l, ...lessonData } : l));
                showToast('Урок обновлен');
            } else {
                const { data } = await api.post('/admin/lessons', {
                    ...lessonData,
                    course_id: isNew ? null : id,
                    sort_order: lessons.length,
                });
                // Если курс уже создан, добавляем урок
                if (!isNew && id) {
                    data.course_id = Number(id);
                    setLessons(prev => [...prev, data]);
                }
                showToast('Урок создан');
            }
            setLessonEditor(null);
        } catch (err) {
            showToast('Ошибка: ' + (err.response?.data?.message || err.message), 'error');
        }
    };

    // Delete lesson
    const handleDeleteLesson = async (lesson) => {
        if (!window.confirm(`Удалить урок "${lesson.title}"?`)) return;
        try {
            await api.delete(`/admin/lessons/${lesson.id}`);
            setLessons(prev => prev.filter(l => l.id !== lesson.id));
            showToast('Урок удален');
        } catch (err) {
            showToast('Ошибка удаления', 'error');
        }
    };

    // Reorder lessons (drag & drop)
    const handleDragEnd = async (event) => {
        const { active, over } = event;
        if (!over || active.id === over.id) return;

        const oldIndex = lessons.findIndex(l => l.id === active.id);
        const newIndex = lessons.findIndex(l => l.id === over.id);
        const reordered = arrayMove(lessons, oldIndex, newIndex);
        const updated = reordered.map((l, i) => ({ ...l, sort_order: i }));
        setLessons(updated);

        // Save order to backend
        if (!isNew && id) {
            try {
                await api.post('/admin/lessons/reorder', {
                    course_id: Number(id),
                    lessons: updated.map(l => ({ id: l.id, sort_order: l.sort_order })),
                });
            } catch (err) {
                console.error('Reorder failed:', err);
            }
        }
    };

    if (loading) {
        return (
            <div className="flex items-center justify-center h-64">
                <div className="w-8 h-8 border border-[#00ff41]/30 border-t-[#00ff41] animate-spin" />
            </div>
        );
    }

    return (
        <div className="space-y-5">
            {/* Toast */}
            {toast && (
                <div className={`fixed top-4 right-4 z-50 border px-4 py-3 text-xs tracking-wider font-bold transition-all ${
                    toast.type === 'error'
                        ? 'border-[#ff0040]/50 bg-[#ff0040]/10 text-[#ff0040]'
                        : 'border-[#00ff41]/50 bg-[#00ff41]/10 text-[#00ff41]'
                }`}>
                    {toast.type === 'error' ? '⚠ ' : '✓ '}{toast.msg}
                </div>
            )}

            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-[#00ff41] tracking-wider" style={{ textShadow: '0 0 20px rgba(0,255,65,0.3)' }}>
                        {isNew ? 'НОВЫЙ КУРС' : 'РЕДАКТИРОВАНИЕ КУРСА'}
                    </h1>
                    {!isNew && <p className="text-xs text-[#00ff41]/40 tracking-wider mt-1">{course.title}</p>}
                </div>
                <div className="flex space-x-3">
                    <button onClick={() => navigate('/admin/courses')} className="px-4 py-2 text-xs tracking-widest font-bold border border-[#00ff41]/30 text-[#00ff41]/70 hover:border-[#00ff41] transition-all">
                        НАЗАД
                    </button>
                    {!isNew && course.status === 'draft' && (
                        <button onClick={async () => {
                            await api.post(`/admin/courses/${id}/publish`);
                            showToast('Курс опубликован!');
                            setCourse(prev => ({ ...prev, status: 'published' }));
                        }} className="px-4 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all">
                            ОПУБЛИКОВАТЬ
                        </button>
                    )}
                    <button onClick={handleSaveCourse} disabled={saving}
                        className="px-6 py-2 text-xs tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all disabled:opacity-50"
                        style={{ boxShadow: '0 0 15px rgba(0,255,65,0.3)' }}>
                        {saving ? 'СОХРАНЕНИЕ...' : 'СОХРАНИТЬ'}
                    </button>
                </div>
            </div>

            {/* Tabs */}
            <div className="flex border-b border-[#00ff41]/20">
                {[
                    { key: 'details', label: 'ОСНОВНАЯ ИНФОРМАЦИЯ' },
                    { key: 'content', label: 'СОДЕРЖИМОЕ' },
                    { key: 'lessons', label: `УРОКИ (${lessons.length})` },
                    { key: 'tests', label: `ТЕСТЫ (${lessons.filter(l => l.type === 'quiz').length})` },
                    { key: 'code', label: `КОД (${lessons.filter(l => l.type === 'coding').length})` },
                ].map((t) => (
                    <button
                        key={t.key}
                        onClick={() => setTab(t.key)}
                        className={`px-5 py-3 text-xs tracking-widest font-bold border-b-2 transition-all ${
                            tab === t.key
                                ? 'border-[#00ff41] text-[#00ff41]'
                                : 'border-transparent text-[#00ff41]/40 hover:text-[#00ff41]/70'
                        }`}
                    >
                        {t.label}
                    </button>
                ))}
            </div>

            {/* Tab: Details */}
            {tab === 'details' && (
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Main info */}
                    <div className="lg:col-span-2 space-y-4">
                        <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-5 space-y-4">
                            <div className="text-[10px] tracking-[0.2em] text-[#00ff41]/40 font-bold">ОСНОВНАЯ ИНФОРМАЦИЯ</div>

                            <div>
                                <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">НАЗВАНИЕ КУРСА</label>
                                <input
                                    type="text"
                                    value={course.title}
                                    onChange={(e) => handleCourseChange('title', e.target.value)}
                                    className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-sm text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                    placeholder="Введите название курса..."
                                />
                            </div>

                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">КАТЕГОРИЯ</label>
                                    <select
                                        value={course.category_id}
                                        onChange={(e) => handleCourseChange('category_id', e.target.value)}
                                        className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                    >
                                        <option value="">Без категории</option>
                                        {formData.categories?.map(cat => (
                                            <option key={cat.id} value={cat.id}>{cat.name}</option>
                                        ))}
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">УРОВЕНЬ</label>
                                    <select
                                        value={course.level}
                                        onChange={(e) => handleCourseChange('level', e.target.value)}
                                        className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                    >
                                        <option value="beginner">Начальный</option>
                                        <option value="intermediate">Средний</option>
                                        <option value="advanced">Продвинутый</option>
                                        <option value="expert">Эксперт</option>
                                    </select>
                                </div>
                            </div>

                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ЯЗЫК</label>
                                    <select
                                        value={course.language}
                                        onChange={(e) => handleCourseChange('language', e.target.value)}
                                        className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                    >
                                        <option value="ru">Русский</option>
                                        <option value="az">Azərbaycan</option>
                                        <option value="en">English</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ЦЕНА (₽)</label>
                                    <input
                                        type="number"
                                        value={course.price}
                                        onChange={(e) => handleCourseChange('price', Number(e.target.value))}
                                        className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                        min="0"
                                    />
                                </div>
                            </div>

                            <div>
                                <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">КРАТКОЕ ОПИСАНИЕ</label>
                                <textarea
                                    value={course.description}
                                    onChange={(e) => handleCourseChange('description', e.target.value)}
                                    className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors h-20 resize-y"
                                    placeholder="Краткое описание курса..."
                                />
                            </div>

                            <div>
                                <label className="block text-[10px] tracking-widest text-[#00ff41]/50 mb-1 font-bold">ПОЛНОЕ ОПИСАНИЕ (MARKDOWN)</label>
                                <textarea
                                    value={course.full_description}
                                    onChange={(e) => handleCourseChange('full_description', e.target.value)}
                                    className="w-full bg-transparent border border-[#00ff41]/20 px-3 py-2 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors h-32 resize-y font-mono"
                                    placeholder="Полное описание курса в Markdown..."
                                />
                            </div>

                            <div className="grid grid-cols-2 gap-4">
                                {[
                                    { key: 'subscription_required', label: 'ТРЕБУЕТ ПОДПИСКУ' },
                                    { key: 'featured', label: 'РЕКОМЕНДУЕМЫЙ' },
                                ].map(({ key, label }) => (
                                    <label key={key} className="flex items-center space-x-2 px-3 py-2 border border-[#00ff41]/20 cursor-pointer hover:border-[#00ff41]/50 transition-colors">
                                        <input
                                            type="checkbox"
                                            checked={course[key]}
                                            onChange={(e) => handleCourseChange(key, e.target.checked)}
                                            className="accent-[#00ff41]"
                                        />
                                        <span className="text-xs text-[#00ff41]/70 tracking-wider">{label}</span>
                                    </label>
                                ))}
                            </div>
                        </div>
                    </div>

                    {/* Sidebar */}
                    <div className="space-y-4">
                        {/* Image */}
                        <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                            <div className="text-[10px] tracking-[0.2em] text-[#00ff41]/40 font-bold mb-3">ИЗОБРАЖЕНИЕ КУРСА</div>
                            <ImageDropzone
                                currentImage={course.featured_image}
                                onUpload={(url) => handleCourseChange('featured_image', url)}
                                onRemove={() => handleCourseChange('featured_image', '')}
                            />
                        </div>

                        {/* Technologies */}
                        <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                            <div className="text-[10px] tracking-[0.2em] text-[#00ff41]/40 font-bold mb-3">ТЕХНОЛОГИИ</div>
                            <div className="flex flex-wrap gap-2">
                                {formData.technologies?.map(tech => (
                                    <button
                                        key={tech.id}
                                        onClick={() => toggleTech(tech.id)}
                                        className={`px-3 py-1.5 text-[10px] tracking-wider font-bold border transition-all ${
                                            selectedTechs.includes(tech.id)
                                                ? 'border-[#00ff41] text-[#00ff41] bg-[#00ff41]/10'
                                                : 'border-[#00ff41]/20 text-[#00ff41]/50 hover:border-[#00ff41]/50'
                                        }`}
                                    >
                                        {tech.name}
                                    </button>
                                ))}
                            </div>
                        </div>

                        {/* Status */}
                        <div className="border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                            <div className="text-[10px] tracking-[0.2em] text-[#00ff41]/40 font-bold mb-3">СТАТУС</div>
                            <div className="flex space-x-2">
                                {['draft', 'published', 'archived'].map(status => (
                                    <button
                                        key={status}
                                        onClick={() => handleCourseChange('status', status)}
                                        className={`flex-1 py-2 text-[10px] tracking-widest font-bold border transition-all ${
                                            course.status === status
                                                ? status === 'published' ? 'border-[#00ff41] text-[#00ff41] bg-[#00ff41]/10'
                                                    : status === 'draft' ? 'border-[#ffaa00] text-[#ffaa00] bg-[#ffaa00]/10'
                                                    : 'border-[#ff0040] text-[#ff0040] bg-[#ff0040]/10'
                                                : 'border-[#00ff41]/20 text-[#00ff41]/40 hover:border-[#00ff41]/50'
                                        }`}
                                    >
                                        {status === 'published' ? 'PUB' : status === 'draft' ? 'DRAFT' : 'ARCH'}
                                    </button>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* Tab: Content */}
            {tab === 'content' && (
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {['requirements', 'what_you_will_learn', 'target_audience'].map(field => (
                        <div key={field} className="border border-[#00ff41]/20 bg-[#050505]/80 p-4">
                            <div className="flex items-center justify-between mb-3">
                                <div className="text-[10px] tracking-[0.2em] text-[#00ff41]/40 font-bold">
                                    {field === 'requirements' ? 'ЧТО НУЖНО ЗНАТЬ' : field === 'what_you_will_learn' ? 'ЧЕМУ НАУЧИТЕСЬ' : 'ДЛЯ КОГО КУРС'}
                                </div>
                                <button onClick={() => addArrayField(field)} className="text-[#00ff41]/50 hover:text-[#00ff41] text-xs transition-colors">+ ДОБАВИТЬ</button>
                            </div>
                            <div className="space-y-2">
                                {(course[field] || []).map((item, i) => (
                                    <div key={i} className="flex space-x-2">
                                        <input
                                            type="text"
                                            value={item}
                                            onChange={(e) => handleArrayField(field, i, e.target.value)}
                                            className="flex-1 bg-transparent border border-[#00ff41]/20 px-2 py-1.5 text-xs text-[#c0c0c0] outline-none focus:border-[#00ff41] transition-colors"
                                            placeholder="Пункт..."
                                        />
                                        <button onClick={() => removeArrayField(field, i)} className="px-2 text-[#ff0040]/50 hover:text-[#ff0040] transition-colors">✕</button>
                                    </div>
                                ))}
                            </div>
                        </div>
                    ))}
                </div>
            )}

            {/* Tab: Lessons */}
            {tab === 'lessons' && (
                <div className="border border-[#00ff41]/20 bg-[#050505]/80">
                    {/* Actions bar */}
                    <div className="flex items-center justify-between px-4 py-3 border-b border-[#00ff41]/20">
                        <span className="text-[10px] tracking-widest text-[#00ff41]/40 font-bold">
                            ПЕРЕТАСКИВАЙТЕ УРОКИ ДЛЯ СОРТИРОВКИ
                        </span>
                        <button
                            onClick={() => setLessonEditor({})}
                            className="px-3 py-1.5 text-[10px] tracking-widest font-bold border border-[#00ff41] text-[#00ff41] hover:bg-[#00ff41]/10 transition-all"
                        >
                            + НОВЫЙ УРОК
                        </button>
                    </div>

                    {/* Lessons list */}
                    {lessons.length === 0 ? (
                        <div className="text-center py-12">
                            <div className="text-[#00ff41]/20 text-4xl mb-4">◈</div>
                            <div className="text-xs text-[#00ff41]/40 tracking-wider">УРОКИ НЕ ДОБАВЛЕНЫ</div>
                            {isNew && (
                                <p className="text-[10px] text-[#00ff41]/30 mt-2">Сначала сохраните курс, затем добавляйте уроки</p>
                            )}
                        </div>
                    ) : (
                        <DndContext sensors={sensors} collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
                            <SortableContext items={lessons.map(l => l.id)} strategy={verticalListSortingStrategy}>
                                <div className="divide-y divide-[#00ff41]/5">
                                    {lessons.map((lesson, i) => (
                                        <SortableLesson
                                            key={lesson.id}
                                            lesson={lesson}
                                            index={i}
                                            onEdit={(l) => setLessonEditor(l)}
                                            onDelete={handleDeleteLesson}
                                            onEditQuiz={(l) => setQuizEditor(l)}
                                            onEditExercise={(l) => setExerciseEditor(l)}
                                        />
                                    ))}
                                </div>
                            </SortableContext>
                        </DndContext>
                    )}
                </div>
            )}

            {/* Tab: Tests */}
            {tab === 'tests' && (
                <div className="border border-[#00ff41]/20 bg-[#050505]/80">
                    <div className="flex items-center justify-between px-4 py-3 border-b border-[#00ff41]/20">
                        <span className="text-[10px] tracking-widest text-[#00ff41]/40 font-bold">
                            УРОКИ С ТИПОМ «QUIZ» — НАЖМИТЕ «TEST» ДЛЯ РЕДАКТИРОВАНИЯ ВОПРОСОВ
                        </span>
                    </div>
                    {lessons.filter(l => l.type === 'quiz').length === 0 ? (
                        <div className="text-center py-12">
                            <div className="text-[#00ff41]/20 text-4xl mb-4">?</div>
                            <div className="text-xs text-[#00ff41]/40 tracking-wider">ТЕСТОВЫХ УРОКОВ НЕТ</div>
                            <p className="text-[10px] text-[#00ff41]/30 mt-2">Добавьте урок с типом «Quiz» во вкладке «УРОКИ»</p>
                        </div>
                    ) : (
                        <div className="divide-y divide-[#00ff41]/5">
                            {lessons.filter(l => l.type === 'quiz').map((lesson, i) => (
                                <div key={lesson.id} className="flex items-center px-4 py-3 hover:bg-[#00ff41]/[0.02] transition-colors group">
                                    <div className="w-8 text-[10px] text-[#00ff41]/30 font-mono">{i + 1}</div>
                                    <div className="flex-1">
                                        <div className="text-xs text-[#c0c0c0] font-bold">{lesson.title}</div>
                                        <div className="text-[10px] text-[#00ff41]/30">
                                            {lesson.quiz?.questions?.length || 0} вопросов · Прохождение: {lesson.quiz?.passing_score || 70}%
                                        </div>
                                    </div>
                                    <button
                                        onClick={() => setQuizEditor(lesson)}
                                        className="px-3 py-1.5 text-[10px] tracking-widest font-bold border border-[#ffaa00]/30 text-[#ffaa00]/70 hover:border-[#ffaa00] hover:text-[#ffaa00] transition-all"
                                    >
                                        ОТКРЫТЬ ТЕСТ
                                    </button>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            )}

            {/* Tab: Code */}
            {tab === 'code' && (
                <div className="border border-[#00ff41]/20 bg-[#050505]/80">
                    <div className="flex items-center justify-between px-4 py-3 border-b border-[#00ff41]/20">
                        <span className="text-[10px] tracking-widest text-[#00ff41]/40 font-bold">
                            УРОКИ С ТИПОМ «CODING» — НАЖМИТЕ «CODE» ДЛЯ РЕДАКТИРОВАНИЯ УПРАЖНЕНИЯ
                        </span>
                    </div>
                    {lessons.filter(l => l.type === 'coding').length === 0 ? (
                        <div className="text-center py-12">
                            <div className="text-[#00ff41]/20 text-4xl mb-4">💻</div>
                            <div className="text-xs text-[#00ff41]/40 tracking-wider">КОДИНГ-УРОКОВ НЕТ</div>
                            <p className="text-[10px] text-[#00ff41]/30 mt-2">Добавьте урок с типом «Coding» во вкладке «УРОКИ»</p>
                        </div>
                    ) : (
                        <div className="divide-y divide-[#00ff41]/5">
                            {lessons.filter(l => l.type === 'coding').map((lesson, i) => (
                                <div key={lesson.id} className="flex items-center px-4 py-3 hover:bg-[#00ff41]/[0.02] transition-colors group">
                                    <div className="w-8 text-[10px] text-[#00ff41]/30 font-mono">{i + 1}</div>
                                    <div className="flex-1">
                                        <div className="text-xs text-[#c0c0c0] font-bold">{lesson.title}</div>
                                        <div className="text-[10px] text-[#00ff41]/30">
                                            {lesson.exercises?.[0]?.title || 'Упражнение не создано'} · {lesson.exercises?.[0]?.language || '—'}
                                        </div>
                                    </div>
                                    <button
                                        onClick={() => setExerciseEditor(lesson)}
                                        className="px-3 py-1.5 text-[10px] tracking-widest font-bold border border-[#a855f7]/30 text-[#a855f7]/70 hover:border-[#a855f7] hover:text-[#a855f7] transition-all"
                                    >
                                        ОТКРЫТЬ УПРАЖНЕНИЕ
                                    </button>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            )}

            {/* Lesson Editor Modal */}
            {lessonEditor && (
                <LessonEditor
                    lesson={lessonEditor.id ? lessonEditor : null}
                    onSave={handleSaveLesson}
                    onClose={() => setLessonEditor(null)}
                />
            )}

            {/* Quiz Editor Modal */}
            {quizEditor && (
                <QuizEditor
                    lesson={quizEditor}
                    onClose={() => {
                        setQuizEditor(null);
                        // Reload lessons to get updated quiz data
                        if (!isNew && id) {
                            api.get(`/admin/courses/${id}`).then(({ data }) => {
                                setLessons(data.lessons || []);
                            });
                        }
                    }}
                />
            )}

            {/* Exercise Editor Modal */}
            {exerciseEditor && (
                <ExerciseEditor
                    lesson={exerciseEditor}
                    exercise={exerciseEditor.exercises?.[0] || null}
                    onClose={() => setExerciseEditor(null)}
                    onSave={() => {
                        setExerciseEditor(null);
                        if (!isNew && id) {
                            api.get(`/admin/courses/${id}`).then(({ data }) => {
                                setLessons(data.lessons || []);
                            });
                        }
                    }}
                />
            )}
        </div>
    );
}
