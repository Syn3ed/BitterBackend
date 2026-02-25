<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       DB::table('follows')->delete();
       DB::table('posts')->delete();
       DB::table('users')->delete();

  
      $users = [
    [
        'name'     => 'Роман',
        'username' => 'Syne3d',
        'avatar'   => 'https://i.pravatar.cc/150',
    ],
    [
        'name'     => 'Артём',
        'username' => 'artem',
        'avatar'   => 'https://i.pravatar.cc/150?u=artem',
    ],
    [
        'name'     => 'Маша',
        'username' => 'masha_v',
        'avatar'   => 'https://i.pravatar.cc/150?u=masha_v',
    ],
    [
        'name'     => 'Дима',
        'username' => 'dimon1337',
        'avatar'   => 'https://i.pravatar.cc/150?u=dimon1337',
    ],
    [
        'name'     => 'Катя',
        'username' => 'kate_star',
        'avatar'   => 'https://i.pravatar.cc/150?u=kate_star',
    ],
    [
        'name'     => 'Иван',
        'username' => 'ivanov',
        'avatar'   => 'https://i.pravatar.cc/150?u=ivanov',
    ],
    [
        'name'     => 'Настя',
        'username' => 'nastya',
        'avatar'   => 'https://i.pravatar.cc/150?u=nastya',
    ],
];
        foreach ($users as $user) {
            DB::table('users')->insert([
                'name'       => $user['name'],
                'username'   => $user['username'],
                'avatar'     => $user['avatar'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userIds = DB::table('users')->pluck('id', 'username')->toArray();

        $posts = [
            ['user_id' => $userIds['artem'],     'content' => 'Всем привет! Как дела? ☀️'],
            ['user_id' => $userIds['masha_v'],   'content' => 'Сегодня такой вкусный кофе сделала 😍'],
            ['user_id' => $userIds['dimon1337'], 'content' => 'Кто играет в Valorant? Добавляйтесь в пати'],
            ['user_id' => $userIds['kate_star'], 'content' => 'Закат сегодня огонь 🔥📸'],
            ['user_id' => $userIds['ivanov'],    'content' => 'Работаю над новым проектом... устала уже 😅'],
            ['user_id' => $userIds['nastya'],    'content' => 'Купила новые кроссы! Что думаете? 👟'],
            ['user_id' => $userIds['artem'],     'content' => 'Сходил в горы на выходных, ноги до сих пор болят 🏔️'],
            ['user_id' => $userIds['masha_v'],   'content' => 'Смотрю сериал "Очень странные дела" в 5-й раз'],
        ];

        foreach ($posts as $post) {
            DB::table('posts')->insert([
                'user_id'    => $post['user_id'],
                'content'    => $post['content'],
                'created_at' => now()->subDays(rand(0, 30)),
                'updated_at' => now(),
            ]);
        }

        $follows = [

            ['follower_id' => $userIds['artem'], 'following_id' => $userIds['masha_v']],
            ['follower_id' => $userIds['artem'], 'following_id' => $userIds['kate_star']],
            ['follower_id' => $userIds['artem'], 'following_id' => $userIds['nastya']],

            ['follower_id' => $userIds['masha_v'], 'following_id' => $userIds['artem']],
            ['follower_id' => $userIds['masha_v'], 'following_id' => $userIds['dimon1337']],

            ['follower_id' => $userIds['dimon1337'], 'following_id' => $userIds['kate_star']],
            ['follower_id' => $userIds['dimon1337'], 'following_id' => $userIds['nastya']],

            ['follower_id' => $userIds['kate_star'], 'following_id' => $userIds['artem']],
            ['follower_id' => $userIds['kate_star'], 'following_id' => $userIds['masha_v']],
            ['follower_id' => $userIds['kate_star'], 'following_id' => $userIds['ivanov']],

            ['follower_id' => $userIds['nastya'], 'following_id' => $userIds['masha_v']],
            ['follower_id' => $userIds['nastya'], 'following_id' => $userIds['kate_star']],

            

        ];

        foreach ($follows as $follow) {
            DB::table('follows')->insert([
                'follower_id' => $follow['follower_id'],
                'following_id' => $follow['following_id']
            ]);
        }

        $this->command->info('Простой сидер выполнен:');
        $this->command->info('Пользователей: ' . count($users));
        $this->command->info('Постов: ' . count($posts));
        $this->command->info('Подписок: ' . count($follows));
    }
}