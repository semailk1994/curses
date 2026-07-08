import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { Provider } from 'react-redux';
import { store } from './store/index';
import { AuthProvider } from './context/AuthContext';
import { ThemeProvider } from './context/ThemeContext';
import './i18n';
import Layout from './components/Layout';
import AdminLayout from './components/AdminLayout';
import Home from './pages/Home';
import Courses from './pages/courses/Courses';
import CourseDetail from './pages/courses/CourseDetail';
import LessonView from './pages/lessons/LessonView';
import ExercisePage from './pages/lessons/ExercisePage';
import Profile from './pages/profile/Profile';
import Dashboard from './pages/profile/Dashboard';
import Subscriptions from './pages/subscriptions/Subscriptions';
import MySubscription from './pages/subscriptions/MySubscription';
import AdminSubscriptions from './pages/admin/Subscriptions';
import Blog from './pages/blog/Blog';
import BlogPost from './pages/blog/BlogPost';
import Login from './pages/auth/Login';
import Register from './pages/auth/Register';
import AdminDashboard from './pages/admin/Dashboard';
import AdminUsers from './pages/admin/Users';
import AdminCourses from './pages/admin/Courses';
import AdminCourseEditor from './pages/admin/CourseEditor';
import AdminCategories from './pages/admin/Categories';
import AdminSettings from './pages/admin/Settings';
import AdminQuizzes from './pages/admin/Quizzes';
import AdminExercises from './pages/admin/Exercises';
import ProtectedRoute from './components/ProtectedRoute';
import AdminRoute from './components/AdminRoute';

function App() {
    return (
        <Routes>
            {/* Public routes with Layout */}
            <Route element={<Layout />}>
                <Route path="/" element={<Home />} />
                <Route path="/courses" element={<Courses />} />
                <Route path="/courses/:slug" element={<CourseDetail />} />
                <Route path="/lessons/:slug" element={<LessonView />} />
                <Route path="/lessons/:slug/exercise" element={<ExercisePage />} />
                <Route path="/blog" element={<Blog />} />
                <Route path="/blog/:slug" element={<BlogPost />} />
                <Route path="/subscriptions" element={<Subscriptions />} />
                <Route path="/login" element={<Login />} />
                <Route path="/register" element={<Register />} />

                {/* Protected user routes */}
                <Route element={<ProtectedRoute />}>
                    <Route path="/dashboard" element={<Dashboard />} />
                    <Route path="/profile" element={<Profile />} />
                    <Route path="/my-courses" element={<Profile />} />
                    <Route path="/my-subscription" element={<MySubscription />} />
                </Route>
            </Route>

            {/* Admin routes - outside Layout, using AdminLayout directly */}
            <Route element={<AdminRoute />}>
                <Route path="/admin" element={<AdminLayout />}>
                    <Route index element={<AdminDashboard />} />
                    <Route path="users" element={<AdminUsers />} />
                    <Route path="courses" element={<AdminCourses />} />
                    <Route path="courses/:id" element={<AdminCourseEditor />} />
                    <Route path="categories" element={<AdminCategories />} />
                    <Route path="subscriptions" element={<AdminSubscriptions />} />
                    <Route path="quizzes" element={<AdminQuizzes />} />
                    <Route path="exercises" element={<AdminExercises />} />
                    <Route path="settings" element={<AdminSettings />} />
                </Route>
            </Route>
        </Routes>
    );
}

createRoot(document.getElementById('root')).render(
    <React.StrictMode>
        <Provider store={store}>
            <ThemeProvider>
                <AuthProvider>
                    <BrowserRouter>
                        <App />
                    </BrowserRouter>
                </AuthProvider>
            </ThemeProvider>
        </Provider>
    </React.StrictMode>
);
