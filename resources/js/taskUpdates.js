// One channel per tab. The browser delivers messages only to the other tabs.
let updates
if (typeof window !== 'undefined' && window.BroadcastChannel) {
    try {
        updates = new BroadcastChannel('solo:tasks')
    } catch {
        // Storage restrictions can block cross-tab messaging. Forms still work.
    }
}

export const live = {
    subscribe(channel, event, handler) {
        if (!updates || channel.type !== 'public' || channel.name !== 'tasks') {
            return () => {}
        }

        const receive = ({ data }) => {
            // Each tab fetches its own filtered page. No task data crosses the channel.
            if (data === event) handler({})
        }
        updates.addEventListener('message', receive)
        return () => updates.removeEventListener('message', receive)
    },
}

export function taskChanged(page) {
    // Inertia also follows redirects for expired forms, which carry a flash error.
    if (page.component === 'Tasks/Index' && !page.flash.error) {
        updates?.postMessage('changed')
    }
}
