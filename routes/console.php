<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


\Illuminate\Support\Facades\Artisan::command(
    'court:owner {email}',
    function () {
        $email = $this->argument('email');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email không hợp lệ.');
            return 1;
        }

        if (\App\Models\User::where('email', $email)->exists()) {
            $this->error('Email đã tồn tại.');
            return 1;
        }

        $password = $this->secret('Nhập mật khẩu');

        if (strlen((string) $password) < 12) {
            $this->error('Mật khẩu cần tối thiểu 12 ký tự.');
            return 1;
        }

        if ($password !== $this->secret('Nhập lại mật khẩu')) {
            $this->error('Mật khẩu không khớp.');
            return 1;
        }

        $user = new \App\Models\User();

        $user->forceFill([
            'name' => 'Chủ sân',
            'email' => $email,
            'password' => \Illuminate\Support\Facades\Hash::make($password),
            'is_admin' => true
        ])->save();

        $this->info('Tạo tài khoản chủ sân thành công.');

        return 0;
    }
);

