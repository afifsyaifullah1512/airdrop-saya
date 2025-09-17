// Inject layout fix CSS globally
document.addEventListener('DOMContentLoaded', function() {
    // Check if CSS is already injected
    if (document.getElementById('layout-fix-css')) return;
    
    // Create CSS link element
    const link = document.createElement('link');
    link.id = 'layout-fix-css';
    link.rel = 'stylesheet';
    link.href = '/css/layout-fix.css';
    
    // Add to head
    document.head.appendChild(link);
    
    console.log('Layout fix CSS injected');
});

// Also inject on Livewire updates
document.addEventListener('livewire:load', function() {
    // Reapply CSS after Livewire updates
    setTimeout(() => {
        if (!document.getElementById('layout-fix-css-inline')) {
            const style = document.createElement('style');
            style.id = 'layout-fix-css-inline';
            style.textContent = `
                /* Target the specific Tailwind classes that make content too wide */
                .fi-main.mx-auto.max-w-7xl {
                    margin-left: 14rem !important;
                    margin-right: 1.5rem !important;
                    max-width: calc(100vw - 14rem - 3rem) !important;
                }
                .fi-main {
                    margin-left: 14rem !important;
                    padding-left: 1.5rem !important;
                    max-width: calc(100vw - 14rem - 1.5rem) !important;
                }
                /* Override responsive padding */
                .fi-main.px-4,
                .fi-main.md\\:px-6,
                .fi-main.lg\\:px-8 {
                    padding-left: 1.5rem !important;
                    padding-right: 1.5rem !important;
                }
                .fi-main-content {
                    padding-left: 0 !important;
                    padding-right: 1.5rem !important;
                    max-width: 100% !important;
                }
                .fi-topbar {
                    margin-left: 14rem !important;
                    padding-left: 1.5rem !important;
                    padding-right: 1.5rem !important;
                    max-width: calc(100vw - 14rem) !important;
                }
            `;
            document.head.appendChild(style);
        }
    }, 100);
});
