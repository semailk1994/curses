import React from 'react';

export default function AdminSettings() {
    return (
        <div>
            <h1 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Ayarlar</h1>
            <div className="card">
                <p className="text-gray-500">Sistem ayarları səhifəsi. Burada ümumi parametrləri, ödəniş və email ayarlarını konfiqurasiya edə bilərsiniz.</p>
                <div className="mt-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <p className="text-sm font-medium">Demo məlumatlar:</p>
                    <p className="text-sm text-gray-500 mt-1">Admin: admin@devacademy.az / password</p>
                    <p className="text-sm text-gray-500">İnstructor: instructor@devacademy.az / password</p>
                    <p className="text-sm text-gray-500">Tələbə: ali@example.com / password</p>
                </div>
            </div>
        </div>
    );
}
