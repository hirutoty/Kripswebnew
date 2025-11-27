@extends('layouts.app')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(45deg, rgba(255, 154, 42, 0.9), rgba(255, 90, 95, 0.9)), url('https://images.unsplash.com/photo-1559181567-c3190ca9959b?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80') no-repeat center center;
        background-size: cover;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    body {
        background-color: #f4f7f6;
    }

    .section-title {
        font-weight: 800;
        color: #333;
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(45deg, #ff9a2a, #ff5a5f);
        border-radius: 2px;
    }

    .about-section {
        padding: 4rem 0;
    }

    .about-card {
        background: #fff;
        border-radius: 15px;
        padding: 3rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 3rem;
    }
    
    .about-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }

    .icon-box {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: inline-block;
        background: -webkit-linear-gradient(45deg, #ff9a2a, #ff5a5f);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <header class="page-header py-5 under-nav">
        <div class="container text-center">
            <h1 class="display-4 fw-bold text-white" data-aos="fade-down">{{ setting('about_title', 'Tentang Kami') }}</h1>
            <p class="lead text-white-50" data-aos="fade-up">{{ setting('about_subtitle', 'Mengenal lebih dekat dengan Krispkuyy.') }}</p>
        </div>
    </header>

    <div class="container py-5">
        <!-- Section 1: About Krispkuyy -->
        <div class="about-card" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="../../images/tentang.jpeg" alt="{{ setting('about_sec1_title') }}" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-md-6">
                    <i class="bi bi-gem icon-box"></i>
                    <h2 class="section-title">{{ setting('about_sec1_title') }}</h2>
                    <p class="text-muted">{{ setting('about_sec1_text') }}</p>
                </div>
            </div>
        </div>

        <!-- Section 2: Business Background -->
        <div class="about-card" data-aos="fade-up" data-aos-delay="100">
            <div class="row align-items-center">
                <div class="col-md-6 order-md-2">
                    <img src="../../images/pisang.jpg" alt="{{ setting('about_sec2_title') }}" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-md-6 order-md-1">
                    <i class="bi bi-briefcase-fill icon-box"></i>
                    <h2 class="section-title">{{ setting('about_sec2_title') }}</h2>
                    <p class="text-muted">{{ setting('about_sec2_text') }}</p>
                </div>
            </div>
        </div>

        <!-- Section 3: Business Goal -->
        <div class="about-card" data-aos="fade-up" data-aos-delay="200">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="../../images/pisang2.jpg" alt="{{ setting('about_sec3_title') }}" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-md-6">
                    <i class="bi bi-bullseye icon-box"></i>
                    <h2 class="section-title">{{ setting('about_sec3_title') }}</h2>
                    <p class="text-muted">{{ setting('about_sec3_text') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection