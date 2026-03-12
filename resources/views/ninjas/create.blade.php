<x-layout>
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-md mt-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Create Ninja</h2>

        <form method="POST" action="{{ route('ninjas.store') }}" class="space-y-5">
            @csrf

            <!-- Ninja Name -->
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">Ninja Name:</label>
                <input type="text" id="name" name="name" required value="{{ old('name') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
            </div>

            <!-- Skill Level -->
            <div>
                <label for="skill" class="block text-gray-700 font-semibold mb-2">Ninja Skill Level (0-100):</label>
                <input type="number" id="skill" name="skill" required value="{{ old('skill') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
            </div>

            <!-- Biography -->
            <div>
                <label for="bio" class="block text-gray-700 font-semibold mb-2">Biography:</label>
                <textarea id="bio" name="bio" rows="4" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">{{ old('bio') }}</textarea>
            </div>

            <!-- Dojo Select -->
            <div>
                <label for="dojo_id" class="block text-gray-700 font-semibold mb-2">Dojo:</label>
                <select id="dojo_id" name="dojo_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                    <option value="" disabled selected>Select a Dojo</option>
                    {{-- Options will be populated here --}}
                    @foreach ( $dojos as $dojo)
                        <option value="{{ $dojo->id }} {{ $dojo->id == old('dojo_id') ? selected : '' }}">{{ $dojo->name }}</option>

                    @endforeach
                </select>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    class="w-full bg-indigo-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-indigo-600 transition-colors duration-200">
                    Create Ninja
                </button>
            </div>

            <!---Error Display -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">Please fix the following issues:</span>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
    </div>
</x-layout>