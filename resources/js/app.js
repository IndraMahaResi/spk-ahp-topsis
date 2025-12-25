import '../css/app.css';

// Alpine.js components
document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        open: window.innerWidth >= 768,
        
        toggle() {
            this.open = !this.open;
        },
        
        isOpen() {
            return this.open;
        }
    });
    
    Alpine.data('dropdown', () => ({
        open: false,
        
        toggle() {
            this.open = !this.open;
        },
        
        close() {
            this.open = false;
        }
    }));
});

// Responsive sidebar
window.addEventListener('resize', function() {
    if (window.innerWidth >= 768) {
        Alpine.store('sidebar').open = true;
    } else {
        Alpine.store('sidebar').open = false;
    }
});