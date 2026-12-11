<?php

namespace Tests\Feature;

use App\Models\Advert;
use App\Models\Promotion;
use App\Models\User;
use App\Role;
use App\Status;
use App\Tariff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function admin()
    {
        return $this->actingAs(User::findOrFail(1));
    }

    public function change($id, $before, $after)
    {
        return $this->admin()->post("/adverts/$id/status", ['expected' => $before->value, 'target' => $after->value, 'reason' => 'Неверная категория']);
    }

    public function test_phones(): void
    {
        foreach (['+7 (700) 000-00-01', '8 700 000 00 01', '87000000001', '7000000001', ' MODERATOR@GEEK.TEST '] as $login) {
            $this->post('/login', compact('login') + ['password' => 'Geek#2026'])->assertRedirect('/');
            $this->assertAuthenticated();
            $this->post('/logout');
        }
    }

    public function test_generic_error(): void
    {
        foreach ([['user', 'Geek#2026'], ['moderator', 'wrong']] as [$name,$password]) {
            $this->post('/login', ['login' => $name.'@geek.test', 'password' => $password])->assertSessionHasErrors(['login' => 'Неверный логин или пароль']);
        }$this->assertGuest();
    }

    public function test_lockout(): void
    {
        $login = '7000000001';
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', compact('login') + ['password' => 'bad']);
        }$this->post('/login', ['login' => '87000000001', 'password' => 'Geek#2026'])->assertSessionHasErrors();
        $this->assertGuest();
        $this->travel(11)->minutes();
        $this->post('/login', compact('login') + ['password' => 'Geek#2026'])->assertRedirect('/');
    }

    public function test_forbidden(): void
    {
        $this->change(1, Status::Rejected, Status::Live)->assertStatus(422);
        $this->assertSame(Status::Rejected, Advert::find(1)->status);
    }

    public function test_stale(): void
    {
        $this->change(1000, Status::Review, Status::Rejected)->assertStatus(422)->assertSee('другим модератором');
    }

    public function test_photo(): void
    {
        $this->change(999, Status::Review, Status::Live)->assertStatus(422);
    }

    public function test_publish(): void
    {
        $this->change(6, Status::Review, Status::Live)->assertRedirect();
        $this->assertNotNull(Advert::find(6)->published_at);
        $this->assertDatabaseHas('advert_status_history', ['advert_id' => 6]);
    }

    public function test_decline(): void
    {
        $this->change(1000, Status::Live, Status::Rejected)->assertRedirect();
        $this->assertSame(0, Promotion::whereAdvertId(1000)->whereNull('disabled')->where('ends', '>', now())->count());
    }

    public function test_extend(): void
    {
        $end = Promotion::whereAdvertId(1000)->whereType(Tariff::Color)->max('ends');
        $this->admin()->post('/adverts/1000/service', ['type' => Tariff::Color->value])->assertRedirect();
        $this->assertEquals($end, Promotion::latest('id')->first()->starts->toDateTimeString());
    }

    public function test_categories(): void
    {
        foreach ([1, 6] as $id) {
            $this->admin()->delete('/categories/'.$id)->assertSessionHasErrors();
        }$this->delete('/categories/5');
        $this->assertDatabaseMissing('categories', ['id' => 5]);
    }

    public function test_tree(): void
    {
        $this->admin()->post('/categories', ['name' => 'Куб', 'parent_id' => 7])->assertSessionHasErrors();
        $this->post('/categories', ['name' => 'Куб', 'parent_id' => 1])->assertSessionDoesntHaveErrors();
        $this->assertDatabaseHas('categories', ['slug' => 'kub']);
    }

    public function test_strict_id(): void
    {
        $this->admin()->get('/users?q=5abc')->assertOk()->assertSee('Ничего не найдено');
    }

    public function test_literal(): void
    {
        $this->admin()->get('/adverts?q=100%25')->assertOk()->assertViewHas('rows', fn ($r) => $r->total() === 1 && $r->first()->id === 1000);
    }

    public function test_csv(): void
    {
        $csv = $this->admin()->get('/adverts/export?q=100%25')->assertOk()->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString("\"Состояние: \"\"как новый\"\";\nкомплект полный, коробка есть\"", $csv);
        $this->assertDatabaseHas('export_logs', ['rows' => 1]);
    }

    public function test_budget(): void
    {
        $this->admin();
        foreach (['/adverts?paid=1', '/adverts', '/categories', '/users', '/users/5', '/adverts/1000'] as $url) {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get($url)->assertOk();
            $this->assertLessThanOrEqual(8, count(DB::getQueryLog()), $url);
        }
    }

    public function test_screens(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->admin();
        foreach (['/', '/adverts/1000', '/adverts/999'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_revoked(): void
    {
        $this->admin();
        auth()->user()->forceFill(['role' => Role::User])->save();
        $this->get('/')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_export_order_across_chunks(): void
    {
        $csv = $this->admin()->get('/adverts/export?sort=price&direction=asc')->streamedContent();
        $file = fopen('php://memory', 'w+');
        fwrite($file, $csv);
        rewind($file);
        fgetcsv($file, 0, ';', '"', '');
        $ids = [];
        while ($row = fgetcsv($file, 0, ';', '"', '')) {
            $ids[] = (int) $row[0];
        }
        $this->assertSame(Advert::orderBy('price')->orderBy('id')->pluck('id')->all(), $ids);
    }

    public function test_page_size(): void
    {
        $this->admin()->post('/categories', ['name' => 'Новая группа'])->assertSessionDoesntHaveErrors();
        $this->get('/categories')->assertViewHas('tree', fn ($tree) => $tree->count() === 20 && $tree->total() === 21);
    }

    public function test_bad_filters(): void
    {
        $this->admin()->get('/adverts?status=foo&price_from=abc')->assertRedirect('/adverts')->assertSessionHasErrors();
    }

    public function test_cancel_queue(): void
    {
        $id = Promotion::active()->whereAdvertId(1000)->firstOrFail()->id;
        $this->admin()->post("/adverts/1000/service/$id", ['type' => Tariff::Color->value])->assertRedirect();
        $this->assertSame(2, Promotion::whereAdvertId(1000)->whereType(Tariff::Color)->whereDisabledBy(1)->count());
    }
}
