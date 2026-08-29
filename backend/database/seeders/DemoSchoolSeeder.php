<?php

namespace Database\Seeders;

use App\Enums\Role as RoleEnum;
use App\Models\AcademicYear;
use App\Models\GradingRule;
use App\Models\GradingScheme;
use App\Models\Guardian;
use App\Models\PaymentService;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Term;
use App\Models\User;
use App\Support\Tenancy\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Development-only demo tenant. Never run in production (guards below).
 */
class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command->warn('DemoSchoolSeeder skipped in production.');

            return;
        }

        $tenant = app(TenantContext::class);

        $school = School::firstOrCreate(
            ['code' => 'DEMO'],
            [
                'name' => 'Demo Secondary School',
                'email' => 'admin@demo.test',
                'phone' => '0700000000',
                'region' => 'Dar es Salaam',
                'status' => 'active',
            ],
        );

        $tenant->set($school->id);

        $admin = User::firstOrCreate(
            ['school_id' => $school->id, 'phone' => '0700000001'],
            ['name' => 'Demo School Admin', 'email' => 'schooladmin@demo.test', 'password' => Hash::make('password'), 'status' => 'active'],
        );
        $admin->syncRoles([RoleEnum::SchoolAdmin->value]);

        $scheme = GradingScheme::firstOrCreate(
            ['school_id' => $school->id, 'name' => 'Ordinary Secondary (sample)'],
            ['description' => 'Example only — configure per school policy.', 'status' => 'active'],
        );
        if ($scheme->rules()->count() === 0) {
            foreach ([
                ['A', 75, 100, 1, 'Excellent'],
                ['B', 65, 74, 2, 'Very Good'],
                ['C', 45, 64, 3, 'Good'],
                ['D', 30, 44, 4, 'Pass'],
                ['F', 0, 29, 5, 'Fail'],
            ] as [$g, $min, $max, $pts, $remark]) {
                GradingRule::create([
                    'grading_scheme_id' => $scheme->id,
                    'grade' => $g, 'min_mark' => $min, 'max_mark' => $max, 'points' => $pts, 'remark' => $remark,
                ]);
            }
        }

        $year = AcademicYear::firstOrCreate(
            ['school_id' => $school->id, 'name' => '2026'],
            ['start_date' => '2026-01-06', 'end_date' => '2026-12-04', 'status' => 'active'],
        );
        $term = Term::firstOrCreate(
            ['academic_year_id' => $year->id, 'name' => 'Term 1'],
            ['school_id' => $school->id, 'start_date' => '2026-01-06', 'end_date' => '2026-04-10', 'status' => 'active'],
        );

        $class = SchoolClass::firstOrCreate(['school_id' => $school->id, 'name' => 'Form 1'], ['level' => 'O-Level']);
        $section = Section::firstOrCreate(['class_id' => $class->id, 'name' => 'A'], ['school_id' => $school->id, 'capacity' => 40]);

        $subjects = collect(['MATH' => 'Mathematics', 'ENG' => 'English', 'KIS' => 'Kiswahili', 'BIO' => 'Biology'])
            ->map(fn ($name, $code) => Subject::firstOrCreate(
                ['school_id' => $school->id, 'code' => $code],
                ['name' => $name],
            ));

        $teacherUser = User::firstOrCreate(
            ['school_id' => $school->id, 'phone' => '0700000002'],
            ['name' => 'Asha Mwalimu', 'email' => 'teacher@demo.test', 'password' => Hash::make('password'), 'status' => 'active'],
        );
        $teacherUser->syncRoles([RoleEnum::Teacher->value]);
        $teacher = Teacher::firstOrCreate(
            ['school_id' => $school->id, 'user_id' => $teacherUser->id],
            ['first_name' => 'Asha', 'last_name' => 'Mwalimu', 'phone' => '0700000002', 'employee_number' => 'T-001'],
        );

        $parentUser = User::firstOrCreate(
            ['school_id' => $school->id, 'phone' => '0700000003'],
            ['name' => 'Juma Mzazi', 'password' => Hash::make('password'), 'status' => 'active'],
        );
        $parentUser->syncRoles([RoleEnum::Parent->value]);
        $guardian = Guardian::firstOrCreate(
            ['school_id' => $school->id, 'user_id' => $parentUser->id],
            ['first_name' => 'Juma', 'last_name' => 'Mzazi', 'phone' => '0700000003'],
        );

        foreach (['DEMO/001' => 'Neema Juma', 'DEMO/002' => 'Baraka Juma'] as $adm => $name) {
            [$first, $last] = explode(' ', $name);
            $student = Student::firstOrCreate(
                ['school_id' => $school->id, 'admission_number' => $adm],
                [
                    'first_name' => $first, 'last_name' => $last, 'gender' => 'female',
                    'current_class_id' => $class->id, 'current_section_id' => $section->id,
                ],
            );
            StudentEnrollment::firstOrCreate(
                ['student_id' => $student->id, 'academic_year_id' => $year->id],
                ['school_id' => $school->id, 'class_id' => $class->id, 'section_id' => $section->id, 'status' => 'active'],
            );
            $guardian->students()->syncWithoutDetaching([$student->id => ['relationship' => 'father', 'is_primary' => true]]);
        }

        foreach ([
            ['RESULT_VIEW', 'Basic Result View', 0, false],
            ['RESULT_DETAILED', 'Detailed Result', 1000, true],
            ['SMS_RESULT', 'SMS Result Delivery', 500, true],
            ['RESULT_PDF', 'Result PDF Report', 1500, true],
        ] as [$code, $name, $price, $paid]) {
            PaymentService::firstOrCreate(
                ['school_id' => $school->id, 'code' => $code],
                ['name' => $name, 'price' => $price, 'currency' => 'TZS', 'payment_required' => $paid, 'status' => 'enabled'],
            );
        }

        $tenant->clear();

        $this->command->info('Demo school ready. Login: 0700000001 / 0700000002 / 0700000003, password "password".');
    }
}
