<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_role_accounts_and_idempotent_faker_patients(): void
    {
        $this->seed(DemoDataSeeder::class);

        $accounts = [
            'admin' => 'Admin',
            'reception' => 'Receptionist',
            'doctor' => 'Doctor',
            'accounts' => 'Accountant',
            'nurse' => 'Nurse',
            'pharmacist' => 'Pharmacist',
        ];

        foreach ($accounts as $login => $group) {
            $user = User::where('login', $login)->firstOrFail();
            $this->assertSame($group, $user->group);
            $this->assertTrue(Hash::check('Demo@2026', $user->password));
        }

        foreach (['pharmacy_sale', 'pharmacy_stock_view', 'medicine_view'] as $permission) {
            $this->assertDatabaseHas('permission', [
                'permission_name' => $permission,
                'permission_group' => 'pharmacist',
                'permission_type' => 'yes',
            ]);
        }

        $this->actingAs(User::where('login', 'pharmacist')->firstOrFail())
            ->get('/pharmacy')
            ->assertOk();
        $this->get('/pharmacy/create')->assertOk();

        $this->assertSame(10, Patient::where('how_added', 'Faker demo data')->count());

        $this->seed(DemoDataSeeder::class);

        $this->assertSame(10, Patient::where('how_added', 'Faker demo data')->count());
        $this->assertSame(count($accounts), User::whereIn('login', array_keys($accounts))->count());
    }
}
