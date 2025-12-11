<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cache Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Cache Dashboard</h1>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-500 text-sm font-medium">Driver</h3>
                <p class="text-2xl font-bold">{{ $stats['driver'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-500 text-sm font-medium">Memory Used</h3>
                <p class="text-2xl font-bold">{{ $stats['memory_used'] ?? 'N/A' }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-500 text-sm font-medium">Total Keys</h3>
                <p class="text-2xl font-bold">{{ $stats['total_keys'] ?? 'N/A' }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-500 text-sm font-medium">Tags Support</h3>
                <p class="text-2xl font-bold">{{ $stats['tags_support'] ? 'Yes' : 'No' }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Clear by Tag -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Clear by Tag</h2>
                <form action="{{ route('cache-dashboard.clear-tag') }}" method="POST">
                    @csrf
                    <input
                        type="text"
                        name="tag"
                        placeholder="Enter tag name"
                        class="w-full px-4 py-2 border rounded-lg mb-4"
                        required>
                    <button
                        type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg">
                        Clear Tag
                    </button>
                </form>
            </div>

            <!-- Clear by Pattern -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Clear by Pattern</h2>
                <form action="{{ route('cache-dashboard.clear-pattern') }}" method="POST">
                    @csrf
                    <input
                        type="text"
                        name="pattern"
                        placeholder="e.g., users:*"
                        class="w-full px-4 py-2 border rounded-lg mb-4"
                        required>
                    <button
                        type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg">
                        Clear Pattern
                    </button>
                </form>
                <p class="text-sm text-gray-500 mt-2">Redis only</p>
            </div>

            <!-- Warm Cache -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Warm Cache</h2>
                <p class="text-gray-600 mb-4">Rebuild all configured cache warmers</p>
                <form action="{{ route('cache-dashboard.warm') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">
                        Warm Cache
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>