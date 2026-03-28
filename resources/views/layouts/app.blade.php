{{-- <!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <div class="bg-dark text-white p-3" style="width:200px; height:100vh;">
        <h5>Menu</h5>
        <a href="/dashboard" class="text-white d-block">Dashboard</a>
        @if(auth()->user()->role->name=='Admin')
            <a href="/users" class="text-white d-block">Users</a>
        @endif
        @if(auth()->user()->role->name=='Team Leader')
            <a href="/teams" class="text-white d-block">Teams</a>
            <a href="/projects" class="text-white d-block">Projects</a>
        @endif
        @if(auth()->user()->role->name=='Member')
            <a href="/my-projects" class="text-white d-block">My Projects</a>
        @endif
    </div>

    <div class="p-4 w-100">
        @yield('content')
    </div>
</div>
</body>
</html> --}}




<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #1e293b;
            color: white;
            position: fixed;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #334155;
        }
        .content {
            margin-left: 220px;
            padding: 20px;
        }
        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4 class="p-3"> Panel</h4>

    <a href="/dashboard">Dashboard</a>

    @if(auth()->user()->role->name == 'Admin')
        <a href="/users">Users</a>
            <a href="/all-teams">All Teams</a>
          <a href="/all-projects">All Projects</a>
    @endif

    @if(auth()->user()->role->name == 'Team Leader')
        <a href="/teams">Teams</a>
        <a href="/projects">Projects</a>
    @endif

    @if(auth()->user()->role->name == 'Member')
        <a href="/my-projects">My Projects</a>
    @endif

    <a href="/logout">Logout</a>
</div>

<div class="content">
   
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>