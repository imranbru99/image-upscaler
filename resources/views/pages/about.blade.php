@extends('layouts.app')
@section('title', 'About FrostDesk')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Image Upscaler productized for real operators</h2>
            <p class="lede">FrostDesk Image is a Laravel + Filament product built around Image Upscaler. The public site showcases the visual workspace; the admin panel runs customers, jobs, inventory, and invoices.</p>
            <p class="lede">Use it as a portfolio-ready SaaS demo or a starting point for a specialized tool business — with unique branding, features, and docs.</p>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1400&q=80" alt="FrostDesk Image" style="width:100%;height:360px;object-fit:cover;border-radius:1rem;">
        </div>
    </div>
</section>
@endsection
