<x-filament-panels::page>
    @if($this->walletData)
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">⚠️ SENSITIVE INFORMATION</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <p>Never share your private key or mnemonic phrase with anyone. Store them securely offline.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wallet Info -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">{{ $this->walletData['wallet_name'] }}</h2>
            
            <!-- Address -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Wallet Address</label>
                <div class="flex">
                    <input type="text" readonly value="{{ $this->walletData['address'] }}" 
                           class="flex-1 block w-full rounded-l-md border-gray-300 bg-gray-50 text-sm">
                    <button onclick="copyToClipboard('{{ $this->walletData['address'] }}')" 
                            class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 rounded-r-md bg-gray-50 text-gray-500 hover:bg-gray-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Private Key -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">🔐 Private Key</label>
                <div class="flex">
                    <textarea readonly class="flex-1 block w-full rounded-l-md border-gray-300 bg-gray-50 text-sm" rows="2">{{ $this->walletData['private_key'] }}</textarea>
                    <button onclick="copyToClipboard('{{ $this->walletData['private_key'] }}')" 
                            class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 rounded-r-md bg-gray-50 text-gray-500 hover:bg-gray-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                </div>
                <p class="mt-1 text-xs text-gray-500">Use this to import wallet into other applications</p>
            </div>

            <!-- Mnemonic -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">📝 Mnemonic Phrase (Recovery Words)</label>
                <div class="flex">
                    <textarea readonly class="flex-1 block w-full rounded-l-md border-gray-300 bg-gray-50 text-sm" rows="3">{{ $this->walletData['mnemonic_phrase'] }}</textarea>
                    <button onclick="copyToClipboard('{{ $this->walletData['mnemonic_phrase'] }}')" 
                            class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 rounded-r-md bg-gray-50 text-gray-500 hover:bg-gray-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                </div>
                <p class="mt-1 text-xs text-gray-500">Write these words down and store safely offline</p>
            </div>

            <!-- Type Badge -->
            <div class="mb-6">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                    {{ $this->walletData['type'] === 'EVM' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                    {{ $this->walletData['type'] }} Wallet
                </span>
            </div>
        </div>

        <!-- Back Button -->
        <div class="flex justify-center">
            <a href="{{ route('filament.admin.resources.wallets.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                ← Back to Wallets
            </a>
        </div>
    </div>
    @else
    <div class="text-center py-12">
        <p class="text-gray-500">No wallet data available.</p>
        <a href="{{ route('filament.admin.resources.wallets.index') }}" class="text-indigo-600 hover:text-indigo-900">
            Go back to wallets
        </a>
    </div>
    @endif

    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            // Show success notification
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: 'Copied to clipboard!',
                    type: 'success'
                }
            }));
        }).catch(function(err) {
            console.error('Could not copy text: ', err);
        });
    }
    </script>
</x-filament-panels::page>
