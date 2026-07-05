import React from 'react';
import GlitchText from '../../components/GlitchText';

export default function AdminSettings() {
    return (
        <div>
            <h1 className="text-2xl font-bold text-matrix-green mb-6">
                <GlitchText>AYARLAR</GlitchText>
            </h1>
            <div className="card-matrix">
                <p className="text-matrix-green/60">Sistem ayarları səhifəsi. Burada ümumi parametrləri, ödəniş və email ayarlarını konfiqurasiya edə bilərsiniz.</p>
                <div className="mt-4 p-4 border border-matrix-green/20 bg-matrix-green/5">
                    <p className="text-sm font-bold text-matrix-green tracking-wider">DEMO MƏLUMATLAR:</p>
                    <p className="text-sm text-matrix-green/60 mt-1">Admin: admin@devacademy.az / password</p>
                    <p className="text-sm text-matrix-green/60">İnstructor: instructor@devacademy.az / password</p>
                    <p className="text-sm text-matrix-green/60">Tələbə: ali@example.com / password</p>
                </div>
            </div>
        </div>
    );
}
