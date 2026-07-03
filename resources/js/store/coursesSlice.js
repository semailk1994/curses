import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import api from '../utils/api';

export const fetchCourses = createAsyncThunk('courses/fetchAll', async (params) => {
    const { data } = await api.get('/courses', { params });
    return data;
});

export const fetchCourseDetail = createAsyncThunk('courses/fetchDetail', async (slug) => {
    const { data } = await api.get(`/courses/${slug}`);
    return data;
});

const coursesSlice = createSlice({
    name: 'courses',
    initialState: {
        items: [],
        current: null,
        loading: false,
        error: null,
    },
    reducers: {},
    extraReducers: (builder) => {
        builder
            .addCase(fetchCourses.pending, (state) => { state.loading = true; state.error = null; })
            .addCase(fetchCourses.fulfilled, (state, action) => {
                state.loading = false;
                state.items = action.payload.data || action.payload;
            })
            .addCase(fetchCourses.rejected, (state, action) => {
                state.loading = false;
                state.error = action.error.message;
            })
            .addCase(fetchCourseDetail.pending, (state) => { state.loading = true; })
            .addCase(fetchCourseDetail.fulfilled, (state, action) => {
                state.loading = false;
                state.current = action.payload;
            })
            .addCase(fetchCourseDetail.rejected, (state, action) => {
                state.loading = false;
                state.error = action.error.message;
            });
    },
});

export default coursesSlice.reducer;
