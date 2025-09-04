@extends('layouts.default')

@section('css')
<link rel="stylesheet" href="{{asset('css/common.css')}}">
@endsection

@section('content')
<div class="attendance__content">
    <form class="attendance-form" action="/attendance" method="post" novalidate>
       @csrf

        <div class="situation">
            <a class="situation_message">勤務外</a>
        </div>


            <div class="date">
                {{ \Carbon\Carbon::now()->format('Y年m月d日(l)') }}
            </div>
            <div class="time">
                {{ \Carbon\Carbon::now()->format('H:i') }}
            </div>

                <div class="attendance__button">
                    <button class="form__button-submit" type="submit">出勤</button>
                </div>
</div>
@endsection