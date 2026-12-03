<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Dashboard - Users</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>

<x-header />

@can ('isAdmin')
    <div class="container">
        <h1>Dashboard</h1>
        <h4>Users:</h4>
        {{ $users->links() }}
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Type</th>
                    <th scope="col">Status</th>
                    <th scope="col">Toggle</th>
                    <th scope="col">Created</th>
                    <th scope="col">Last Updated</th>
                    <th scope="col">Edit</th>
                    <th scope="col">Remove</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <th scope="row">{{ $user['id'] }}</th>
                        <td>{{ $user['name'] }}</td>
                        <td>{{ $user['email'] }}</td>
                        <td>{{ $user['userType'] }}</td>
                        <td>@if ($user['status'])
                            Active
                        @else
                                InActive
                            @endif
                        </td>
                        <td>
                            <form action="/admin/toggle/{{ $user['id'] }}" method="POST" id="toggle-form-{{ $user['id'] }}">
                                @csrf
                                <div class="form-check form-switch d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-{{ $user['id'] }}"
                                        {{ !empty($user['status']) ? 'checked' : '' }}
                                        onchange="document.getElementById('toggle-form-{{ $user['id'] }}').submit();">
                                </div>
                            </form>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($user['created_at'])->format('d M Y h:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($user['updated_at'])->format('d M Y h:i A') }}</td>
                        <td>
                            <a href="/admin/{{ ($user['name']) }}/edit/{{ $user['id'] }}" class="btn btn-sm btn-success">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                        <td>
                            <div class="container">
                                <form action="/dashboard/user/{{$user['id']}}/remove" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="/dashboard" class="btn btn-secondary">Return to Dashboard</a>
    </div>

@endcan

<x-footer />