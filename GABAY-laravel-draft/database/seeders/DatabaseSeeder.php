<?php

namespace Database\Seeders;

use App\Models\FieldOption;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // SAMPLE ACCOUNTS FOR DEVELOPMENT ONLY. Change these passwords (or delete the accounts) before deploying.
        User::firstOrCreate(['email' => 'admin@gabay.test'], [
            'name' => 'Guidance Director (sample)', 'password' => 'ChangeMe-Admin1', 'role' => 'admin', 'is_active' => true,
        ]);
        User::firstOrCreate(['email' => 'staff@gabay.test'], [
            'name' => 'Guidance Staff (sample)', 'password' => 'ChangeMe-Staff1', 'role' => 'staff', 'is_active' => true,
        ]);

        // Sample dropdown options. The admin can edit these in the app (Admin > Dropdown Options).
        $options = [
            'course' => ['Sample Course A', 'Sample Course B'],
            'diagnosis' => ['Anxiety', 'Depression', 'Academic stress', 'Family concern', 'Bullying', 'Attendance'],
            'referral_source' => ['Adviser', 'Teacher', 'Parent', 'Self-referral'],
        ];
        foreach ($options as $group => $labels) {
            foreach ($labels as $label) {
                FieldOption::firstOrCreate(['group' => $group, 'label' => $label]);
            }
        }
    }
}
