<?php

namespace Database\Seeders;

use App\Models\Connection;
use App\Models\Message;
use App\Models\User;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'admin',
        ]);
        User::factory(10)->create();

        Connection::factory(5)->create();
        /*DB::table('users')->insert([
            [
                'username' => 'user1'
            ],
            [
                'username' => 'user2'
            ]
        ]);*/

        DB::table('chat_groups')->insert([
            [
                'name' => 'Group 1',
                'description' => 'First chat group',
                'created_by' => 1,
            ],
            [
                'name' => 'Group 2',
                'description' => 'Second chat group',
                'created_by' => 2,
            ]
        ]);
        DB::table('chat_group_users')->insert([
            [
                'chat_group_id' => 1,
                'user_id' => 1,
            ],
            [
                'chat_group_id' => 1,
                'user_id' => 2,
            ],
            [
                'chat_group_id' => 2,
                'user_id' => 2,
            ],
            [
                'chat_group_id' => 2,
                'user_id' => 3,
            ]
        ]);

        Message::factory()->create([
            "chat_group_id" => 1,
            "sender_id" => 1
        ]);
        Message::factory()->create([
            "chat_group_id" => 1,
            "sender_id" => 2
        ]);
        Message::factory()->create([
            "chat_group_id" => 2,
            "sender_id" => 2
        ]);
        Message::factory()->create([
            "chat_group_id" => 2,
            "sender_id" => 3
        ]);
    }
}

  