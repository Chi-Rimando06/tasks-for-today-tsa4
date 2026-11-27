<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <header>
            <h1 class="page-title">Create User</h1>
            @include('partials.nav')
        </header>

        <div class="card">
            <h2>User Information</h2>

            @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif

            <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
                @csrf

                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}">

                <label for="full_name">Full Name</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name') }}">

                <label for="avatar">Profile Picture</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/*">

                <button type="submit">Save User</button>
                <!-- <a href="{{ route('users.index') }}">Cancel</a> -->
            </form>
        </div>
    </div>
</body>

</html>