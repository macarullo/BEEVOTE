<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$election = App\Models\Election::where('status', 'active')->with('candidates')->first();
if ($election) {
    $positions = $election->candidates->pluck('position')->unique()->values()->toArray();
    echo "Active Election: " . $election->title . " (ID: " . $election->id . ")\n";
    echo "Positions: " . implode(", ", $positions) . "\n";
} else {
    echo "No active election found.";
}
