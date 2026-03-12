<x-layout>
    <h2>Ninja id - {{ $ninja->id }}</h2>
    <p><strong>Skill level:</strong>{{ $ninja->skill }}</p>
    <p><strong>About Me:</strong>{{ $ninja->bio }}</p>
{{-- dojo info --}}
<div class="border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-4 my-6 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200">
    <h3 class="text-2xl font-bold text-gray-800 mb-3">Dojo Information</h3>

    <p class="text-gray-700 mb-1">
        <span class="font-semibold">Name:</span> {{ $ninja->dojo?->name ?? 'N/A' }}
    </p>
    <p class="text-gray-700 mb-1">
        <span class="font-semibold">Location:</span> {{ $ninja->dojo?->location ?? 'N/A' }}
    </p>
    <p class="text-gray-700">
        <span class="font-semibold">About the Dojo:</span> {{ $ninja->dojo?->description ?? 'No description available.' }}
    </p>
</div>

<form action="{{ route('ninjas.destroy', $ninja->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" class="bg-red-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-red-600 transition-colors duration-200">
        Delete Ninja
    </button>
</form>
</x-layout>
