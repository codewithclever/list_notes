<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ !$note->trashed() ? 'Note' : 'Trash' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <span class="bg-indigo-100 rounded text-semibold py-4 px-3">
                {{ $note->notebook->name }}
            </span>
            @if (!$note->trashed())
                <div class="flex gap-6">
                    <p><strong>Created at:</strong> {{ $note->created_at->diffForHumans() }}</p>
                    <p><strong>Updated at:</strong> {{ $note->updated_at->diffForHumans() }}</p>

                    <x-link-button href="{{ route('notes.edit', $note) }}" class="ml-auto">Edit note</x-link-button>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST">
                        @method('DELETE')
                        @csrf
                        <x-primary-button class="bg-red-500 hover:bg-red-600 focus:bg-red-600"
                            onclick="return confirm('Move note to trash ?')">Move
                            to trash</x-primary-button>
                    </form>
                </div>
            @else
                <div class="flex gap-6">
                    <p><strong>Deleted at:</strong> {{ $note->deleted_at->diffForHumans() }}</p>

                    <form class="ml-auto" action="{{ route('trashed.update', $note) }}" method="POST">
                        @method('PUT')
                        @csrf
                        <x-primary-button>Restore Note</x-primary-button>
                    </form>
                    {{-- <x-link-button href="{{ route('notes.edit', $note) }}" class="ml-auto">Edit note</x-link-button>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST">
                        @method('DELETE')
                        @csrf
                        <x-primary-button class="bg-red-500 hover:bg-red-600 focus:bg-red-600"
                            onclick="return confirm('Move note to trash ?')">Move
                            to trash</x-primary-button>
                    </form> --}}
                </div>
            @endif
            <div class="bg-white p-6 overflow-hidden shadow-sm sm:rounded-lg">
                <h2 class="font-bold text-4xl text-indigo-600">
                    {{ $note->title }}
                </h2>
                <p class="mt-2 whitespace-pre-line">{{ $note->text }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
