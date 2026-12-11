<?php

namespace Database\seeders;

use App\Models\Category;
use App\Models\Promotion;
use App\Models\User;
use App\Role;
use App\Status;
use App\Tariff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['moderator', 'user', 'second'] as $i => $login) {
            User::factory()->create(['name' => ['Алия Садыкова', 'Арман Ким', 'Ирина Орлова'][$i], 'phone' => '7700000000'.($i + 1), 'email' => $login.'@geek.test', 'role' => $i === 1 ? Role::User : Role::Moderator]);
        }
        User::factory(99)->create();
        foreach (['LEGO', 'Настольные игры', 'Книги', 'Сувениры', 'Пустая категория', 'Только отклонённые', 'Аксессуары', 'Technic', 'City', 'Space', 'Аксессуары', 'Стратегии', 'Карточные', 'Семейные', 'Фэнтези', 'Комиксы', 'Манга', 'Фигурки', 'Значки', 'Плакаты'] as $i => $name) {
            Category::create(['name' => $name, 'parent_id' => $i < 6 ? null : ($i < 10 ? 1 : ($i < 14 ? 2 : ($i < 17 ? 3 : 4))), 'slug' => Str::slug($name).($i === 10 ? '-2' : '')]);
        }
        $rows = $photos = $history = [];
        for ($i = 1; $i <= 1000; $i++) {
            $status = $i <= 2 ? Status::Rejected : Status::cases()[$i % 3];
            $category = $i <= 2 ? 6 : 7 + $i % 14;
            $created = now()->subMinutes((1001 - $i) * 57);
            $rows[] = ['user_id' => $i % 100 + 3, 'category_id' => $category, 'title' => $i === 1000 ? 'Скидка 100% на набор_LEGO' : ['Космический шаттл', 'Замок рыцарей', 'Лунный вездеход', 'Город будущего', 'Звёздный экспресс'][$i % 5].' №'.$i, 'body' => $i === 1000 ? "Состояние: \"как новый\";\nкомплект полный, коробка есть" : 'Из личной коллекции. Все детали на месте.', 'price' => rand(10, 500) * 100, 'views' => rand(0, 9800), 'status' => $status->value, 'created_at' => $created, 'published_at' => $status === Status::Live ? $created->copy()->addMinutes(5) : null];
            if ($i !== 999) {
                foreach ([1, 2] as $pos) {
                    $photos[] = ['advert_id' => $i, 'path' => '/art/'.(($i + $pos) % 3).'.svg', 'position' => $pos];
                }
            }
            if ($status !== Status::Review) {
                $history[] = ['advert_id' => $i, 'moderator_id' => 1, 'before' => Status::Review->value, 'after' => $status->value, 'reason' => $status === Status::Rejected ? 'Неверное описание' : null, 'created_at' => $created->copy()->addMinutes(5)];
            }
        }
        foreach (['adverts' => $rows, 'advert_photos' => $photos, 'advert_status_history' => $history] as $table => $items) {
            foreach (array_chunk($items, 100) as $batch) {
                DB::table($table)->insert($batch);
            }
        }
        foreach ([1000, 994, 985, 970, 955, 940, 910] as $id) {
            foreach ([[0, -1, false], [0, 6, false], [1, -5, false], [2, -2, true]] as [$i,$offset,$off]) {
                $type = Tariff::cases()[$i];
                [,$days,$price] = $type->plan();
                Promotion::create(['advert_id' => $id, 'moderator_id' => 1, 'type' => $type, 'starts' => now()->addDays($offset), 'ends' => now()->addDays($offset + $days), 'price' => $price, 'disabled' => $off ? now() : null, 'disabled_by' => $off ? 1 : null]);
            }
        }
    }
}
