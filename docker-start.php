
<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

$app->make(
    Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$email = getenv('ADMIN_EMAIL');
$password = getenv('ADMIN_PASSWORD');

if ($email && $password) {
    $user = App\Models\User::firstOrNew([
        'email' => $email,
    ]);

    $user->name = 'Administrator';
    $user->password = $password;
    $user->is_admin = true;
    $user->save();

    echo "Admin account initialized successfully.\n";
}
