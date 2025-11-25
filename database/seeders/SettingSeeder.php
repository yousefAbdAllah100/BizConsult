<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;


class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        setting::updateorcreate(['id'=>1],[
            'email'=>'yousef@yousef.com',
            'phone'=>'01096902443',
            'youtube'=>'yousef channel'

        ]);
    }
}
