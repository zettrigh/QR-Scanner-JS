import { ScannerComponent } from './components/ScannerComponent.js';
import { GeneratorComponent } from './components/GeneratorComponent.js';

document.addEventListener('DOMContentLoaded', () => {
    // Navigation elements
    const navScan = document.getElementById('nav-scan');
    const navGen = document.getElementById('nav-gen');
    
    const viewScan = document.getElementById('view-scan');
    const viewGen = document.getElementById('view-gen');

    // Initialize components
    const scanner = new ScannerComponent('reader', 'scan-result');
    const generator = new GeneratorComponent('book-select', 'qr-container');

    // Start with Generator view
    let currentView = 'gen';

    // Theme Toggle Logic
    const themeToggleBtn = document.getElementById('theme-toggle');
    const darkIcon = document.getElementById('theme-toggle-dark-icon');
    const lightIcon = document.getElementById('theme-toggle-light-icon');

    const toggleThemeIcons = () => {
        if (document.documentElement.classList.contains('dark')) {
            lightIcon.classList.remove('hidden');
            darkIcon.classList.add('hidden');
        } else {
            lightIcon.classList.add('hidden');
            darkIcon.classList.remove('hidden');
        }
    };

    // Initialize theme based on localStorage or OS preference
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
    toggleThemeIcons();

    themeToggleBtn.addEventListener('click', () => {
        document.documentElement.classList.toggle('dark');
        
        if (document.documentElement.classList.contains('dark')) {
            localStorage.setItem('color-theme', 'dark');
        } else {
            localStorage.setItem('color-theme', 'light');
        }
        toggleThemeIcons();
    });

    // Navigation Logic
    const switchView = async (view) => {
        if (view === currentView) return;

        if (view === 'scan') {
            // UI Update
            navScan.classList.add('bg-blue-600', 'text-white', 'shadow-md');
            navScan.classList.remove('bg-transparent', 'text-gray-600', 'hover:bg-white', 'dark:text-gray-300', 'dark:hover:bg-slate-700');
            
            navGen.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
            navGen.classList.add('bg-transparent', 'text-gray-600', 'hover:bg-white', 'dark:text-gray-300', 'dark:hover:bg-slate-700');
            
            // View Update
            viewGen.classList.add('hidden');
            viewScan.classList.remove('hidden');
            
            // Component Update
            await scanner.start();
        } else {
            // UI Update
            navGen.classList.add('bg-blue-600', 'text-white', 'shadow-md');
            navGen.classList.remove('bg-transparent', 'text-gray-600', 'hover:bg-white', 'dark:text-gray-300', 'dark:hover:bg-slate-700');
            
            navScan.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
            navScan.classList.add('bg-transparent', 'text-gray-600', 'hover:bg-white', 'dark:text-gray-300', 'dark:hover:bg-slate-700');
            
            // View Update
            viewScan.classList.add('hidden');
            viewGen.classList.remove('hidden');
            
            // Component Update
            await scanner.stop();
            await generator.init(); // Refresh books
        }

        currentView = view;
    };

    // Event Listeners
    navScan.addEventListener('click', () => switchView('scan'));
    navGen.addEventListener('click', () => switchView('gen'));

    // Start generator initially
    generator.init();
});
