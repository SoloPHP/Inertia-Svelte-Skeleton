<script>
    import { Link, useForm } from '@inertiajs/svelte'
    import { untrack } from 'svelte'
    import TaskTitle from '../../Components/TaskTitle.svelte'
    import { taskChanged } from '../../taskUpdates'

    let { task, urls } = $props()

    // Send only edits so changing a title leaves another tab's toggle intact.
    const initial = untrack(() => ({ title: task.title, done: task.done }))
    const form = useForm('patch', () => task.urls.update, initial)
        .transform(data => Object.fromEntries(Object.entries(data).filter(([key, value]) => value !== initial[key])))
        .setValidationTimeout(400)

    function save(event) {
        event.preventDefault()
        form.submit({
            onSuccess(page) {
                if (page.flash.error) form.defaults(initial)
                taskChanged(page)
            },
        })
    }
</script>

<svelte:head>
    <title>Edit task</title>
</svelte:head>

<h1>Edit task</h1>

<form class="card stack" onsubmit={save} novalidate>
    <TaskTitle {form} label="Title" />

    <label class="checkbox">
        <input type="checkbox" bind:checked={form.done}>
        Done
    </label>

    <div class="row">
        <button type="submit" disabled={form.processing || !form.isDirty}>Save</button>
        <Link href={urls.index} class="action">Cancel</Link>
    </div>
</form>
