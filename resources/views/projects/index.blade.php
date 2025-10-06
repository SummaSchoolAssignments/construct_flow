<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="p-8">
    <div class="max-w-md mx-auto">
        <a href="/" class="text-blue-500 hover:underline mb-4 inline-block">&larr; Back to Home</a>

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Projects</h1>
            <a href="{{ route('projects.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                Add Project
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="space-y-2">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project) }}" class="block bg-gray-100 hover:bg-gray-200 p-3 rounded">
                {{ $project->project_code }} - {{ $project->name }}
            </a>
            @endforeach
        </div>
    </div>
</body>

</html>