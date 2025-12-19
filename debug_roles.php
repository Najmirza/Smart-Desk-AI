<?php

use App\Models\User;
use App\Models\Role;

// Load the Laravel application
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

// Manually boot the application to use Eloquent
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'admin@smartdesk.ai';
$user = User::where('email', $email)->first();

echo "User: " . ($user ? $user->email : 'Not Found') . "\n";

if ($user) {
    echo "Roles count: " . $user->roles()->count() . "\n";
    foreach ($user->roles as $role) {
        echo "- Role: " . $role->name . " (slug: " . $role->slug . ")\n";
    }

    echo "hasRole('admin'): " . ($user->hasRole('admin') ? 'YES' : 'NO') . "\n";
    echo "hasRole(['admin']): " . ($user->hasRole(['admin']) ? 'YES' : 'NO') . "\n";
} else {
    echo "User not found, listing all users:\n";
    foreach (User::all() as $u) {
        echo "- " . $u->email . " (" . $u->roles->pluck('slug')->implode(', ') . ")\n";
    }
}
