@extends('layouts.app')

@section('title', 'PT Solusi Net Nusantara')

@section('content')

    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">

                    <a href="{{ route('services.show', $service) }}" class="btn-outline-custom mb-4"
                        style="padding: 8px 16px; font-size: 0.85rem;">
                        Kembali
                    </a>

                    <div class="feature">

                        <h1 style="font-size: 1.45rem; font-weight: 700; margin: 0 0 8px;">
                            Form Pengajuan Layanan
                        </h1>

                        <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 28px;">
                            Layanan yang diajukan:
                            <strong style="color: var(--ink);">{{ $service->name }}</strong>
                        </p>

                        @if ($errors->any())
                            <div
                                style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                                <strong>Periksa kembali input Anda:</strong>
                                <ul style="margin: 8px 0 0; padding-left: 20px;">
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
                                <input type="text" name="customer_name" id="customer_name" class="form-control"
                                    value="{{ old('customer_name', auth()->user()->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor telepon</label>
                                <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone') }}"
                                    placeholder="08xxxxxxxxxx" inputmode="numeric" pattern="[0-9]*" minlength="8"
                                    maxlength="20" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                <small style="color: var(--muted); font-size: 0.8rem;">
                                    Hanya angka, 8 sampai 20 digit.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="installation_address" class="form-label">Alamat pemasangan</label>
                                <textarea name="installation_address" id="installation_address" class="form-control"
                                    rows="4" required>{{ old('installation_address') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="notes" class="form-label">
                                    Catatan tambahan
                                    <span style="color: var(--muted); font-weight: 400;">(opsional)</span>
                                </label>
                                <textarea name="notes" id="notes" class="form-control" rows="3"
                                    placeholder="Tuliskan informasi tambahan jika ada">{{ old('notes') }}</textarea>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn-primary-custom">
                                    Kirim pengajuan
                                </button>

                                <a href="{{ route('services.show', $service) }}" class="btn-outline-custom">
                                    Batal
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection