<!DOCTYPE html>
<html>
<head>
    <title>Team Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<!-- NAVBAR -->
<nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold text-indigo-600">⚡ TeamManager</h1>

    <div class="space-x-3">
        <a href="/login" class="px-4 py-2 text-gray-600 hover:text-indigo-600">Login</a>
        <a href="/register" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            Get Started
        </a>
    </div>
</nav>

<!-- HERO -->
<section class="text-center py-20 bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
    <h2 class="text-4xl font-bold mb-4">
        Manage Teams & Projects Easily 🚀
    </h2>

    <p class="text-lg mb-6">
        A simple and powerful role-based team management system built with Laravel
    </p>

    <a href="/register" class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
        Start Now
    </a>
</section>

<!-- FEATURES -->
<section class="py-16 px-6 max-w-6xl mx-auto">

    <h3 class="text-2xl font-bold text-center mb-10 text-gray-800">
        ✨ Features
    </h3>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- Admin -->
        <div class="bg-white shadow rounded-xl p-6 text-center">
            <h4 class="text-lg font-semibold mb-2">👑 Admin Panel</h4>
            <p class="text-gray-600 text-sm">
                Manage users, assign roles, and view all teams & projects.
            </p>
        </div>

        <!-- Team Leader -->
        <div class="bg-white shadow rounded-xl p-6 text-center">
            <h4 class="text-lg font-semibold mb-2">👨‍💼 Team Leader</h4>
            <p class="text-gray-600 text-sm">
                Create teams, manage members, and handle projects efficiently.
            </p>
        </div>

        <!-- Member -->
        <div class="bg-white shadow rounded-xl p-6 text-center">
            <h4 class="text-lg font-semibold mb-2">👤 Member Access</h4>
            <p class="text-gray-600 text-sm">
                View assigned projects with a simple and clean dashboard.
            </p>
        </div>

    </div>

</section>

<!-- CTA -->
<section class="bg-indigo-600 text-white text-center py-16">
    <h3 class="text-2xl font-bold mb-4">
        Ready to get started?
    </h3>

    <a href="/register" class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
        Create Account
    </a>
</section>

<!-- FOOTER -->
<footer class="text-center py-6 text-gray-500 text-sm">
    © {{ date('Y') }} TeamManager. All rights reserved.
</footer>

</body>
</html>