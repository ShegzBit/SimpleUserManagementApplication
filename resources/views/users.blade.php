<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MEMCOL | Users</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
            color: #000000;
        }
        .memcol-green {
            color: #0f9d58;
        }
        .table-hover tbody tr {
            cursor: pointer;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(15, 157, 88, 0.08);
        }

        /* Create User Floating Button */
        .create-user-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #0f9d58;
            color: #ffffff;
            border-radius: 50px;
            padding: 14px 22px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            text-decoration: none;
        }
        .create-user-btn:hover {
            background-color: #0c7c45;
            color: #ffffff;
        }

        .logout-row {
            margin: 20px 0;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4 text-center fw-bold memcol-green">
        MEMCOL — Users
    </h2>

    <div class="logout-row">
        <div class="d-flex justify-content-end">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-lg btn-outline-danger">
                    Logout
                </button>
            </form>
        </div>
    </div>


    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr onclick="window.location='{{ route('users.show', $user->id) }}'">
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No users found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

<a href="{{ route('users.create') }}" class="create-user-btn">
    + Create User
</a>

</body>
</html>
