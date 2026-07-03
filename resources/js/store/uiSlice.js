import { createSlice } from '@reduxjs/toolkit';

const uiSlice = createSlice({
    name: 'ui',
    initialState: {
        sidebarOpen: false,
        notifications: [],
        searchOpen: false,
    },
    reducers: {
        toggleSidebar: (state) => { state.sidebarOpen = !state.sidebarOpen; },
        setSidebarOpen: (state, action) => { state.sidebarOpen = action.payload; },
        setSearchOpen: (state, action) => { state.searchOpen = action.payload; },
        addNotification: (state, action) => {
            state.notifications.push({ id: Date.now(), ...action.payload });
        },
        removeNotification: (state, action) => {
            state.notifications = state.notifications.filter(n => n.id !== action.payload);
        },
    },
});

export const { toggleSidebar, setSidebarOpen, setSearchOpen, addNotification, removeNotification } = uiSlice.actions;
export default uiSlice.reducer;
