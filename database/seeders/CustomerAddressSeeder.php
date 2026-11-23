<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerAddress; // Ensure this matches your Model name
use App\Models\CustomerDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class CustomerAddressSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure Spatie roles exist
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
       

        // 3. Create 4 Customer Users and their matching Customer Addresses
        $customers = [
            [
                'first_name'  => 'Rahul',
                'last_name'  => 'Sharma',
                'email' => 'rahul@mailinator.com',
                'address' => [
                    'phone_number'      => '7410147458',
                    'alt_phone_number'  => null,
                    'picture'           => null,
                    'customer_types_id' => 2,
                    
                ],
            ],
            [
                'first_name'  => 'Priya',
                'last_name'  => 'Nair',
                'email' => 'priya@mailinator.com',
                'address' => [
                    'phone_number'      => '4519090900',
                    'alt_phone_number'  => '547012014',
                    'picture'           => null,
                    'customer_types_id' => 4,
                    
                ],
            ],
            [
                 'first_name'  => 'Amit',
                'last_name'  => 'Verma',
                'email' => 'amit@mailinator.com',
                'address' => [
                    'phone_number'      => '5478454784',
                    'alt_phone_number'  => '4571410145',
                    'picture'           => null,
                    'customer_types_id' => 4,
                    
                ],
            ],
            [
                'first_name'  => 'Sneha',
                'last_name'  => 'Nair',
                'email' => 'sneha@mailinator.com',
                'address' => [
                    'phone_number'      => '9847054321',
                    'alt_phone_number'  => null,
                    'picture'           => null,
                    'customer_types_id' => 1,
                    
                ],
            ],
        ];

        foreach ($customers as $data) {
            // Create the user
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'first_name'     => $data['first_name'],
                    'last_name'     => $data['last_name'],
                    'password' => Hash::make('Test@123'),
                ]
            );

            // Assign the 'customer' role via Spatie
            $user->assignRole($customerRole);

            // Create the customer_addresses record
            CustomerDetail::create(array_merge(
                [
                    'slug'    => Str::random(15),
                    'user_id' => $user->id,
                ],
                $data['address']
            ));
        }
    }
}
