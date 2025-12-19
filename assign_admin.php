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

if (!$user) {
    echo "User $email not found!\n";
    exit(1);
}

if (!$role) {
    echo "Admin role not found!\n";
    // Create it if missing? Better to warn first.
    echo "Creating admin role...\n";
    $role = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
}

if (!$user->roles->contains($role->id)) {
    $user->roles()->attach($role);
    echo "Attached 'admin' role to user $email.\n";
} else {
    echo "User $email already has 'admin' role.\n";
}
