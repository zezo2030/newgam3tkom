@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <h1 class="auth-title">تسجيل الدخول</h1>
        <p class="auth-sub text-muted">أهلاً بعودتك! سجّل دخولك للمتابعة.</p>

        @if($errors->any())
            <div class="alert alert-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    class="form-input @error('email') is-invalid @enderror"
                    placeholder="example@mail.com"
                />
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="form-input @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                />
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary auth-btn">دخول</button>
        </form>

        <p class="auth-switch text-muted">
            ليس لديك حساب؟
            <a href="{{ route('signup') }}">انضم الآن</a>
        </p>
    </div>
</div>
@endsection

@push('styles')
<style>
.auth-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: calc(100vh - 120px);
    padding: 24px 18px;
}
.auth-card {
    width: 100%;
    max-width: 440px;
}
.auth-title {
    font-size: 1.6rem;
    font-weight: 900;
    margin: 0 0 6px;
}
.auth-sub { margin: 0 0 24px; font-size: .95rem; }

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 18px;
}
.form-group label {
    font-weight: 700;
    font-size: .9rem;
}
.form-input {
    padding: 11px 14px;
    border: 2px solid var(--line);
    border-radius: 12px;
    font-size: 1rem;
    background: var(--bg);
    color: var(--ink);
    transition: border-color .18s;
}
.form-input:focus {
    outline: none;
    border-color: var(--coral);
}
.form-input.is-invalid { border-color: var(--pink); }
.field-error { color: var(--pink); font-size: .82rem; }

.alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-size: .9rem; }
.alert-error { background: rgba(255,62,127,.08); color: var(--pink); border: 1px solid rgba(255,62,127,.2); }

.auth-btn { width: 100%; justify-content: center; margin-top: 4px; }
.auth-switch { margin-top: 20px; text-align: center; font-size: .9rem; }
.auth-switch a { color: var(--coral-deep); font-weight: 700; text-decoration: none; }
</style>
@endpush
