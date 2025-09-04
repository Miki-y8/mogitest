<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendancesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user=[
            'name'=>'sample',
            'email'=>'hoge@example.com',
            'password'=>111
        ];
        DB::table('users')->insert($user);


        $attendance_log=[
            'user_id'=>1,
            'start'=>'09:00',
            'close'=>'18:00',
            'break'=>'01:00',
            'worktime'=>'08:00',
            'date'=>'2025-06-01'
        ];
        DB::table('Attendances')->insert($attendance_log);
    }
}
