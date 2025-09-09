import './bootstrap';

import Alpine from 'alpinejs'
window.Alpine = Alpine
Alpine.start()

document.addEventListener('livewire:init', () => {
    console.log('[app] livewire:init')
})