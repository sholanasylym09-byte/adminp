<?php

namespace App;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Export
{
    public static function download(array $filters)
    {
        $user = Auth::id();

        return response()->streamDownload(function () use ($filters, $user) {
            DB::disableQueryLog();
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            $line = fn ($values) => fputcsv($out, $values, ';', '"', '', "\r\n");
            $line(['ID', 'Заголовок', 'Категория', 'Цена', 'Статус', 'Телефон', 'Email', 'Текст', 'Дата размещения', 'Услуги']);
            $count = 0;
            // Номер строки сохраняет выбранную сортировку при обходе по ключу.
            $pk = DB::getDriverName() === 'mysql' ? 'bigint auto_increment primary key' : 'integer primary key';
            DB::statement("create temporary table export_order (seq $pk, advert_id bigint)");
            try {
                DB::table('export_order')->insertUsing(['advert_id'], Listing::query($filters)->select('adverts.id')->toBase());
                Listing::query()->reorder()->join('export_order', 'advert_id', 'adverts.id')->addSelect('export_order.seq')
                    ->chunkById(400, function ($items) use (&$count, $line) {
                        foreach ($items as $item) {
                            $line([$item->id, $item->title, Panel::path($item), $item->price, $item->status->value, (new User)->forceFill(['phone' => $item->phone])->formatted, $item->email, $item->body, Panel::date($item->published_at), $item->promotions->map(fn ($p) => $p->type->value)->implode(' ')]);
                            $count++;
                        }
                    }, 'export_order.seq', 'seq');
                DB::table('export_logs')->insert(['moderator_id' => $user, 'filters' => json_encode((object) $filters), 'rows' => $count, 'created_at' => now()]);
            } finally {
                DB::statement('drop table export_order');
                fclose($out);
            }
        }, 'export_adverts_'.now(Panel::ZONE)->format('Y-m-d_H-i').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
