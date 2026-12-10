<?php

namespace Database\Seeders;

use App\Models\PortfolioContent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use InvalidArgumentException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => trim((string) config('seeding.account_1_name')),
                'email' => Str::lower(trim((string) config('seeding.account_1_email'))),
                'password' => (string) config('seeding.account_1_password'),
            ],
            [
                'name' => trim((string) config('seeding.account_2_name')),
                'email' => Str::lower(trim((string) config('seeding.account_2_email'))),
                'password' => (string) config('seeding.account_2_password'),
            ],
        ];

        foreach ($accounts as $account) {
            if ($account['name'] === '' || $account['email'] === '' || $account['password'] === '') {
                throw new InvalidArgumentException('Set all SEED_ACCOUNT_1_* and SEED_ACCOUNT_2_* values before running db:seed.');
            }

            if (! filter_var($account['email'], FILTER_VALIDATE_EMAIL) || ! Str::endsWith($account['email'], '@gmail.com')) {
                throw new InvalidArgumentException('Seed account emails must be valid @gmail.com addresses.');
            }
        }

        if ($accounts[0]['email'] === $accounts[1]['email']) {
            throw new InvalidArgumentException('Admin and user seed emails must be different.');
        }

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                ],
            );
        }

        foreach (['profile', 'education', 'experience', 'projects'] as $key) {
            PortfolioContent::query()->firstOrCreate(
                ['key' => $key],
                ['value' => config("portfolio.{$key}")],
            );
        }
    }
}
