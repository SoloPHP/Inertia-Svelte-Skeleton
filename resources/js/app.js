import '../css/app.css'
import { createInertiaApp } from '@inertiajs/svelte'
import AppLayout from './Layouts/AppLayout.svelte'
import { live } from './taskUpdates'

// The @inertiajs/vite plugin resolves 'Tasks/Index' to ./Pages/Tasks/Index.svelte
createInertiaApp({
    layout: () => AppLayout,
    live,
    progress: { color: '#8b5cf6' },
})
