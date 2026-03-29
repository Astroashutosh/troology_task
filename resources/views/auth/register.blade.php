<!-- <!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body class="d-flex justify-content-center align-items-center" style="height:100vh;">

<form method="POST" action="/register" class="card p-4 shadow" style="width:300px;">
    @csrf

    <h4>Register</h4>


    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <input type="text" name="name" placeholder="Name" class="form-control mb-2">
    <input type="email" name="email" placeholder="Email" class="form-control mb-2">
    <input type="password" name="password" placeholder="Password" class="form-control mb-2">

    <button class="btn btn-success">Register</button>
     <a href="/login" class="mt-2">Login</a>
</form>

</body>
</html> -->

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-tr from-pink-500 via-purple-600 to-indigo-600">

    <!-- Background Glow -->
    <div class="absolute w-72 h-72 bg-white/20 rounded-full blur-3xl top-10 left-10"></div>
    <div class="absolute w-72 h-72 bg-white/20 rounded-full blur-3xl bottom-10 right-10"></div>

    <!-- Card -->
    <div class="relative z-10 bg-white/20 backdrop-blur-xl shadow-2xl rounded-2xl p-8 w-full max-w-sm border border-white/30">

        <h2 class="text-2xl font-bold text-center text-white mb-6">
            ✨ Create Account
        </h2>

        <!-- Alerts -->
        @if(session('success'))
            <div class="bg-green-200 text-green-800 px-3 py-2 rounded mb-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-200 text-red-800 px-3 py-2 rounded mb-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-200 text-red-800 px-3 py-2 rounded mb-3 text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/register" class="space-y-5">
            @csrf

            <!-- Name -->
            <div class="relative">
                <input 
                    type="text" 
                    name="name" 
                    required
                    class="peer w-full px-4 pt-5 pb-2 bg-white/30 border border-white/40 rounded-lg text-white placeholder-transparent focus:outline-none focus:ring-2 focus:ring-white"
                    placeholder="Name"
                >
                <label class="absolute left-4 top-2 text-sm text-white/80 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-white/60 transition-all">
                    Name
                </label>
            </div>

            <!-- Email -->
            <div class="relative">
                <input 
                    type="email" 
                    name="email" 
                    required
                    class="peer w-full px-4 pt-5 pb-2 bg-white/30 border border-white/40 rounded-lg text-white placeholder-transparent focus:outline-none focus:ring-2 focus:ring-white"
                    placeholder="Email"
                >
                <label class="absolute left-4 top-2 text-sm text-white/80 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-white/60 transition-all">
                    Email
                </label>
            </div>

            <!-- Password -->
            <div class="relative">
                <input 
                    type="password" 
                    name="password" 
                    required
                    class="peer w-full px-4 pt-5 pb-2 bg-white/30 border border-white/40 rounded-lg text-white placeholder-transparent focus:outline-none focus:ring-2 focus:ring-white"
                    placeholder="Password"
                >
                <label class="absolute left-4 top-2 text-sm text-white/80 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base peer-placeholder-shown:text-white/60 transition-all">
                    Password
                </label>
            </div>

            <!-- Button -->
            <button 
                class="w-full bg-white text-purple-600 font-semibold py-2 rounded-lg hover:bg-gray-100 transition shadow-lg"
            >
                Register
            </button>

        </form>

        <!-- Footer -->
        <p class="text-center text-white/80 text-sm mt-5">
            Already have an account?
            <a href="/login" class="font-semibold underline">
                Login
            </a>
        </p>

    </div>

</body>
</html>