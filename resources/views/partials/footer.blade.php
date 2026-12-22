<footer class="bg-white border-top py-3 small text-body-secondary">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ now()->year }} {{ config('app.name') }}</span>
        <span>สร้างด้วย Laravel {{ app()->version() }}</span>
    </div>
</footer>
