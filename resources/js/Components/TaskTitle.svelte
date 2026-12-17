<script>
    let { form, label, placeholder, children } = $props()

    function update(event) {
        form.setStore('title', event.currentTarget.value)
        form.validate('title')
    }
</script>

<div>
    <label for="title">{label}</label>
    <div class="row">
        <input
            id="title"
            value={form.title}
            oninput={update}
            {placeholder}
            aria-invalid={form.errors.title ? 'true' : undefined}
            aria-describedby={form.errors.title ? 'title-error' : undefined}
        >
        {@render children?.()}
    </div>
    {#if form.errors.title}
        <p class="field-error" id="title-error">{form.errors.title}</p>
    {:else if form.validating}
        <p class="field-hint">Checking…</p>
    {/if}
</div>
