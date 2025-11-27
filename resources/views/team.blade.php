@extends('layouts.app')

@push('styles')
<style>
    .team-header {
        background: linear-gradient(45deg, #6f42c1, #fd7e14);
        padding: 6rem 0;
    }

    .team-section {
        padding: 6rem 0;
        background-color: #f8f9fa;
    }

    .team-card {
        background: #ffffff;
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }

    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .team-card .card-img-top-wrapper {
        height: 200px;
        overflow: hidden;
        background-size: cover;
        background-position: center;
        transition: transform 0.5s ease;
    }

    .team-card:hover .card-img-top-wrapper {
        transform: scale(1.1);
    }

    .team-card .card-body {
        padding: 2rem;
        position: relative;
    }

    .team-card .member-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff;
        margin-top: -75px;
        position: relative;
        z-index: 2;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .team-card .member-role {
        font-weight: 600;
        color: #6f42c1;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.8rem;
    }

    .team-card .member-bio {
        color: #6c757d;
        font-size: 0.95rem;
    }

    .social-links a {
        color: #adb5bd;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        margin: 0 0.5rem;
    }

    .social-links a:hover {
        color: #fd7e14;
        transform: scale(1.2);
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <header class="team-header text-white">
        <div class="container text-center">
            <h1 class="display-3 fw-bold" data-aos="fade-down">{{ setting('team_title', 'Pasukan Hebat Kami') }}</h1>
            <p class="lead" data-aos="fade-up" data-aos-delay="100">{{ setting('team_subtitle', 'Orang-orang penuh semangat yang membuat keajaiban terjadi di Krispkuyy.') }}</p>
        </div>
    </header>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            @php
                $teamChunks = $teamMembers->chunk(3);
            @endphp

            @foreach ($teamChunks as $chunk)
                <div class="row justify-content-center g-4 mb-4">
                    @foreach ($chunk as $index => $member)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="card team-card text-center h-100">
                                <div class="card-img-top-wrapper" style="background-image: url('{{ asset('storage/' . $member->profile_picture) }}');">
                                </div>
                                <div class="card-body">
                                    <img src="{{ asset('storage/' . $member->profile_picture_2) }}" class="member-photo" alt="{{ $member->name }}">
                                    <h4 class="card-title fw-bold mt-3 mb-1">{{ $member->name }}</h4>
                                    <p class="member-role mb-3">{{ $member->position }}</p>
                                    <p class="member-bio">{{ $member->description }}</p>
                                    <div class="social-links mt-4">
                                        @if($member->whatsapp_link)
                                            <a href="{{ $member->whatsapp_link }}" target="_blank"><i class="fab fa-whatsapp"></i></a>
                                        @endif
                                        @if($member->instagram_link)
                                            <a href="{{ $member->instagram_link }}" target="_blank"><i class="fab fa-instagram"></i></a>
                                        @endif
                                        @if($member->tiktok_link)
                                            <a href="{{ $member->tiktok_link }}" target="_blank"><i class="fab fa-tiktok"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endsection