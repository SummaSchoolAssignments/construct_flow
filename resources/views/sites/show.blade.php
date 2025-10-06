<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $site->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="p-8">
    <div class="max-w-md mx-auto">
        <a href="/sites" class="text-blue-500 hover:underline mb-4 inline-block">&larr; Back to Sites</a>

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">{{ $site->name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('sites.edit', $site) }}" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                    Edit
                </a>
                <form action="{{ route('sites.destroy', $site) }}" method="POST" class="inline"
                    onsubmit="return confirm('Are you sure you want to delete this site?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="space-y-2">
            <p><strong>Site Code:</strong> {{ $site->site_code }}</p>
            <p><strong>City:</strong> {{ $site->city }}</p>
            <p><strong>Country:</strong> {{ $site->country }}</p>
        </div>
    </div>
</body>

</html>