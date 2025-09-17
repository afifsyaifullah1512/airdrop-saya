<div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-6">
    <div class="flex items-center mb-4">
        <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.08 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-red-800 dark:text-red-200">
            Error Mengakses Informasi Keamanan
        </h3>
    </div>

    <div class="space-y-4">
        <p class="text-red-700 dark:text-red-300">
            Terjadi error saat mengakses informasi keamanan wallet:
        </p>
        
        <div class="bg-red-100 dark:bg-red-900/40 border border-red-200 dark:border-red-700 rounded p-3">
            <code class="text-sm text-red-800 dark:text-red-200">{{ $error }}</code>
        </div>
        
        <div class="text-sm text-red-600 dark:text-red-400">
            <p><strong>Kemungkinan penyebab:</strong></p>
            <ul class="list-disc list-inside mt-2 space-y-1">
                <li>Data wallet tidak ter-encrypt dengan benar</li>
                <li>Key encryption berubah</li>
                <li>Database corruption</li>
                <li>Wallet dibuat dengan versi lama</li>
            </ul>
        </div>
        
        <div class="text-sm text-red-600 dark:text-red-400">
            <p><strong>Solusi:</strong></p>
            <ul class="list-disc list-inside mt-2 space-y-1">
                <li>Coba buat wallet baru</li>
                <li>Check log aplikasi untuk detail error</li>
                <li>Hubungi developer jika masalah berlanjut</li>
            </ul>
        </div>
    </div>
</div>
