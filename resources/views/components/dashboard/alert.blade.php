@if (session('status'))
    <div id="alert-notification"
        class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50 px-5 py-3 rounded-lg shadow-lg text-center text-sm font-semibold
        bg-cyan-50 text-cyan-700 max-w-sm transition-opacity duration-500 ease-out opacity-100 border border-cyan-200">
        {{ session('status') }}
    </div>

    <script>
        setTimeout(() => {
            const alert = document.getElementById('alert-notification');
            if (alert) {
                alert.classList.remove('opacity-100');
                alert.classList.add('opacity-0');
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>
@endif