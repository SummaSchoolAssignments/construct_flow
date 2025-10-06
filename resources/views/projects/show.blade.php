<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="p-8">
    <div class="max-w-md mx-auto">
        <a href="/projects" class="text-blue-500 hover:underline mb-4 inline-block">&larr; Back to Projects</a>

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">{{ $project->name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('projects.edit', $project) }}" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                    Edit
                </a>
                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline"
                      onsubmit="return confirm('Are you sure you want to delete this project?')">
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
            <p><strong>Project Code:</strong> {{ $project->project_code }}</p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</p>
            <p><strong>Start Date:</strong> {{ $project->start_date }}</p>
        </div>
    </div>
</body>

</html>