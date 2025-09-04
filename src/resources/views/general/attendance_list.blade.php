@extends('layouts.default')

@section('css')
<link rel="stylesheet" href="{{ asset('css/user.css')}}">
@endsection

@section('content')
<div class="listform">
    <h2　class="attendancelist__heading">勤怠一覧</h2>

    <table class="weight-logs__table">
        <tr class="attendance-logs__table--row">
            <th class="attendance-logs__table--header-date">日付</th>
            <th class="attendance-logs__table--header-start">出勤</th>
            <th class="attendance-logs__table--header-close">退勤</th>
            <th class="attendance-logs__table--header-break">休憩</th>
            <th class="attendance-logs__table--header-worktime">合計</th>
            <th class="attendance-logs__table--header-detail">詳細</th>
        </tr>
        @foreach($attendances as $attendancelog)
        <tr class="attendance-logs__table--row">
            <td class="attendance-logs__table--header-content">
                 {{$attendanceLog->date}}
            </td>
            <td class="attendance-logs__table--header-content">
                 {{$attendanceLog->stat}}
            </td>
            <td class="attendance-logs__table--header-content">
                 {{$attendanceLog->close}}
            </td>
            <td class="attendance-logs__table--header-content">
                 {{$attendanceLog->break}}
            </td>
            <td class="attendance-logs__table--header-content">
                 {{$attendanceLog->worktime}}
            </td>
            <td class="attendance-logs__table--header-content">
                 <form action="" method="get" class="attendance-logs__table--form">
                    @csrf
                    <button class="attendance-logs__table--button" type="submit">詳細
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection