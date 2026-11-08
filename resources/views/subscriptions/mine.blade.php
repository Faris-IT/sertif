@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara')
@section('hide_footer', '1')

@section('content')

    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    <div class="mb-4">
                        <h1 class="section-heading" style="margin-bottom: 8px;">Permintaan saya</h1>
                        <p style="color: var(--muted); margin: 0;">
                            Daftar pengajuan layanan yang pernah Anda kirim.
                        </p>
                    </div>

                    @if (session('success'))
                        <div
                            style="; border: 1px solid #000000; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @forelse ($subscriptions as $subscription)
                        <div class="feature mb-3">

                            <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
                                <div>
                                    <h2 style="font-size: 1.05rem; font-weight: 700; margin: 0 0 4px;">
                                        {{ $subscription->service->name ?? 'Layanan tidak tersedia' }}
                                    </h2>
                                    <p style="color: var(--muted); font-size: 0.85rem; margin: 0;">
                                        Diajukan {{ $subscription->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>

                                @php
                                    $statusLabel = match ($subscription->status) {
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        default => ucfirst($subscription->status),
                                    };
                                    $statusClass = match ($subscription->status) {
                                        'approved', 'accepted', 'completed' => 'success',
                                        'rejected', 'cancelled' => 'danger',
                                        default => 'warning',
                                    };
                                @endphp

                                <span class="badge-soft {{ $statusClass }} align-self-start">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <hr style="border-color: var(--line); margin: 0 0 16px;">

                            <div class="d-grid gap-1" style="font-size: 0.9rem; color: var(--ink-soft);">
                                <p style="margin: 0;">
                                    <strong style="color: var(--ink);">Nama:</strong>
                                    {{ $subscription->customer_name }}
                                </p>
                                <p style="margin: 0;">
                                    <strong style="color: var(--ink);">Telepon:</strong>
                                    {{ $subscription->phone }}
                                </p>
                                <p style="margin: 0;">
                                    <strong style="color: var(--ink);">Alamat pemasangan:</strong>
                                    {{ $subscription->installation_address }}
                                </p>

                                @if ($subscription->notes)
                                    <p style="margin: 0;">
                                        <strong style="color: var(--ink);">Catatan:</strong>
                                        {{ $subscription->notes }}
                                    </p>
                                @endif
                            </div>

                        </div>
                    @empty
                        <div class="feature text-center">
                            <h2 style="font-size: 1.1rem; font-weight: 700; margin: 0 0 8px;">
                                Belum ada pengajuan
                            </h2>
                            <p style="color: var(--muted); margin-bottom: 20px;">
                                Pengajuan layanan Anda akan muncul di halaman ini.
                            </p>
                            <a href="{{ route('services.index') }}" class="btn-primary-custom">
                                Lihat layanan
                            </a>
                        </div>
                    @endforelse

                    @if ($subscriptions->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $subscriptions->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

@endsection