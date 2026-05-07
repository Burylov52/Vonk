<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Email;
use App\Models\User;

class EmailSeeder extends Seeder
{
    public function run()
    {
        $user1 = User::first();
        $user2 = User::skip(1)->first();

        if (!$user2) {
            $user2 = User::create([
                'name' => 'Анна',
                'email' => 'anna@mail.com',
                'password' => bcrypt('123456')
            ]);
        }

        $subjects = ['Привет!', 'Важная встреча', 'Отчёт', 'Проект', 'Идея', 'Поздравляю', 'Вопрос'];
        $bodies = ['Текст письма 1...', 'Текст письма 2...', 'Текст письма 3...'];

        for ($i = 0; $i < 100; $i++) {
            $sender = rand(0,1) ? $user1 : $user2;
            $recipient = ($sender->id === $user1->id) ? $user2->email : $user1->email;

            Email::create([
                'sender_id' => $sender->id,
                'recipient_email' => $recipient,
                'subject' => $subjects[array_rand($subjects)],
                'body' => $bodies[array_rand($bodies)],
                'is_read' => (bool)rand(0,1),
                'is_starred' => (bool)rand(0,1),
            ]);
        }
    }
}