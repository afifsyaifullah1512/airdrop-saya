document.addEventListener('DOMContentLoaded', function() {
    // Inject CSS langsung dengan JavaScript - pasti ke-apply!
    const style = document.createElement('style');
    style.innerHTML = `
        /* FORCE TARIK KE KIRI - AGRESIF! */
        .fi-main,
        .fi-main.mx-auto,
        .fi-main.max-w-7xl,
        .mx-auto.max-w-7xl.fi-main {
            margin-left: 0 !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        
        /* OVERRIDE SEMUA PADDING FILAMENT */
        .fi-main.px-4,
        .fi-main.md\\:px-6, 
        .fi-main.lg\\:px-8 {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        
        /* PAKSA CONTENT KE KIRI */
        .fi-main-content {
            padding-left: 0 !important;
            padding-right: 0.5rem !important;
        }
        
        /* TABLE GA USAH SCROLL */
        .fi-ta-content {
            overflow-x: auto !important;
        }
        
        /* DEBUG - KASIH BORDER BIAR KELIATAN */
        .fi-main {
            border-left: 3px solid red !important;
        }
    `;
    document.head.appendChild(style);
    
    console.log('🔥 CSS FORCE APPLIED! Content ditarik ke kiri paksa!');
});

// Apply juga pas Livewire update
document.addEventListener('livewire:load', function() {
    setTimeout(() => {
        const mainElements = document.querySelectorAll('.fi-main');
        mainElements.forEach(el => {
            el.style.marginLeft = '0';
            el.style.paddingLeft = '0.5rem';
            el.style.paddingRight = '0.5rem';
            el.style.borderLeft = '3px solid red';
        });
        console.log('🔥 Livewire CSS applied! Elements found:', mainElements.length);
    }, 100);
});
