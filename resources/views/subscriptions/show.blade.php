@auth
    <a
        href="{{ route('subscriptions.create', $service) }}"
        class="btn btn-primary btn-lg"
    >
        <i class="fas fa-paper-plane me-2"></i>Ajukan Layanan
    </a>
@else
    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
        <i class="fas fa-sign-in-alt me-2"></i>Login untuk Mengajukan
    </a>
@endauth