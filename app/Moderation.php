<?php

namespace App;

use App\Models\Advert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Moderation
{
    public static function change(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $a = Advert::lockForUpdate()->findOrFail($id);
            $next = Status::from($data['target']);
            $error = match (true) {
                $a->status->value !== $data['expected'] => 'Статус объявления уже изменён другим модератором',
                ! in_array($next, $a->status->next(), true) => 'Недопустимая смена статуса',
                $next === Status::Live && ! DB::table('advert_photos')->where('advert_id', $id)->exists() => 'Для публикации нужно фото',
                default => null
            };
            if ($error) {
                return response($error, 422);
            }
            DB::table('advert_status_history')->insert(['advert_id' => $id, 'moderator_id' => Auth::id(), 'before' => $a->status->value, 'after' => $next->value, 'reason' => $data['reason'] ?? null, 'created_at' => now()]);
            if ($next === Status::Live) {
                $a->published_at ??= now();
            } else {
                $a->promotions()->whereNull('disabled')->where('ends', '>', now())->update(['disabled' => now(), 'disabled_by' => Auth::id()]);
            }
            $a->update(['status' => $next]);

            return back()->with('ok', 'Статус изменён');
        });
    }
}
