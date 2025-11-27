@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Team Members</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Team Members</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Team Members
            <a href="{{ route('admin.team.create') }}" class="btn btn-primary btn-sm float-end">Add New Member</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Profile Picture</th>
                        <th>Profile Picture 2</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Description</th>
                        <th>Social Media</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($teamMembers as $member)
                        <tr>
                            <td>{{ $member->id }}</td>
                            <td>
                                @if ($member->profile_picture)
                                    <img src="{{ asset('storage/' . $member->profile_picture) }}" alt="{{ $member->name }}" class="img-thumbnail" width="100">
                                @endif
                            </td>
                            <td>
                                @if ($member->profile_picture_2)
                                    <img src="{{ asset('storage/' . $member->profile_picture_2) }}" alt="{{ $member->name }}" class="img-thumbnail" width="100">
                                @endif
                            </td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->position }}</td>
                            <td>{{ Str::limit($member->description, 50) }}</td>
                            <td>
                                @if ($member->whatsapp_link)
                                    <a href="{{ $member->whatsapp_link }}" target="_blank"><i class="fab fa-whatsapp"></i></a>
                                @endif
                                @if ($member->instagram_link)
                                    <a href="{{ $member->instagram_link }}" target="_blank"><i class="fab fa-instagram"></i></a>
                                @endif
                                @if ($member->tiktok_link)
                                    <a href="{{ $member->tiktok_link }}" target="_blank"><i class="fab fa-tiktok"></i></a>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.team.edit', $member->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                <form action="{{ route('admin.team.destroy', $member->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
