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
use Illuminate\Support\Facades\Schema;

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
        $this->info('Starting Sipoint Migration...');

        // 1. Migrate Classrooms
        $this->info('Migrating Classrooms...');
        $oldClassrooms = DB::connection('old_sipoint')->table('kelas')->get();
        foreach ($oldClassrooms as $old) {
            Classroom::updateOrCreate(
                ['id' => $old->id_kelas],
                ['name' => $old->nama_kelas]
            );
        }

        // 2. Migrate Teachers
        $this->info('Migrating Teachers...');
        $oldTeachers = DB::connection('old_sipoint')->table('guru')->get();
        foreach ($oldTeachers as $old) {
            Teacher::updateOrCreate(
                ['id' => $old->id_guru],
                [
                    'name' => $old->nama_guru,
                    'nip' => empty($old->nip) ? null : $old->nip
                ]
            );
        }

        // 3. Migrate Students
        $this->info('Migrating Students...');
        $oldStudents = DB::connection('old_sipoint')->table('siswa')->get();
        foreach ($oldStudents as $old) {
            Student::updateOrCreate(
                ['id' => $old->id_siswa],
                [
                    'nis' => empty($old->no_induk) ? null : $old->no_induk,
                    'name' => $old->nama_siswa,
                    'classroom_id' => empty($old->id_kelas) ? null : $old->id_kelas,
                    'status' => 'active',
                    'total_points' => 0 // Will be recalculated or updated if needed
                ]
            );
        }

        // 4. Migrate Violation Categories
        $this->info('Migrating Violation Categories...');
        $oldViolations = DB::connection('old_sipoint')->table('pelanggaran')
            ->join('jenis_pelanggaran', 'pelanggaran.id_jenis_pelanggaran', '=', 'jenis_pelanggaran.id_jenis_pelanggaran')
            ->select('pelanggaran.*', 'jenis_pelanggaran.nama_jenis_pelanggaran')
            ->get();
        foreach ($oldViolations as $old) {
            ViolationCategory::updateOrCreate(
                ['id' => $old->id_pelanggaran],
                [
                    'name' => $old->nama_pelanggaran,
                    'points' => $old->point_pelanggaran,
                    'type' => strtolower($old->nama_jenis_pelanggaran)
                ]
            );
        }


        // 6. Migrate Violation Records
        $this->info('Migrating Violation Records...');
        $oldRecords = DB::connection('old_sipoint')->table('pelanggaran_siswa')->get();
        foreach ($oldRecords as $old) {
            ViolationRecord::updateOrCreate(
                ['id' => $old->id_pelanggaran_siswa],
                [
                    'student_id' => $old->id_siswa,
                    'violation_category_id' => $old->id_pelanggaran,
                    'reporter_id' => 1, // Defaulting to first admin if unknown
                    'incident_date' => $old->tanggal,
                    'points' => $old->point,
                    'description' => $old->catatan,
                ]
            );

            // Increment student total points if not already accounted for
            $student = Student::find($old->id_siswa);
            if ($student) {
                $student->increment('total_points', $old->point);
            }
        }

        $this->info('Migration completed successfully!');
    }

    private function mapStatus($oldStatus)
    {
        $map = [
            'aktif' => 'active',
            'lulus' => 'graduated',
            'pindah' => 'moved',
            'drop out' => 'dropped_out',
        ];
        return $map[strtolower($oldStatus)] ?? 'active';
    }
}