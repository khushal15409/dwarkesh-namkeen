{{-- One shared confirm dialog. Any <form data-confirm="Message"> opens it before submitting (see admin.js). --}}
<dialog id="confirm-dialog" aria-labelledby="confirm-title"
    class="m-auto w-[min(26rem,calc(100vw-2rem))] rounded-card border border-line bg-white p-0 text-ink shadow-2xl backdrop:bg-olive-2/50 backdrop:backdrop-blur-[2px]">
    <form method="dialog" class="p-6">
        <span class="grid size-11 place-items-center rounded-full bg-chili/10 text-chili"><x-admin.icon name="trash" :size="20" /></span>
        <h2 id="confirm-title" class="mt-4 text-lg font-bold">Are you sure?</h2>
        <p data-confirm-message class="mt-1.5 text-sm leading-relaxed text-ink-soft"></p>
        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <button value="cancel" class="btn btn-ghost">Cancel</button>
            <button value="ok" class="btn bg-chili text-white hover:bg-chili/90">Delete</button>
        </div>
    </form>
</dialog>
