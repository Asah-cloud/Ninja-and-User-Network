<x-layout>

    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">
            Currently Available Ninjas
        </h2>

    
    </div>

    <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($ninjas as $ninja)
            <li>
                <x-card 
                    href="{{ route('ninjas.show', $ninja->id) }}" 
                    :highlight="$ninja->skill > 70">
                    <div>
                    <h3 class="text-xl font-semibold text-gray-800">{{ $ninja->name }}</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Skill Level: {{ $ninja->skill }}
                    </p>

                    <p>{{ $ninja->dojo?->name }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>
   {{ $ninjas->links('pagination::simple-tailwind') }}
    

</x-layout>
