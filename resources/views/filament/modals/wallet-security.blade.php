<div class="space-y-6">
    <!-- Warning Banner -->
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">🚨 Sensitive Information</h3>
                <div class="mt-2 text-sm text-red-700">
                    <p>Never share your private key or mnemonic phrase. Store them securely offline.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Type Badge -->
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-medium text-gray-900">{{ $wallet->name }}</h3>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
            {{ $wallet->type === 'EVM' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
            {{ $wallet->type }} Wallet
        </span>
    </div>

    <!-- Address -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">📍 Wallet Address</label>
        <div class="relative">
            <input type="text" readonly value="{{ $wallet->address }}" 
                   id="address-{{ $wallet->id }}"
                   class="block w-full pr-10 border-gray-300 rounded-md bg-gray-50 text-sm font-mono">
            <button type="button" onclick="copyToClipboard('address-{{ $wallet->id }}')" 
                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <svg class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
            </button>
        </div>
        <p class="mt-1 text-xs text-gray-500">Use this address to receive crypto payments</p>
    </div>

    <!-- Private Key -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">🔐 Private Key</label>
        <div class="relative">
            <textarea readonly 
                      id="private-key-{{ $wallet->id }}"
                      class="block w-full pr-10 border-gray-300 rounded-md bg-gray-50 text-sm font-mono" 
                      rows="3">{{ $privateKey }}</textarea>
            <button type="button" onclick="copyToClipboard('private-key-{{ $wallet->id }}')" 
                    class="absolute top-2 right-2">
                <svg class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
            </button>
        </div>
        <p class="mt-1 text-xs text-gray-500">Import this into MetaMask or other wallets</p>
    </div>

    <!-- Mnemonic Phrase -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">📝 Recovery Phrase (Mnemonic)</label>
        <div class="relative">
            <textarea readonly 
                      id="mnemonic-{{ $wallet->id }}"
                      class="block w-full pr-10 border-gray-300 rounded-md bg-gray-50 text-sm font-mono" 
                      rows="4">{{ $mnemonic }}</textarea>
            <button type="button" onclick="copyToClipboard('mnemonic-{{ $wallet->id }}')" 
                    class="absolute top-2 right-2">
                <svg class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
            </button>
        </div>
        <p class="mt-1 text-xs text-gray-500">Write these 12 words down and store safely offline for wallet recovery</p>
    </div>

    <!-- Copy Success Message -->
    <div id="copy-success" class="hidden bg-green-50 border border-green-200 rounded-md p-3">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-800">Copied to clipboard!</p>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(elementId) {
    const element = document.getElementById(elementId);
    const text = element.value || element.textContent;
    
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const successDiv = document.getElementById('copy-success');
        successDiv.classList.remove('hidden');
        
        // Hide after 3 seconds
        setTimeout(() => {
            successDiv.classList.add('hidden');
        }, 3000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        alert('Copy failed. Please copy manually.');
    });
}
</script>
