@extends('user/include.layout')

@section('content')
<style>
    /* Page Styling */
    .download-card {
        transition: all 0.3s ease-in-out;
        border-radius: 15px;
    }
    .download-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .download-btn {
        border-radius: 30px;
        font-weight: 500;
        padding: 8px 20px;
        transition: all 0.3s ease-in-out;
    }
    .download-btn:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }
    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
    }
    .banner {
        background: linear-gradient(135deg, #F47C20, #F47C20);
        padding: 30px;
        border-radius: 15px;
        color: white;
        text-align: center;
        margin-bottom: 30px;
    }
</style>

<div class="container py-4">
    <!-- Banner -->
    <div class="banner">
        <i class="fa-solid fa-fingerprint fa-2x mb-2"></i>
        <h1 class="mb-2">Biometric Device Software Downloads</h1>
        <p class="mb-0">Get the latest RD Service, Drivers, and Guides for Mantra & Morpho devices.</p>
    </div>

    <div class="row g-4">
        <!-- Mantra Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 download-card h-100">
                <div class="card-body">
                  <h4 class="section-title mb-3" style="color:#003399; font-weight:700;">
    <i class="fa-solid fa-fingerprint me-2"></i> Mantra
</h4>

                    <p class="text-muted">Download the required software and guide for Mantra biometric devices.</p>
                    <div class="mt-3">
                        <a href="https://drive.google.com/file/d/1zcFSZM6BnFxwGZETDB6k8DkPf3hW5ZRq/view?usp=sharing" target="_blank" class="btn btn-success download-btn me-2">
                            <i class="fa-solid fa-download me-1"></i> RD Service
                        </a>
                        <a href="https://drive.google.com/file/d/1KAvRfY_PrwhsiempTtSnBaT2ZD2lLzRH/view?usp=sharing" target="_blank" class="btn btn-primary download-btn me-2">
                            <i class="fa-solid fa-download me-1"></i> RD Drive
                        </a>
                        <a href="https://drive.google.com/file/d/1W9LxdKvomDdm0YOXB2umIwJk_h4dqOON/view?usp=sharing" target="_blank" class="btn btn-danger download-btn">
                            <i class="fa-solid fa-file-pdf me-1"></i> Guide
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Morpho Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 download-card h-100">
                <div class="card-body">
                    <h4 class="section-title mb-3" style="color:#003399; font-weight:700;">
                        <i class="fa-solid fa-fingerprint me-2"></i> Morpho
                    </h4>
                    <p class="text-muted">Download the latest RD Service and Drivers for Morpho biometric devices.</p>
                    <div class="mt-3">
                        <a href="https://drive.google.com/file/d/1W9LxdKvomDdm0YOXB2umIwJk_h4dqOON/view?usp=sharing" target="_blank" class="btn btn-success download-btn">
                            <i class="fa-solid fa-download me-1"></i> RD Service / Drive
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
