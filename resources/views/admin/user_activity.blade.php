@extends('layouts.admin')

@section('content')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-4">
        {{ __('User Activity') }}
    </h2>

    <div class="card mb-4">
        <div class="card-body table-responsive-custom">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Registrations</h3>

            <form action="{{ route('admin.user-activity') }}" method="GET" class="mb-4" id="filter-form">
                <div class="input-group">
                    <select name="role" class="form-control" id="role-select">
                        <option value="">All Roles</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}" {{ $selectedRole == $role->name ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    <a href="{{ route('admin.user-activity.pdf', ['role' => $selectedRole]) }}" class="btn btn-primary" target="_blank">Cetak{{ $selectedRole ? ' (' . $selectedRole . ')' : '' }}</a>
                </div>
            </form>

            <form id="print-form" action="{{ route('admin.user-activity.pdf') }}" method="GET" target="_blank">
                <input type="hidden" name="role" value="{{ $selectedRole }}">

                <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th scope="col">User ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Registered At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->getRoleNames()->implode(', ') }}</td>
                            <td>{{ $user->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive-custom">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Login History</h3>            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">IP Address</th>
                        <th scope="col">Login At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loginHistories as $history)
                        <tr>
                            <td>{{ $history->user->name ?? 'N/A' }}</td>
                            <td>{{ $history->ip_address }}</td>
                            <td>{{ $history->login_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No login history found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role-select');
        if (roleSelect) {
            roleSelect.addEventListener('change', function () {
                document.getElementById('filter-form').submit();
            });
        }
    });
</script>
@endpush
