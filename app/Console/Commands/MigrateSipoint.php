<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\ViolationCategory;
use App\Models\ViolationRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class MigrateSipoint extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sipoint:migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data from old Sipoint CodeIgniter database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Comprehensive Sipoint Migration...');

        // 0. Ensure Spatie Roles exist
        $this->info('Configuring Spatie Roles...');
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $guruRole = Role::firstOrCreate(['name' => 'guru']);
        $gdsRole = Role::firstOrCreate(['name' => 'gds']);
        $bkRole = Role::firstOrCreate(['name' => 'guru-bk']);
        $waliRole = Role::firstOrCreate(['name' => 'wali-kelas']);
        $piketRole = Role::firstOrCreate(['name' => 'guru-piket']);

        // 1. Migrate Admin Accounts to Users
        $this->info('Migrating Admins to User accounts...');
        $oldAdmins = DB::connection('old_sipoint')->table('admin')->get();
        foreach ($oldAdmins as $old) {
            $username = strtolower(trim($old->username));
            $existingUser = User::where('username', $username)->first();
            if ($existingUser) {
                // If username already exists, make it unique by appending admin ID
                $username = $username . '_admin' . $old->id_admin;
            }

            $user = User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $old->nama_admin,
                    'email' => $username . '@sipoint.test',
                    'password' => Hash::make($old->password), // Preserve old passwords hashed for login
                ]
            );

            // Assign roles
            if ($username === 'admin') {
                $user->assignRole($superAdminRole);
            } else if ($old->level_akun === 'tim gds') {
                $user->assignRole($gdsRole);
            } else {
                $user->assignRole($adminRole);
            }
        }

        // 2. Migrate Teachers to Users & Teachers
        $this->info('Migrating Teachers & creating user credentials...');
        $oldTeachers = DB::connection('old_sipoint')->table('guru')->get();
        foreach ($oldTeachers as $old) {
            $username = strtolower(trim($old->username));
            
            // Deduplicate username
            $existingUser = User::where('username', $username)->first();
            if ($existingUser) {
                $username = $username . $old->id_guru;
            }

            // Create user login
            $user = User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $old->nama_guru,
                    'email' => $username . '@sipoint.test',
                    'password' => Hash::make($old->password), // Preserve old passwords hashed for login
                ]
            );
            $user->assignRole($guruRole);

            // If subject is Counseling/BK, assign guru-bk role
            if (strtoupper($old->mata_pelajaran) === 'BK') {
                $user->assignRole($bkRole);
            }

            // Create Teacher profile linked to User
            Teacher::updateOrCreate(
                ['id' => $old->id_guru],
                [
                    'user_id' => $user->id,
                    'name' => $old->nama_guru,
                    'nip' => empty($old->nip) ? null : $old->nip,
                    'email' => $username . '@sipoint.test',
                ]
            );
        }

        // 3. Migrate Classrooms
        $this->info('Migrating Classrooms...');
        $oldClassrooms = DB::connection('old_sipoint')->table('kelas')->get();
        foreach ($oldClassrooms as $old) {
            Classroom::updateOrCreate(
                ['id' => $old->id_kelas],
                [
                    'name' => $old->nama_kelas,
                    'teacher_id' => empty($old->id_wali_kelas) ? null : $old->id_wali_kelas,
                ]
            );

            // Assign Wali Kelas role to the teacher user
            if (!empty($old->id_wali_kelas)) {
                $teacher = Teacher::find($old->id_wali_kelas);
                if ($teacher && $teacher->user) {
                    $teacher->user->assignRole($waliRole);
                }
            }
        }

        // 4. Migrate Students
        $this->info('Migrating Students...');
        $oldStudents = DB::connection('old_sipoint')->table('siswa')->get();
        foreach ($oldStudents as $old) {
            $nis = empty($old->no_induk) ? null : trim($old->no_induk);
            if ($nis !== null) {
                $existingStudent = Student::where('nis', $nis)->first();
                if ($existingStudent) {
                    // Make duplicate NIS unique by appending student ID
                    $nis = $nis . '-' . $old->id_siswa;
                }
            }

            Student::updateOrCreate(
                ['id' => $old->id_siswa],
                [
                    'nis' => $nis,
                    'name' => $old->nama_siswa,
                    'classroom_id' => empty($old->id_kelas) ? null : $old->id_kelas,
                    'status' => 'active',
                    'total_points' => 0 // Re-calculated below
                ]
            );
        }

        // 5. Migrate Violation Categories (mapping jenis_pelanggaran)
        $this->info('Migrating Violation Categories with type mapping...');
        $oldViolations = DB::connection('old_sipoint')->table('pelanggaran')->get();

        // 1: SIKAP PERILAKU -> berat, 2: KERAJINAN -> sedang, 3: KERAPIAN -> ringan
        $typeMap = [
            1 => 'berat',
            2 => 'sedang',
            3 => 'ringan'
        ];

        foreach ($oldViolations as $old) {
            $type = $typeMap[$old->id_jenis_pelanggaran] ?? 'ringan';

            ViolationCategory::updateOrCreate(
                ['id' => $old->id_pelanggaran],
                [
                    'name' => $old->nama_pelanggaran,
                    'points' => $old->point_pelanggaran,
                    'type' => $type
                ]
            );
        }

        // 6. Migrate Violation Records
        $this->info('Migrating Violation Records & recalculating student points...');
        $oldRecords = DB::connection('old_sipoint')->table('pelanggaran_siswa')->get();
        
        // Grab first Super Admin ID as absolute fallback
        $fallbackAdmin = User::role('super-admin')->first();
        $fallbackAdminId = $fallbackAdmin ? $fallbackAdmin->id : 1;

        foreach ($oldRecords as $old) {
            // Find reporter dynamically
            $reporterId = $fallbackAdminId;
            if (!empty($old->id_pelapor)) {
                if ($old->level_pelapor === 'admin') {
                    $oldAdmin = DB::connection('old_sipoint')->table('admin')->where('id_admin', $old->id_pelapor)->first();
                    if ($oldAdmin) {
                        // Look up by original username or unique generated username
                        $adminUsername = strtolower(trim($oldAdmin->username));
                        $user = User::where('username', $adminUsername)
                                    ->orWhere('username', $adminUsername . '_admin' . $oldAdmin->id_admin)
                                    ->first();
                        if ($user) {
                            $reporterId = $user->id;
                        }
                    }
                } else if ($old->level_pelapor === 'guru') {
                    $oldGuru = DB::connection('old_sipoint')->table('guru')->where('id_guru', $old->id_pelapor)->first();
                    if ($oldGuru) {
                        $guruUsername = strtolower(trim($oldGuru->username));
                        $user = User::where('username', $guruUsername)
                                    ->orWhere('username', $guruUsername . $oldGuru->id_guru)
                                    ->first();
                        if ($user) {
                            $reporterId = $user->id;
                        }
                    }
                }
            }

            ViolationRecord::updateOrCreate(
                ['id' => $old->id_pelanggaran_siswa],
                [
                    'student_id' => $old->id_siswa,
                    'violation_category_id' => $old->id_pelanggaran,
                    'reporter_id' => $reporterId,
                    'incident_date' => date('Y-m-d', strtotime($old->tanggal_pelanggaran)),
                    'points' => $old->point,
                    'description' => 'Migrasi dari sistem lama',
                ]
            );

            // Increment student total points
            $student = Student::find($old->id_siswa);
            if ($student) {
                $student->increment('total_points', $old->point);
            }
        }

        $this->info('All database records migrated successfully and clean!');
    }
}