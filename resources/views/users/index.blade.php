<x-userlayout>

    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">
            Currently Available Users
        </h2>
    </div>

    <ol class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($users as $user)
            <li>
                <x-card href="{{ route('users.show', $user) }}">
                    <h3 class="text-xl font-semibold text-gray-800">
                        {{ $user->name }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Click to view user details and Dojos associated with this user.
                    </p>
                </x-card>
            </li>
        @endforeach
    </ol>
    {{ $users->links('pagination::simple-tailwind') }}
 
</x-userlayout>