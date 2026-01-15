<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MEMCOL | Edit User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
            color: #000000;
        }
        .memcol-green {
            color: #0f9d58;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .btn-memcol {
            background-color: #0f9d58;
            color: #ffffff;
            border: none;
        }
        .btn-memcol:hover {
            background-color: #0c7c45;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <h2 class="text-center mb-4 fw-bold memcol-green">
        MEMCOL — Edit User
    </h2>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card p-4">

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('users.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Controller requires this --}}
                    <input type="hidden" name="id" value="{{ $user->id }}">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">
                            New Password
                            <small class="text-muted">(leave blank to keep current)</small>
                        </label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                        >
                    </div>

                    <button type="submit" class="btn btn-memcol w-100">
                        Update User
                    </button>

                </form>

            </div>

        </div>
    </div>

</div>

</body>
</html>
