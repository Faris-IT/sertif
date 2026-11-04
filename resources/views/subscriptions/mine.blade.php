@extends('layouts.app')

@section('title', 'Permintaan Saya')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <h1 class="h2 fw-bold">Permintaan Saya</h1>
            <p class="text-muted">Daftar pengajuan layanan yang pernah Anda kirim.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($subscriptions as $subscription)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between gap-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">
                                {{ $subscription->service->name ?? 'Layanan tidak tersedia' }}
                            </h2>
                            <p class="text-muted mb-2">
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

                        <span class="badge text-bg-{{ $statusClass }} align-self-start">
                            {{ ucfirst($subscription->status) }}
                        </span>
                    </div>

                    <hr>

                    <p class="mb-1">
                        <strong>Nama:</strong> {{ $subscription->customer_name }}
                    </p>
                    <p class="mb-1">
                        <strong>Telepon:</strong> {{ $subscription->phone }}
                    </p>
                    <p class="mb-0">
                        <strong>Alamat pemasangan:</strong>
                        {{ $subscription->installation_address }}
                    </p>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h2 class="h5">Belum ada pengajuan</h2>
                <p class="text-muted">Pengajuan layanan Anda akan muncul di halaman ini.</p>
                <a href="{{ route('services.index') }}" class="btn btn-primary">
                    Lihat Layanan
                </a>
            </div>
        @endforelse

        <div class="mt-4">
            {{ $subscriptions->links() }}
        </div>
    </div>
</section>
@endsection