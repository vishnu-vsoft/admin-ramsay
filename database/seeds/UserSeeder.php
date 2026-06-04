<?php

use Vanguard\Role;
use Vanguard\Support\Enum\UserStatus;
use Vanguard\User;
use Vanguard\Country;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = Role::where('name', 'Admin')->first();
        $appraiser = Role::where('name', 'Appraiser')->first();
        $country = Country::where('name', 'India')->first();

        User::create([
            'first_name' => 'Super Admin',
            'email' => 'admin@ramsayrealestate.com',
            'username' => 'admin',
            'password' => 'admin@ramsay',
            'avatar' => null,
            'country_id' => null,
            'role_id' => $admin->id,
            'status' => UserStatus::ACTIVE,
            'email_verified_at' => now(),
        ]);
    User::create([
        'first_name' => 'Appraiser user',
        'last_name' => 'Appraiser user',
        'email' => 'Appraiser@ramsayrealestate.com',
        'username' => 'Appraiser',
        'password' => 'Appraiser@123',
        'company_name' => 'Appraiser',
        'phone' => '2454254254',
        'address'=>'test',
        'city'=>'City',
        'region'=>'Religion',
        'avatar' => null,
        'country_id' => $country->id,
        'role_id' => $appraiser->id,
        'status' => UserStatus::ACTIVE,
        'email_verified_at' => now(),
    ]);

    }
}
