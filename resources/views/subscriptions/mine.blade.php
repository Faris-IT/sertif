@extends('layouts.app')

@section('title', 'Permintaan Saya | PT Solusi Net Nusantara')

@section('content')

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="mb-4">
                    <span class="section-tag">Akun</span>
                    <h1 class="section-heading" style="margin-bottom: 8px;">Permintaan Saya</h1>
                    <p style="color: var(--muted); margin: 0;">
                        Daftar pengajuan layanan yang pernah Anda kirim.
                    </p>
                </div>

                @if (session('success'))
                    <div class="alert alert-info">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @forelse ($subscriptions as $subscription)
                    <div class="feature mb-3">
                        <div class="d-flex flex-wrap justify-content-between gap-3 mb-2">
                            <div>
                                <h2 style="font-size: 1.05rem; font-weight: 700; margin: 0 0 4px;">
                                    {{ $subscription->service->name ?? 'Layanan tidak tersedia' }}
                                </h2>
                                <p style="color: var(--muted); font-size: 0.85rem; margin: 0;">
                                    Diajukan {{ $subscription->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            @php
                                $statusClass = match ($subscription->status) {
                                    'approved', 'accepted', 'completed' => 'success',
                                    'rejected', 'cancelled' => 'danger',
                                    default => 'warning',
                                };
                            @endphp

                            <span class="badge-soft {{ $statusClass }} align-self-start">
                                {{ ucfirst($subscription->status) }}
                            </span>
                        </div>

                        <hr style="border-color: var(--line); margin: 16px 0;">

                        <div style="font-size: 0.9rem; color: var(--ink-soft);" class="d-grid gap-1">
                            <p style="margin: 0;"><strong style="color: var(--ink);">Nama:</strong> {{ $subscription->customer_name }}</p>
                            <p style="margin: 0;"><strong style="color: var(--ink);">Telepon:</strong> {{ $subscription->phone }}</p>
                            <p style="margin: 0;"><strong style="color: var(--ink);">Alamat:</strong> {{ $subscription->installation_address }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fa-solid fa-clipboard-list fa-2x mb-3 d-block" style="opacity: .4; color: var(--muted);"></i>
                        <h2 style="font-size: 1.1rem; font-weight: 700; margin: 0 0 8px;">Belum ada pengajuan</h2>
                        <p style="color: var(--muted); margin-bottom: 20px;">
                            Pengajuan layanan Anda akan muncul di halaman ini.
                        </p>
                        <a href="{{ route('services.index') }}" class="btn-primary-custom">
                            Lihat Layanan
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $subscriptions->links() }}
                </div>

            </div>
        </div>
    </div>
</section>

@endsection