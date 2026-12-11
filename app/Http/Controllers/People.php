<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeopleFilter;
use App\Models\User;
use App\Panel;
use App\Phone;

class People
{
    public function index(PeopleFilter $request)
    {
        $query = User::withCount(['adverts as live' => fn ($q) => $q->published()]);
        if ($request->filled('q')) {
            $s = trim($request->q);
            $query->where(function ($q) use ($s) {
                $q->whereRaw('lower(email)=?', [mb_strtolower($s)]);
                if (ctype_digit($s)) {
                    $q->orWhere('id', (int) $s);
                }
                if ($phone = Phone::normalize($s)) {
                    $q->orWhere('phone', $phone);
                }
            });
        }

        return view('people', ['rows' => $query->orderBy('live', $request->direction ?? 'desc')->orderBy('id')->paginate(20)->withQueryString()]);
    }

    public function show(User $user)
    {
        return view('person', ['person' => $user, 'counts' => Panel::counts($user->adverts()), 'rows' => $user->adverts()->latest()->paginate(20)->withQueryString()]);
    }
}
