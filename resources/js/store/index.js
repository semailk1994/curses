import { configureStore } from '@reduxjs/toolkit';
import coursesReducer from './coursesSlice';
import uiReducer from './uiSlice';

export const store = configureStore({
    reducer: {
        courses: coursesReducer,
        ui: uiReducer,
    },
});
