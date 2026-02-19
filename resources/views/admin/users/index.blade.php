@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ __('User Management') }}</span>
        <div class="d-flex align-items-center">
            <form action="{{ route('admin.users.index') }}" method="GET" class="me-3">
                <div class="input-group">
                    <label class="input-group-text" for="status-filter">Filter by Status:</label>
                    <select class="form-select" id="status-filter" name="status" onchange="this.form.submit()">
                        <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>All Users</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="disabled" {{ request('status') == 'disabled' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>
            </form>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add User
            </a>
        </div>
    </div>

    <div class="card-body">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->company ?? 'N/A' }}</td>
                        <td>{{ $user->phone_number ?? 'N/A' }}</td>
                        <td>{{ $user->role->value }}</td>
                        <td>
                            <span class="badge bg-{{ $user->status->value === 'active' ? 'success' : ($user->status->value === 'pending' ? 'warning' : 'danger') }}">
                                {{ $user->status->value }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">Edit</a>

                                @if($user->status->value !== 'active')
                                <form action="{{ route('admin.users.change-status', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit" class="btn btn-sm btn-success">Activate</button>
                                </form>
                                @endif

                                @if($user->status->value !== 'disabled')
                                <form action="{{ route('admin.users.change-status', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="disabled">
                                    <button type="submit" class="btn btn-sm btn-danger">Disable</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
{{--                    Showing {{ ($users->currentPage() - 1) * $users->perPage() + 1 }} to {{ min($users->currentPage() * $users->perPage(), $users->total()) }} of {{ $users->total() }} results--}}
                </div>
                <div>
                    {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
    </div>
</div>
@endsection
