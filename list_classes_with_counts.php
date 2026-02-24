<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Classroom;

$classes = Classroom::withCount('students')->orderBy('name')->get();
foreach ($classes as $class) {
    if (str_contains($class->name, 'DPIB 1')) {
        echo $class->id . ": " . $class->name . " (" . $class->students_count . " students)\n";
    }
}
