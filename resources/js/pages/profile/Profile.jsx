import React, { useState } from 'react';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';

export default function Profile() {
    const { user, fetchUser } = useAuth();
    const [form, setForm] = useState({ name: user?.name || '', phone: user?.phone || '', bio: user?.bio || '' });
    const [saving, setSaving] = useState(false);

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            await api.put('/auth/profile', form);
            await fetchUser();
        } catch (err) { }
        setSaving(false);
    };

    return (
        <div className="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Profil</h1>
            <form onSubmit={handleSave} className="card space-y-4">
                <div>
                    <label className="block text-sm font-medium mb-1">Ad Soyad</label>
                    <input className="input-field" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} />
                </div>
                <div>
                    <label className="block text-sm font-medium mb-1">Email</label>
                    <input className="input-field bg-gray-50 dark:bg-gray-700" value={user?.email || ''} disabled />
                </div>
                <div>
                    <label className="block text-sm font-medium mb-1">Telefon</label>
                    <input className="input-field" value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} />
                </div>
                <div>
                    <label className="block text-sm font-medium mb-1">Bio</label>
                    <textarea className="input-field" rows={3} value={form.bio} onChange={(e) => setForm({ ...form, bio: e.target.value })} />
                </div>
                <button type="submit" disabled={saving} className="btn-primary">{saving ? 'Yadda saxlanılır...' : 'Yadda Saxla'}</button>
            </form>
        </div>
    );
}
