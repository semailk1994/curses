import React, { useState } from 'react';
import { useAuth } from '../../context/AuthContext';
import api from '../../utils/api';
import GlitchText from '../../components/GlitchText';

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
            <h1 className="text-2xl font-bold text-matrix-green mb-6">
                <GlitchText>PROFİL</GlitchText>
            </h1>
            <form onSubmit={handleSave} className="card-matrix space-y-4">
                <div>
                    <label className="block text-sm font-bold text-matrix-green mb-2 tracking-wider">AD SOYAD</label>
                    <input className="input-matrix" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} />
                </div>
                <div>
                    <label className="block text-sm font-bold text-matrix-green mb-2 tracking-wider">EMAIL</label>
                    <input className="input-matrix opacity-50" value={user?.email || ''} disabled />
                </div>
                <div>
                    <label className="block text-sm font-bold text-matrix-green mb-2 tracking-wider">TELEFON</label>
                    <input className="input-matrix" value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} />
                </div>
                <div>
                    <label className="block text-sm font-bold text-matrix-green mb-2 tracking-wider">BIO</label>
                    <textarea className="input-matrix" rows={3} value={form.bio} onChange={(e) => setForm({ ...form, bio: e.target.value })} />
                </div>
                <button type="submit" disabled={saving} className="btn-matrix">{saving ? 'YADDA SAXLANILIR...' : 'YADDA SAXLA'}</button>
            </form>
        </div>
    );
}
