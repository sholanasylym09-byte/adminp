<?php

namespace App\Http\Controllers;

use App\Export;
use App\Http\Requests\Filters;
use App\Http\Requests\Purchase;
use App\Http\Requests\Transition;
use App\Listing;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\User;
use App\Moderation;
use App\Panel;
use App\Subscriptions;
use App\Tariff;
use Illuminate\Support\Facades\DB;

class Adverts
{
    public function index(Filters $request)
    {
        return view('adverts', ['rows' => Listing::query($request->validated())->paginate(20)->withQueryString(), 'categories' => Category::leftJoin('categories as p', 'p.id', 'categories.parent_id')->select('categories.id', 'categories.name as category', 'p.name as parent')->orderBy('category')->get()]);
    }

    public function export(Filters $request)
    {
        return Export::download($request->validated());
    }

    public function show($id)
    {
        $item = Listing::query()->without('promotions')->findOrFail($id);
        $person = (new User)->forceFill(['id' => $item->user_id, 'name' => $item->author, 'email' => $item->email, 'phone' => $item->phone, 'role' => $item->author_role, 'created_at' => $item->registered]);
        $counts = Panel::counts($person->adverts());
        $photos = DB::table('advert_photos')->where('advert_id', $id)->orderBy('position')->get();
        $history = DB::table('advert_status_history as h')->join('users as u', 'u.id', 'h.moderator_id')->select('h.*', 'u.name')->where('advert_id', $id)->latest('h.id')->simplePaginate(20, ['*'], 'history')->withQueryString();
        $services = Promotion::join('users as u', 'u.id', 'moderator_id')->select('advert_services.*', 'u.name')->where('advert_id', $id)->latest('starts')->simplePaginate(20, ['*'], 'services')->withQueryString();

        return view('detail', compact('item', 'person', 'counts', 'photos', 'history', 'services'));
    }

    public function change(Transition $request, $id)
    {
        return Moderation::change($id, $request->validated());
    }

    public function service(Purchase $request, $id, ?int $cancel = null)
    {
        return Subscriptions::apply($id, Tariff::from($request->input('type')), $cancel);
    }
}
