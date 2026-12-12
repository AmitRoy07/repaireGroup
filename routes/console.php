<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('repair:admin', function () {
    $name = $this->ask('Administrator name');
    $email = $this->ask('Email address');
    $password = $this->secret('Password (at least 14 characters)');
    $confirmation = $this->secret('Confirm password');
    $validator = validator(compact('name', 'email', 'password', 'confirmation'), [
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:14|max:72|same:confirmation',
    ]);
    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }
    $user = new User(compact('name', 'email', 'password'));
    $user->is_admin = true;
    $user->saveOrFail();
    $this->info('Administrator created. Sign in at /admin/login.');

    return 0;
})->purpose('Create a new Repair Group administrator using private prompts');
