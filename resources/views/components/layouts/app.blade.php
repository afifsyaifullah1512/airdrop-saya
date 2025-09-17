@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('css/wallet-security.css') }}">

<style>
    /* SIMPLE - PERLEBAR CONTAINER ANJING! FULL WIDTH APPROACH */
    
    /* REMOVE ALL MAX-WIDTH CONSTRAINTS */
    .fi-main.max-w-7xl,
    .mx-auto.max-w-7xl,
    .max-w-7xl {
        max-width: none !important;
        width: 100% !important;
    }
    
    /* MAIN CONTAINER FULL VIEWPORT */
    .fi-main {
        max-width: 100vw !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    
    /* TABLE CONTAINERS FULL WIDTH */
    .fi-ta-content,
    .fi-ta-table,
    .fi-ta {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: visible !important;
    }
    
    /* REMOVE ANY CONTAINER CONSTRAINTS */
    .container {
        max-width: none !important;
    }
    
    /* DEBUG BORDER - GREEN = WORKING */
    .fi-main {
        border: 3px solid rgba(0, 255, 0, 0.5) !important;
    }
</style>

<x-filament-panels::layout>
    {{ $slot }}
</x-filament-panels::layout>
