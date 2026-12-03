<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Admin - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>

<x-header />

<div class="container my-5">
    <h2>Edit User: {{ $user['name'] }}</h2>

    <form action="/admin/{{$user['name']}}/update/{{ $user['id'] }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="edit_user_name" class="form-label">User Name</label>
            <input type="text" class="form-control" name="edit_user_name" value="{{ old('edit_user_name', $user['name']) }}" required>
        </div>

        <div class="mb-3">
            <label for="edit_user_email" class="form-label">Email</label>
            <input type="email" class="form-control" name="edit_user_email" value="{{ old('edit_user_email', $user['email']) }}" required>
        </div>

        <div class="mb-3">
            <label for="edit_user_type" class="form-label">Type</label>
            <select class="form-select" name="edit_user_type" required>
                <option value="buyer" {{ old('edit_user_type', $user['userType'] ?? '') === 'buyer' ? 'selected' : '' }}>Buyer</option>
                <option value="seller" {{ old('edit_user_type', $user['userType'] ?? '') === 'seller' ? 'selected' : '' }}>Seller</option>
                <option value="admin" {{ old('edit_user_type', $user['userType'] ?? '') === 'seller' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update User</button>
        <a href="/dashboard-users" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<x-footer />