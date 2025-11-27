@extends('layouts.admin')

@section('content')
    <h1>Website Settings</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                @foreach($settings as $setting)
                    <div class="mb-3">
                        <label for="{{ $setting->key }}" class="form-label">{{ $setting->display_name }}</label>
                        
                        @if($setting->type == 'text')
                            <input type="text" class="form-control" id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}">
                        
                        @elseif($setting->type == 'textarea')
                            <textarea class="form-control" id="{{ $setting->key }}" name="{{ $setting->key }}" rows="4">{{ $setting->value }}</textarea>
                        
                        @elseif($setting->type == 'image')
                            <input class="form-control" type="file" id="{{ $setting->key }}" name="{{ $setting->key }}">
                            @if($setting->value)
                                <img src="{{ asset($setting->value) }}" alt="{{ $setting->display_name }}" width="150" class="mt-2 rounded">
                            @endif
                        @endif

                    </div>
                @endforeach

                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
@endsection
