<?php

use App\Http\Requests\CastVoteRequest;
use Illuminate\Support\Facades\Validator;
use App\Models\Election;
use App\Models\User;

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Mock a voter
$user = User::where('role', 'voter')->first();
auth()->login($user);

// Mock a request with nested arrays (multiple choices)
$data = [
    'candidates' => [
        'President' => 1,
        'College Representative' => [17, 18]
    ]
];

$election = Election::find(1);

// We need to manually run the validation logic from the request
$request = new CastVoteRequest();
$request->setRouteResolver(function() use ($election) {
    return new class($election) {
        public $election;
        public function __construct($e) { $this->election = $e; }
        public function parameter($name) { return $this->election; }
    };
});

$rules = $request->rules();
$validator = Validator::make($data, $rules);

if ($validator->passes()) {
    echo "SUCCESS: Validation passed for multiple candidates!\n";
} else {
    echo "FAILED: Validation failed.\n";
    print_r($validator->errors()->all());
}
