<?php

namespace Database\Seeders;

use App\Enums\IsAdmin;
use App\Enums\UserStatus;
use App\Models\Airline;
use App\Models\Airplane;
use App\Models\Airport;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * اجرای سیدرهای پایه سامانه فرودگاه
     *
     * @return void
     */
    public function run(): void
    {
        $adminRole = Role::query()->firstOrCreate(
            ['code' => 'admin'],
            ['name' => 'مدیر کل', 'is_admin' => IsAdmin::True]
        );

        $customerRole = Role::query()->firstOrCreate(
            ['code' => 'customer'],
            ['name' => 'مسافر', 'is_admin' => IsAdmin::False]
        );

        $admin = User::query()->firstOrCreate(
            ['username' => 'admin'],
            [
                'first_name' => 'علیرضا',
                'last_name' => 'مدیری',
                'national_code' => '0012345678',
                'mobile' => '09121111111',
                'email' => 'admin@airport.test',
                'role_id' => $adminRole->id,
                'status' => UserStatus::Active,
                'password' => Hash::make('123456'),
            ]
        );

        User::query()->firstOrCreate(
            ['username' => 'user'],
            [
                'first_name' => 'محمد',
                'last_name' => 'رضایی',
                'national_code' => '0023456789',
                'mobile' => '09122222222',
                'email' => 'user@airport.test',
                'role_id' => $customerRole->id,
                'status' => UserStatus::Active,
                'password' => Hash::make('123456'),
            ]
        );

        $airports = [
            ['iata_code' => 'IKA', 'name' => 'فرودگاه بین‌المللی امام خمینی', 'city' => 'تهران'],
            ['iata_code' => 'THR', 'name' => 'فرودگاه بین‌المللی مهرآباد', 'city' => 'تهران'],
            ['iata_code' => 'MHD', 'name' => 'فرودگاه بین‌المللی شهید هاشمی‌نژاد', 'city' => 'مشهد'],
            ['iata_code' => 'IFN', 'name' => 'فرودگاه بین‌المللی شهید بهشتی', 'city' => 'اصفهان'],
            ['iata_code' => 'SYZ', 'name' => 'فرودگاه بین‌المللی شهید دستغیب', 'city' => 'شیراز'],
        ];

        foreach ($airports as $airport) {
            Airport::query()->firstOrCreate(
                ['iata_code' => $airport['iata_code']],
                array_merge($airport, ['created_by' => $admin->id, 'updated_by' => $admin->id])
            );
        }

        $iranAir = Airline::query()->firstOrCreate(
            ['code' => 'IR'],
            ['name' => 'هواپیمایی جمهوری اسلامی ایران (هما)', 'created_by' => $admin->id, 'updated_by' => $admin->id]
        );

        $mahanAir = Airline::query()->firstOrCreate(
            ['code' => 'W5'],
            ['name' => 'هواپیمایی ماهان', 'created_by' => $admin->id, 'updated_by' => $admin->id]
        );

        Airplane::query()->firstOrCreate(
            ['airline_id' => $iranAir->id, 'model' => 'Airbus A320'],
            ['total_seats' => 150, 'created_by' => $admin->id, 'updated_by' => $admin->id]
        );

        Airplane::query()->firstOrCreate(
            ['airline_id' => $mahanAir->id, 'model' => 'Boeing 747'],
            ['total_seats' => 300, 'created_by' => $admin->id, 'updated_by' => $admin->id]
        );
    }
}
