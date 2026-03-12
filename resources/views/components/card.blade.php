@props(['highlight' => false])

<div @class([
    'bg-white rounded-xl shadow-md p-6 transition duration-300 hover:shadow-xl border',
    'border-yellow-400 bg-yellow-50' => $highlight,
    'border-gray-200' => !$highlight
])>

    {{ $slot }}

    <a {{ $attributes->merge([
        'class' => 'inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium'
    ]) }}>
        View Details
    </a>

</div>