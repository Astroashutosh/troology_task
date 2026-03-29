

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

      @include("layouts.sidebar")

    <main class="flex-1 p-6">

        <div class="bg-white shadow rounded-xl px-6 py-4 mb-6 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">
                Dashboard
            </h2>

            <div class="flex items-center gap-3 text-sm text-gray-600">
                <span>👤 {{ auth()->user()->name }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-xl p-6">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>