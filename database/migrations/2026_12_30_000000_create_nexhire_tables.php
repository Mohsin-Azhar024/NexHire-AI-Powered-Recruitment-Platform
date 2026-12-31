<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The application tables, rebuilt from the queries in the code.
 * Tables and columns that already exist are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'status' => fn (Blueprint $table) => $table->boolean('status')->default(true),
            'type' => fn (Blueprint $table) => $table->string('type')->nullable(),
            'status_paid' => fn (Blueprint $table) => $table->boolean('status_paid')->default(false),
            'plan_id' => fn (Blueprint $table) => $table->unsignedBigInteger('plan_id')->nullable(),
        ] as $column => $definition) {
            if (! Schema::hasColumn('users', $column)) {
                Schema::table('users', $definition);
            }
        }

        $this->createIfMissing('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        $this->createIfMissing('employer', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('uid')->index();
            $table->string('tittle')->nullable();
            $table->string('location')->nullable();
            $table->string('job_category')->nullable();
            $table->string('job_sub_category')->nullable();
            $table->text('job_desc')->nullable();
            $table->string('job_type')->nullable();
            $table->string('marital_status')->nullable();
            $table->unsignedInteger('experience')->default(0);
            $table->unsignedInteger('salary')->default(0);
            $table->string('discipline')->nullable();
            $table->string('discipline_category')->nullable();
            $table->string('skills')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $this->createIfMissing('candidate_reg', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('cnic')->nullable();
            $table->string('father_name')->nullable();
            $table->string('dob')->nullable();
            $table->string('nationality')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('gender')->nullable();
            $table->string('religion')->nullable();
            $table->string('section')->nullable();
            $table->string('address')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $this->createIfMissing('candidate_certification', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('school')->nullable();
            $table->string('started_date')->nullable();
            $table->string('completed_date')->nullable();
            $table->string('degree')->nullable();
            $table->string('area')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $this->createIfMissing('candidate_experience', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('company')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('degree')->nullable();
            $table->string('started_date')->nullable();
            $table->string('completed_date')->nullable();
            $table->unsignedInteger('experience')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $this->createIfMissing('candidate_skill', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('job_title')->nullable();
            $table->string('work_location')->nullable();
            $table->string('company')->nullable();
            $table->string('full_time')->nullable();
            $table->unsignedInteger('salary')->nullable();
            $table->string('resume')->nullable();
            $table->string('skills')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $this->createIfMissing('zoom_meetings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('orgId')->nullable()->index();
            $table->unsignedBigInteger('uid')->nullable()->index();
            $table->text('host_url')->nullable();
            $table->text('candidate_url')->nullable();
            $table->string('topic')->nullable();
            $table->string('agenda')->nullable();
            $table->string('start_time')->nullable();
            $table->string('timezone')->nullable();
            $table->string('host_email')->nullable();
            $table->string('candidate_email')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $this->createIfMissing('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->nullable();
            $table->decimal('price', 10, 2);
        });

        $this->createIfMissing('charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->string('status')->nullable();
            $table->string('type')->nullable();
            $table->string('name')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // Intentionally empty: these tables can hold data from before this migration.
    }

    private function createIfMissing(string $name, Closure $columns): void
    {
        if (! Schema::hasTable($name)) {
            Schema::create($name, $columns);
        }
    }
};
