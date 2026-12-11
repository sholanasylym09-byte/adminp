<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function ($t) {
            $t->id();
            $t->string('name');
            $t->string('phone', 11)->unique();
            $t->string('email')->unique();
            $t->string('password');
            $t->string('role')->index();
            $t->timestamps();
        });
        Schema::create('categories', function ($t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('categories')->restrictOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->unsignedBigInteger('family')->storedAs('coalesce(parent_id,0)');
            $t->unique(['family', 'name']);
        });
        Schema::create('adverts', function ($t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('title');
            $t->text('body');
            $t->decimal('price', 10, 2)->index();
            $t->unsignedInteger('views')->index();
            $t->string('status');
            $t->dateTime('created_at')->index();
            $t->dateTime('published_at')->nullable();
            $t->index(['status', 'category_id', 'created_at']);
        });
        Schema::create('advert_photos', function ($t) {
            $t->id();
            $t->foreignId('advert_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->integer('position');
            $t->index(['advert_id', 'position']);
        });
        Schema::create('advert_services', function ($t) {
            $t->id();
            $t->foreignId('advert_id')->constrained()->cascadeOnDelete();
            $t->string('type');
            $t->dateTime('starts');
            $t->dateTime('ends');
            $t->decimal('price', 10, 2);
            $t->foreignId('moderator_id')->constrained('users')->restrictOnDelete();
            $t->dateTime('disabled')->nullable();
            $t->foreignId('disabled_by')->nullable()->constrained('users')->restrictOnDelete();
            $t->index(['advert_id', 'disabled', 'ends']);
        });
        Schema::create('advert_status_history', function ($t) {
            $t->id();
            $t->foreignId('advert_id')->constrained()->cascadeOnDelete();
            $t->foreignId('moderator_id')->constrained('users')->restrictOnDelete();
            $t->string('before');
            $t->string('after');
            $t->text('reason')->nullable();
            $t->dateTime('created_at');
        });
        Schema::create('export_logs', function ($t) {
            $t->id();
            $t->foreignId('moderator_id')->constrained('users')->restrictOnDelete();
            $t->json('filters');
            $t->integer('rows');
            $t->dateTime('created_at');
        });
    }

    public function down(): void
    {
        foreach (['export_logs', 'advert_status_history', 'advert_services', 'advert_photos', 'adverts', 'categories', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
