@extends('layouts.editorial')

@section('title', 'Register — sd')
@section('meta_description', 'Request access to the studio.')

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

        <form method="POST" action="{{ route('register') }}" class="ed-login__form">
            @csrf
            
            <div class="ed-form__group">
                <label class="ed-form__label" for="name">FULL NAME</label>
                <input type="text" id="name" name="name" class="ed-form__input" value="{{ old('name') }}" required autofocus placeholder="Jane Doe">
            </div>

            <div class="ed-form__group">
                <label class="ed-form__label" for="email">EMAIL ADDRESS</label>
                <input type="email" id="email" name="email" class="ed-form__input" value="{{ old('email') }}" required placeholder="name@sd.studio">
            </div>

            <div class="ed-form__group">
                <label class="ed-form__label" for="password">PASSWORD</label>
                <input type="password" id="password" name="password" class="ed-form__input" required placeholder="••••••••">
            </div>

            <div class="ed-form__group">
                <label class="ed-form__label" for="password_confirmation">CONFIRM PASSWORD</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="ed-form__input" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="ed-form__submit" data-hover style="margin-top: 16px;">Create Account →</button>
        </form>

        <div style="margin-top: 24px; text-align: center;">
            <a href="{{ route('login') }}" class="mono" data-hover style="color:var(--meta);font-size:11px;">← RETURN TO LOGIN</a>
        </div>
    </div>
</div>

<div class="cursor" id="cursor"></div>

@endsection
