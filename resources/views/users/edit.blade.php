<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <header>
            <h1 class="page-title">Edit User</h1>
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

            <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username', $user->username) }}">

                <label for="full_name">Full Name</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name', $user->full_name) }}">

                <label for="avatar">Profile Picture</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/*">

                @if ($user->avatar)
                <p>Current Avatar:</p>
                <img
                    src="{{ asset('storage/' . $user->avatar) }}"
                    alt="Current avatar"
                    width="100"
                    height="100">
                @endif

                <button type="submit">Update User</button>
                <!-- <a href="{{ route('users.index') }}">Cancel</a> -->
            </form>
        </div>
    </div>
</body>

</html>