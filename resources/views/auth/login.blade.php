@extends('layouts.editorial')

@section('title', 'Login — sd')
@section('meta_description', 'Sign in to the studio.')

@section('content')

<div class="ed-login">
    <div class="ed-login__box reveal">
        
        <h1 class="ed-login__title">sd.</h1>
        <p class="ed-login__sub mono">INTERNAL ACCESS</p>

        @if($errors->any())
        <div class="ed-login__error mono">
            ⚠️ {{ $errors->first() }}
        </div>
        <br>
        @endif

        <form method="POST" action="{{ route('login') }}" class="ed-login__form">
            @csrf
            <div class="ed-form__group">
                <label class="ed-form__label" for="email">EMAIL ADDRESS</label>
                <input type="email" id="email" name="email" class="ed-form__input" value="{{ old('email') }}" required autofocus placeholder="name@sd.studio">
            </div>
            <div class="ed-form__group">
                <label class="ed-form__label" for="password">PASSWORD</label>
                <input type="password" id="password" name="password" class="ed-form__input" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="ed-form__submit" data-hover style="margin-top: 16px;">Authenticate →</button>
        </form>

        <div style="margin-top: 24px; text-align: center; display: flex; flex-direction: column; gap: 12px;">
            <a href="{{ route('register') }}" class="mono" data-hover style="color:var(--meta);font-size:11px;">REQUEST ACCESS</a>
            <a href="/" class="mono" data-hover style="color:var(--meta);font-size:11px;">← RETURN TO MAIN SITE</a>
        </div>
    </div>
</div>

<div class="cursor" id="cursor"></div>

@endsection
