@extends('layouts.default')

@section('css')
<link rel="stylesheet" href="{{asset('css/user.css')}}">
@endsection

@section('content')
<div class="login-form">
    <div class="login-form__heading">
        <h2 class="login-form__heading">ログイン</h2>
    </div>
    <form class="login-form__form" action="/login" method="post">
        @csrf

        <div class="login-form__group">
            <label class="entry__name" for="email">メールアドレス</label>
            <input class="input" type="email" name="email" value="{{ old('email') }}" />
            <p class="register-form__error-message">
            {{-- @error('email')
            {{ $message }}
            @enderror --}}</p>
        </div>

        <div class="login-form__group">
            <label class="entry__name" for="password">パスワード</label>
            <input class="input" type="password" name="password" id="password">
            <p>
            {{-- @error('password')
            {{ $message }}
            @enderror --}}
            </p>
        </div>

        <div class="form__button">
            <button class="form__button-submit" type="submit">ログインする</button>
        </div>
        
    </form>
        <div class="registration__link">
            <a class="registration__button-submit" href="/registration">会員登録はこちら</a>
        </div>
        
</div>
@endsection
