<x-filament-panels::page>
    <div class="max-w-6xl mx-auto px-4">        
        <!-- 3 Column Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($this->getAirdrops() as $airdrop)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <!-- Project Image -->
                    <div class="p-4">
                        <div style="width: 100%; height: 200px;" class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
                            @if($airdrop->project_image)
                                <img src="{{ Storage::disk('public')->url($airdrop->project_image) }}" 
                                     alt="{{ $airdrop->project_name }}" 
                                     style="width: 100%; height: 200px; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 200px;" class="bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center rounded-lg">
                                    <div class="text-4xl text-white font-bold">{{ strtoupper(substr($airdrop->project_name, 0, 1)) }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Project Info -->
                    <div class="px-4 pb-5">
                        <!-- Project Name -->
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 leading-tight">{{ $airdrop->project_name }}</h3>
                        
                        <!-- Description -->
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 leading-relaxed" style="height: 40px; overflow: hidden;">
                            {{ Str::limit($airdrop->description ?? 'No description available for this project.', 100) }}
                        </p>
                        
                        <!-- Status -->
                        <div class="mb-4">
                            <div class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border
                                @if($airdrop->status === 'active') bg-green-50 border-green-200 dark:bg-green-900/20 dark:border-green-700
                                @elseif($airdrop->status === 'pending') bg-yellow-50 border-yellow-200 dark:bg-yellow-900/20 dark:border-yellow-700
                                @elseif($airdrop->status === 'completed') bg-blue-50 border-blue-200 dark:bg-blue-900/20 dark:border-blue-700
                                @else bg-gray-50 border-gray-200 dark:bg-gray-900/20 dark:border-gray-700 @endif">
                                <div class="w-2 h-2 rounded-full 
                                    @if($airdrop->status === 'active') bg-green-500 animate-pulse
                                    @elseif($airdrop->status === 'pending') bg-yellow-500
                                    @elseif($airdrop->status === 'completed') bg-blue-500
                                    @else bg-gray-500 @endif">
                                </div>
                                <span class="text-sm font-semibold
                                    @if($airdrop->status === 'active') text-green-700 dark:text-green-300
                                    @elseif($airdrop->status === 'pending') text-yellow-700 dark:text-yellow-300
                                    @elseif($airdrop->status === 'completed') text-blue-700 dark:text-blue-300
                                    @else text-gray-700 dark:text-gray-300 @endif">
                                    {{ ucfirst($airdrop->status) }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Social Links - Horizontal -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            @if($airdrop->website_link)
                                <a href="{{ $airdrop->website_link }}" target="_blank" 
                                   class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg text-xs font-semibold transition-all duration-200 hover:scale-105 shadow-md">
                                    🌐 Website
                                </a>
                            @endif
                            
                            @if($airdrop->discord_link)
                                <a href="{{ $airdrop->discord_link }}" target="_blank" 
                                   class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white rounded-lg text-xs font-semibold transition-all duration-200 hover:scale-105 shadow-md">
                                    💬 Discord
                                </a>
                            @endif
                            
                            @if($airdrop->twitter_link)
                                <a href="{{ $airdrop->twitter_link }}" target="_blank" 
                                   class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 text-white rounded-lg text-xs font-semibold transition-all duration-200 hover:scale-105 shadow-md">
                                    🐦 Twitter
                                </a>
                            @endif
                        </div>
                        
                        <!-- Edit Button -->
                        <div>
                            <a href="/admin/airdrops/{{ $airdrop->id }}/edit" 
                               class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white rounded-lg font-semibold transition-all duration-200 hover:scale-105 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit Project
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-3 text-center py-12">
                    <div class="text-6xl mb-4 opacity-20">🚀</div>
                    <h3 class="text-xl font-bold text-white mb-2">No Projects Yet</h3>
                    <p class="text-gray-400 mb-6">Start tracking your first airdrop project</p>
                    <a href="/admin/airdrops/create" 
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        Add First Project
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
