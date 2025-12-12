<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Создаем роли
        $adminRole = Role::create(['name' => 'admin']);
        $managerRole = Role::create(['name' => 'manager']);
        
        // Создаем разрешения
        Permission::create(['name' => 'view tickets']);
        Permission::create(['name' => 'edit tickets']);
        Permission::create(['name' => 'delete tickets']);
        Permission::create(['name' => 'change ticket status']);
        
        $adminRole->givePermissionTo(Permission::all());
        $managerRole->givePermissionTo(['view tickets', 'edit tickets', 'change ticket status']);
        
        // Создаем администратора
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');
        
        // Создаем менеджера
        $manager = User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
        ]);
        $manager->assignRole('manager');
        
        // Создаем тестовых клиентов и заявки
        Customer::factory()->count(10)->create()->each(function ($customer) {
            Ticket::factory()->count(rand(1, 3))->create([
                'customer_id' => $customer->id,
            ]);
        });
    }
}
