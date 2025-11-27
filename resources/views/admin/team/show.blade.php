@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Team Member Details</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.team.index') }}">Team Members</a></li>
        <li class="breadcrumb-item active">Details</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Team Member Details
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <p>{{ $member->name }}</p>
            </div>
            <div class="mb-3">
                <label class="form-label">Position</label>
                <p>{{ $member->position }}</p>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <p>{{ $member->description }}</p>
            </div>
            @if ($member->profile_picture)
                <div class="mb-3">
                    <label class="form-label">Profile Picture</label>
                    <div>
                        <img src="{{ asset('storage/' . $member->profile_picture) }}" alt="{{ $member->name }}" class="img-thumbnail mt-2" width="150">
                    </div>
                </div>
            @endif
            <div class="mb-3">
                <label class="form-label">WhatsApp Link</label>
                <p><a href="{{ $member->whatsapp_link }}" target="_blank">{{ $member->whatsapp_link }}</a></p>
            </div>
            <div class="mb-3">
                <label class="form-label">Instagram Link</label>
                <p><a href="{{ $member->instagram_link }}" target="_blank">{{ $member->instagram_link }}</a></p>
            </div>
            <div class="mb-3">
                <label class="form-label">TikTok Link</label>
                <p><a href="{{ $member->tiktok_link }}" target="_blank">{{ $member->tiktok_link }}</a></p>
            </div>
            <a href="{{ route('admin.team.index') }}" class="btn btn-primary">Back to List</a>
        </div>
    </div>
</div>
@endsection
