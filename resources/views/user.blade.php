<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MEMCOL | User Profile</title>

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
        }

        /* Edit User Floating Button */
        .edit-user-btn {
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
        .edit-user-btn:hover {
            background-color: #0c7c45;
            color: #ffffff;
        }

        /* Delete User Floating Button */
        .delete-user-btn {
            position: fixed;
            bottom: 90px; /* slightly above the edit button */
            right: 30px;
            background-color: #dc3545; /* bootstrap danger red */
            color: #ffffff;
            border-radius: 50px;
            padding: 14px 22px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            text-decoration: none;
        }
        .delete-user-btn:hover {
            background-color: #b02a37;
            color: #ffffff;
        }
        .logout-row {
            margin: 20px 0;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <h2 class="text-center mb-4 fw-bold memcol-green">
        MEMCOL — User Details
    </h2>

    <div class="logout-row container">
        <div class="d-flex justify-content-end">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-lg btn-outline-danger">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm p-4">

                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Joined:</strong> {{ $user->created_at->format('d M Y, h:i A') }}</p>

                <a href="{{ route('users') }}" class="btn btn-outline-success mt-3">
                    ← Back to Users
                </a>

            </div>

        </div>
    </div>

</div>

<a href="{{ route('users.edit', $user->id) }}" class="edit-user-btn">
    ✏️ Edit User
</a>

<form id="deleteUserForm" action="{{ route('users.delete', $user->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<a href="#" class="delete-user-btn" onclick="event.preventDefault();
    if(confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        document.getElementById('deleteUserForm').submit();
    }">
    🗑️ Delete User
</a>


</body>
</html>
