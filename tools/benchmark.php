<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
use App\Export;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

auth()->loginUsingId(1);
echo DB::table('adverts')->count()." records\n";
$t = microtime(true);
$stream = Export::download(['sort' => 'price']);
ob_start(fn ($chunk) => '', 8192);
$stream->sendContent();
ob_end_clean();
echo DB::table('export_logs')->latest('id')->first()->rows.' exported in '.round(microtime(true) - $t, 2).' sec, peak '.memory_get_peak_usage(true)."\n";
