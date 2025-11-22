@if (session('deleted'))
    <p class="mb-4  px-4 py-2 bg-red-200 border border-red-200 text-red-700 rounded-md">
        {{ $slot }}
    </p>
@endif
