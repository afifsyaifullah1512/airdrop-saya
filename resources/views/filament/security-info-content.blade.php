<style>
/* SIMPLE - PERLEBAR CONTAINER ANJING! */
.fi-main.max-w-7xl {
    max-width: none !important; /* HAPUS LIMIT WIDTH */
}

.fi-main {
    max-width: 100vw !important; /* FULL VIEWPORT WIDTH */
}

/* TABLE PAKE FULL WIDTH */
.fi-ta-table,
.fi-ta-content {
    width: 100% !important;
    max-width: 100% !important;
}

/* HAPUS SEMUA CONTAINER LIMITS */
.mx-auto.max-w-7xl.fi-main {
    max-width: 100% !important;
}

/* DEBUG BACKGROUND */
.fi-main {
    background: rgba(255, 0, 0, 0.1) !important;
}

/* Better private key display */
.security-key-display {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 16px;
    font-family: 'SF Mono', Monaco, 'Cascadia Code', 'Roboto Mono', Consolas, 'Courier New', monospace;
    font-size: 12px;
    line-height: 1.6;
    word-break: break-all;
    overflow-wrap: break-word;
    max-width: 100%;
    white-space: pre-wrap;
}

.dark .security-key-display {
    background: #1e293b;
    border-color: #475569;
    color: #f1f5f9;
}

.fi-modal-dialog {
    max-width: 90vw !important;
}
</style>

<script src="{{ asset('js/layout-fix.js') }}"></script>

<div class="space-y-6 security-info-container">
    <!-- Header -->
    <div class="flex items-center mb-4">
        <svg class="w-6 h-6 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Informasi Keamanan Wallet
        </h3>
    </div>

    <!-- Mnemonic Phrase -->
    @if($mnemonic !== 'N/A')
    <div class="border border-red-200 dark:border-red-800 rounded-lg p-4 bg-red-50 dark:bg-red-900/20">
        <div class="flex items-center justify-between mb-2">
            <h4 class="font-semibold text-red-800 dark:text-red-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                Mnemonic Phrase (Seed Phrase)
            </h4>
            <button onclick="copyToClipboard('{{ $mnemonic }}')"
                    class="text-xs px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                Copy
            </button>
        </div>
        <p class="text-xs text-red-600 dark:text-red-400 mb-2">
            ⚠️ SANGAT RAHASIA! Jangan pernah bagikan ke siapapun!
        </p>
        <div class="security-key-display">
            {{ $mnemonic }}
        </div>
    </div>
    @endif

    <!-- EVM Private Key -->
    @if($evm_private_key !== 'N/A' && (!isset($wallet_type) || $wallet_type !== 'SOL'))
    <div class="border border-blue-200 dark:border-blue-800 rounded-lg p-4 bg-blue-50 dark:bg-blue-900/20">
        <div class="flex items-center justify-between mb-2">
            <h4 class="font-semibold text-blue-800 dark:text-blue-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1721 9z"></path>
                </svg>
                @if(isset($wallet_type) && $wallet_type === 'EVM')
                    Private Key ({{ $wallet_type ?? 'EVM' }})
                @else
                    EVM Private Key (Ethereum, BSC, Polygon)
                @endif
            </h4>
            <button onclick="copyToClipboard('{{ $evm_private_key }}')"
                    class="text-xs px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                Copy
            </button>
        </div>
        <p class="text-xs text-blue-600 dark:text-blue-400 mb-2">
            Import ke MetaMask atau wallet EVM lainnya
        </p>
        <div class="security-key-display">
            {{ $evm_private_key }}
        </div>
    </div>
    @endif

    <!-- Solana Private Key -->
    @if($solana_private_key !== 'N/A')
    <div class="border border-purple-200 dark:border-purple-800 rounded-lg p-4 bg-purple-50 dark:bg-purple-900/20">
        <div class="flex items-center justify-between mb-2">
            <h4 class="font-semibold text-purple-800 dark:text-purple-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1721 9z"></path>
                </svg>
                Solana Private Key (Base58 Format)
            </h4>
            <button onclick="copyToClipboard('{{ $solana_private_key }}')"
                    class="text-xs px-2 py-1 bg-purple-600 text-white rounded hover:bg-purple-700">
                Copy
            </button>
        </div>
        <p class="text-xs text-purple-600 dark:text-purple-400 mb-2">
            Import ke Phantom atau wallet Solana lainnya
        </p>
        <div class="security-key-display">
            {{ $solana_private_key }}
        </div>
    </div>
    @endif

    @if($mnemonic === 'N/A' && $evm_private_key === 'N/A' && $solana_private_key === 'N/A')
    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-amber-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.08 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <div>
                <h5 class="font-semibold text-amber-800 dark:text-amber-200">Informasi Keamanan Tidak Tersedia</h5>
                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                    Wallet ini dibuat dengan versi lama atau belum memiliki data keamanan yang lengkap. 
                    Silakan buat wallet baru untuk mendapatkan fitur multi-chain yang lengkap.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Warning -->
    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-amber-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.08 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <div>
                <h5 class="font-semibold text-amber-800 dark:text-amber-200 mb-1">Peringatan Keamanan</h5>
                <ul class="text-sm text-amber-700 dark:text-amber-300 list-disc list-inside space-y-1">
                    <li>Jangan pernah bagikan informasi ini ke siapapun</li>
                    <li>Simpan di tempat yang aman dan offline</li>
                    <li>Backup mnemonic phrase di kertas/hardware wallet</li>
                    <li>Siapapun yang memiliki info ini bisa mengakses dana Anda</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Show notification using Filament
        window.dispatchEvent(new CustomEvent('banner-message', {
            detail: { style: 'success', message: 'Disalin ke clipboard!' }
        }));
    }).catch(err => {
        console.error('Failed to copy: ', err);
        window.dispatchEvent(new CustomEvent('banner-message', {
            detail: { style: 'danger', message: 'Gagal menyalin ke clipboard' }
        }));
    });
}
</script>
