<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Profile;
use App\Models\Tag;
use App\Models\User;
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
        $users = User::factory(3)->create();

        foreach ($users as $user) {
            Profile::create([
                'user_id' => $user->id,
                'bio' => 'Bio singkat untuk ' . $user->name,
            ]);
        }

        $tags = collect(['Laravel', 'PHP', 'Tutorial', 'Catatan'])->map(function (string $name) {
            return Tag::create(['nama' => $name]);
        });

        $posts = collect([
            [
                'title' => 'Belajar Laravel Dasar',
                'content' => 'Tulisan ini membahas dasar-dasar Laravel untuk membuat aplikasi blog sederhana.',
            ],
            [
                'title' => 'Mengenal Relasi Model',
                'content' => 'Relasi model membantu menghubungkan data user, post, profile, dan tag.',
            ],
            [
                'title' => 'Membuat CRUD Blog',
                'content' => 'CRUD digunakan untuk menambah, membaca, mengubah, dan menghapus data blog.',
            ],
        ])->map(function (array $data, int $index) use ($users) {
            return Post::create([
                'user_id' => $users[$index % $users->count()]->id,
                'title' => $data['title'],
                'content' => $data['content'],
            ]);
        });

        $posts[0]->tags()->attach([$tags[0]->id, $tags[2]->id]);
        $posts[1]->tags()->attach([$tags[0]->id, $tags[1]->id]);
        $posts[2]->tags()->attach([$tags[2]->id, $tags[3]->id]);
    }
}
