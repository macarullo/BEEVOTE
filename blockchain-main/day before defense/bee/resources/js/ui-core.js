/**
 * BeeVote - UI Core Utilities
 * Standardized logic for theme, data visibility, and localization.
 */

// 1. Theme Toggle System
const toggleTheme = () => {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
};

// 2. Sensitive Data visibility toggle
const toggleDetails = (targetId) => {
    const element = document.getElementById(targetId);
    const trigger = document.querySelector(`[data-toggle-trigger="${targetId}"]`);
    
    if (element) {
        const isHidden = element.classList.toggle('hidden');
        if (trigger) {
            trigger.innerText = isHidden ? 'Show Details' : 'Hide Details';
        }
    }
};

// 3. Philippine Time Formatter (Asia/Manila)
window.formatPHTime = (date) => {
    return new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    }).format(new Date(date));
};

document.addEventListener('DOMContentLoaded', () => {
    // Dropdown Handlers
    const dropdowns = document.querySelectorAll('[data-dropdown]');
    dropdowns.forEach(dropdown => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const content = dropdown.querySelector('[data-dropdown-content]');
        
        if (trigger && content) {
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = content.classList.contains('hidden');
                
                // Close others
                document.querySelectorAll('[data-dropdown-content]').forEach(c => c.classList.add('hidden'));
                
                if (isHidden) {
                    content.classList.remove('hidden');
                }
            });
        }
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-dropdown-content]').forEach(c => c.classList.add('hidden'));
    });

    // Sidebar Mobile Toggle
    const sidebarToggle = document.getElementById('mobile-toggle');
    const sidebar = document.getElementById('sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    // Auto-formatting any elements with data-ph-time
    document.querySelectorAll('[data-ph-time]').forEach(el => {
        const rawDate = el.getAttribute('data-ph-time');
        if (rawDate) {
            el.innerText = window.formatPHTime(rawDate);
        }
    });
});

// Export tools to window for global access
window.toggleTheme = toggleTheme;
window.toggleDetails = toggleDetails;
