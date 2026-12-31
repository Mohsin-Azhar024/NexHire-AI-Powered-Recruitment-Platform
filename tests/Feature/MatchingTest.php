<?php

namespace Tests\Feature;

use App\Mail\DemoMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MatchingTest extends TestCase
{
    use RefreshDatabase;

    private function job(int $employer, string $title, string $skills, string $area, int $years, int $salary): void
    {
        $this->withSession(['FRONT_USER_ID' => $employer])->post('/user_org', [
            'tittle' => $title, 'skills' => $skills, 'discipline' => 'BS', 'discipline_category' => $area, 'experience' => $years, 'salary' => $salary,
            'location' => 'Demo City', 'job_category' => 'Any', 'job_sub_category' => 'Any', 'job_desc' => 'Text', 'job_type' => ['full'], 'marital_status' => 'any',
        ])->assertRedirect('/plan');
    }

    public function test_registration_code_and_login(): void
    {
        Mail::fake();
        $this->post('/user_register', ['name' => 'Test User', 'email' => 'user@example.org', 'password' => 'secret-1', 'confirm_password' => 'secret-1', 'user_type' => 'candidate'])->assertRedirect();
        $id = DB::table('users')->where('email', 'user@example.org')->value('id');
        $this->get("/otp/{$id}")->assertOk();
        $this->assertMatchesRegularExpression('/^\d{6}$/', DB::table('otp')->where('email', 'user@example.org')->value('otp'));
        $code = DB::table('otp')->where('email', 'user@example.org')->value('otp');
        $this->assertStringContainsString($code, (new DemoMail(['name' => 'Test User', 'otp' => $code]))->render());
        $this->post('/otp/verify', ['email' => 'user@example.org', 'otp' => 'wrong'])->assertSessionHas('error');
        $this->post('/otp/verify', ['email' => 'user@example.org', 'otp' => $code])->assertRedirect('/login');
        $this->post('/user_login', ['email' => 'user@example.org', 'password' => 'secret-1'])->assertSessionHas('FRONT_USER_ID', $id);
    }

    public function test_best_matching_job_comes_first(): void
    {
        $employer = DB::table('users')->insertGetId(['name' => 'Employer', 'email' => 'e@example.org', 'password' => 'x']);
        $candidate = DB::table('users')->insertGetId(['name' => 'Candidate', 'email' => 'c@example.org', 'password' => 'x']);
        $this->job($employer, 'Accountant', 'Excel', 'Finance', 2, 60000);
        $this->job($employer, 'Backend Developer', 'Java', 'IT', 3, 70000);
        $this->job($employer, 'Backend Developer', 'PHP', 'IT', 1, 55000);
        DB::table('candidate_certification')->insert(['user_id' => $candidate, 'degree' => 'BS', 'area' => 'IT']);
        DB::table('candidate_experience')->insert(['user_id' => $candidate, 'company' => 'Demo']);
        DB::table('candidate_skill')->insert(['user_id' => $candidate, 'job_title' => 'Backend Developer', 'skills' => 'PHP', 'salary' => 50000]);

        $jobs = $this->withSession(['FRONT_USER_ID' => $candidate])->get('/get_candidate')->assertOk()->json('recommendedJobsDetails');

        $this->assertSame(['PHP', 'Java'], array_column($jobs, 'skills'));
        $this->assertGreaterThan($jobs[1]['similarity_score'], $jobs[0]['similarity_score']);
    }

    public function test_empty_profile_gets_no_recommendations(): void
    {
        $this->withSession(['FRONT_USER_ID' => 1])->get('/get_candidate')->assertOk()->assertJsonPath('recommendedJobsDetails', []);
    }
}
