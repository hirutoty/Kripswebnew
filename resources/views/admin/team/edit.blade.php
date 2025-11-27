@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Team Member</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.team.index') }}">Team Members</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Edit Team Member
        </div>
        <div class="card-body">
            <form action="{{ route('admin.team.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $member->name }}" required>
                </div>
                <div class="mb-3">
                    <label for="position" class="form-label">Position</label>
                    <input type="text" class="form-control" id="position" name="position" value="{{ $member->position }}" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $member->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="profile_picture" class="form-label">Profile Picture</label>
                    <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                    @if ($member->profile_picture)
                        <img src="{{ asset('storage/' . $member->profile_picture) }}" alt="{{ $member->name }}" class="img-thumbnail mt-2" width="150">
                    @endif
                </div>
                <div class="mb-3">
                    <label for="profile_picture_2" class="form-label">Profile Picture 2</label>
                    <input type="file" class="form-control" id="profile_picture_2" name="profile_picture_2">
                    @if ($member->profile_picture_2)
                        <img src="{{ asset('storage/' . $member->profile_picture_2) }}" alt="{{ $member->name }}" class="img-thumbnail mt-2" width="150">
                    @endif
                </div>
                <div class="mb-3">
                    <label for="whatsapp_link" class="form-label">WhatsApp Link</label>
                    <input type="url" class="form-control" id="whatsapp_link" name="whatsapp_link" value="{{ $member->whatsapp_link }}">
                </div>
                <div class="mb-3">
                    <label for="instagram_link" class="form-label">Instagram Link</label>
                    <input type="url" class="form-control" id="instagram_link" name="instagram_link" value="{{ $member->instagram_link }}">
                </div>
                <div class="mb-3">
                    <label for="tiktok_link" class="form-label">TikTok Link</label>
                    <input type="url" class="form-control" id="tiktok_link" name="tiktok_link" value="{{ $member->tiktok_link }}">
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>
@endsection
