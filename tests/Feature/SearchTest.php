<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsStaff()
    {
        return $this->actingAs(User::create([
            'firstname' => 'Test',
            'lastname' => 'Staff',
            'login' => 'searchstaff',
            'email' => 'searchstaff@example.test',
            'desc' => '',
            'group' => 'Admin',
            'password' => bcrypt('secret'),
        ]));
    }

    public function test_global_search_get_prefills_term_for_search_page(): void
    {
        $this->actingAsStaff()
            ->get('/search?q=Amina')
            ->assertOk()
            ->assertSee('value="Amina"', false);
    }

    public function test_global_search_endpoint_returns_matching_patients(): void
    {
        $this->actingAsStaff();
        Patient::create([
            'name' => 'Amina Yousaf',
            'patient_id' => '000001',
            'img_url' => '',
            'email' => '',
            'doctor' => '',
            'address' => '',
            'phone' => '03001234567',
            'sex' => 'female',
            'age' => '34',
            'bloodgroup' => 'O+',
            'ion_user_id' => '',
            'how_added' => 'test',
        ]);

        $this->postJson('/search', ['search' => 'Amina'])
            ->assertOk()
            ->assertJsonPath('patients.0.name', 'Amina Yousaf');
    }
}
