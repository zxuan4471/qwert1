<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition(): array
    {
        return [
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role'     => 'admin',
        ];
    }

    public function dataAdmin1()
    {
        return $this->state([
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role'     => 'admin',
        ]);
    }

    public function dataAdmin2()
    {
        return $this->state([
            'username' => 'guru',
            'password' => Hash::make('guru'),
            'role'     => 'guru',
        ]);
    }
}
