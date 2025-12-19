<?php

use App\Models\User;
use App\Models\Role;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'admin@smartdesk.ai';
$user = User::where('email', $email)->first();
$role = Role::where('slug', 'admin')->first();

if (!$user || !$role) {
    echo "User or Admin Role not found!\n";
    exit(1);
}

// Assign role
if (!$user->hasRole('admin')) {
    $user->roles()->attach($role);
    echo "SUCCESS: Assigned 'admin' role to {$user->email}\n";
} else {
    echo "User already has admin role.\n";
}
