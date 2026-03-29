

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col">

        <!-- Logo -->
        <div class="p-5 text-xl font-bold border-b border-gray-700">
            ⚡ Panel
        </div>

        <!-- Menu -->
        <nav class="flex-1 p-4 space-y-2 text-sm">

            <a href="/dashboard" 
               class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                📊 Dashboard
            </a>

            @if(auth()->user()->role->name == 'Admin')
                <a href="/users" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700">👥 Users</a>
                <a href="/all-teams" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700">👨‍👩‍👧 Teams</a>
                <a href="/all-projects" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700">📁 Projects</a>
            @endif

            @if(auth()->user()->role->name == 'Team Leader')
                <a href="/teams" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700">👥 Teams</a>
                <a href="/projects" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700">📁 Projects</a>
            @endif

            @if(auth()->user()->role->name == 'Member')
                <a href="/my-projects" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-700">📄 My Projects</a>
            @endif

        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-gray-700">
            <form method="GET" action="/logout">
                @csrf
                <button class="w-full bg-red-500 hover:bg-red-600 transition py-2 rounded-lg">
                    🚪 Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6">

        <!-- TOPBAR -->
        <div class="bg-white shadow rounded-xl px-6 py-4 mb-6 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">
                Dashboard
            </h2>

            <div class="flex items-center gap-3 text-sm text-gray-600">
                <span>👤 {{ auth()->user()->name }}</span>
            </div>
        </div>

        <!-- FLASH MESSAGE -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- CONTENT -->
        <div class="bg-white shadow rounded-xl p-6">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>