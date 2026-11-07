@extends('layouts.app')

@section('title', 'Ajukan Layanan | PT Solusi Net Nusantara')

@section('content')

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <a href="{{ route('services.show', $service) }}" class="btn-outline-custom mb-4" style="padding: 8px 16px; font-size: 0.85rem;">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

                <div class="feature">

                    <h1 style="font-size: 1.5rem; font-weight: 700; margin: 0 0 8px;">
                        Form Pengajuan Layanan
                    </h1>

                    <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 24px;">
                        Layanan yang diajukan: <strong style="color: var(--ink);">{{ $service->name }}</strong>
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger" style="background: #fee2e2; border-color: #fecaca; color: #991b1b;">
                            <strong>Periksa kembali input Anda:</strong>
                            <ul class="mb-0 mt-2" style="padding-left: 20px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('subscriptions.store', $service) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nama lengkap</label>
                            <input
                                type="text"
                                name="customer_name"
                                id="customer_name"
                                class="form-control"
                                value="{{ old('customer_name', auth()->user()->name) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor telepon</label>
                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                class="form-control"
                                value="{{ old('phone') }}"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="installation_address" class="form-label">Alamat pemasangan</label>
                            <textarea
                                name="installation_address"
                                id="installation_address"
                                class="form-control"
                                rows="4"
                                required
                            >{{ old('installation_address') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label">
                                Catatan tambahan <span style="color: var(--muted); font-weight: 400;">(opsional)</span>
                            </label>
                            <textarea
                                name="notes"
                                id="notes"
                                class="form-control"
                                rows="3"
                                placeholder="Tuliskan informasi tambahan jika ada"
                            >{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn-primary-custom">
                            <i class="fa-solid fa-paper-plane"></i>
                            Kirim Pengajuan
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection