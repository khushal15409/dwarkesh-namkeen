<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** Creates an admin, or resets the password of an existing one with the same email. */
class CreateAdmin extends Command
{
    protected $signature = 'admin:create {--name=} {--email=}';

    protected $description = 'Create an admin panel login (or reset its password)';

    public function handle(): int
    {
        $data = [
            'name' => $this->option('name') ?: $this->ask('Name'),
            'email' => $this->option('email') ?: $this->ask('Email'),
            'password' => $this->secret('Password (min 10 characters)'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'password' => ['required', 'string', 'min:10'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $data['email'] = strtolower($data['email']);
        $admin = Admin::query()->updateOrCreate(['email' => $data['email']], $data);

        $this->info(($admin->wasRecentlyCreated ? 'Created' : 'Updated').' admin '.$admin->email);

        return self::SUCCESS;
    }
}
