<?php

use App\Models\User;
use Formaku\Cms\Models\Collection;
use Formaku\Cms\Models\Record;
use Formaku\Cms\Services\RecordService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/../apps/starter/vendor/autoload.php';
$app = require __DIR__.'/../apps/starter/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (! $app->environment('testing') || config('database.default') !== 'sqlite' || ! str_ends_with(config('database.connections.sqlite.database'), 'formaku-e2e.sqlite')) {
    throw new RuntimeException('Browser fixtures require APP_ENV=testing and a dedicated formaku-e2e.sqlite database.');
}
$user = User::firstOrNew(['email' => 'admin@formaku.test']);
$user->name = 'Formaku QA';
$user->password = Hash::make('Local-Test-Formaku-2026!');
$user->role = 'admin';
$user->email_verified_at = now();
$user->save();
$editor = User::firstOrNew(['email' => 'field-editor@formaku.test']);
$editor->name = 'Field Editor';
$editor->password = $user->password;
$editor->role = 'editor';
$editor->email_verified_at = now();
$editor->save();

Artisan::call('formaku:demo');

DB::transaction(function () use ($user) {
    $target = Collection::firstOrCreate(['key' => 'relation_targets'], [
        'name' => 'Relation targets',
        'kind' => 'data',
        'definition' => ['fields' => [['key' => 'name', 'label' => 'Nazwa', 'type' => 'text']]],
    ]);
    if (Record::where('collection_id', $target->id)->exists()) {
        return;
    }

    $records = app(RecordService::class);
    for ($index = 1; $index <= 26; $index++) {
        $records->save($target, null, ['name' => 'Target '.$index], 0, $user->id);
    }
});

DB::transaction(function () use ($user) {
    $queue = Collection::firstOrCreate(['key' => 'workflow_queue'], [
        'name' => 'Workflow queue',
        'kind' => 'data',
        'definition' => [
            'fields' => [['key' => 'name', 'label' => 'Nazwa', 'type' => 'text']],
            'states' => ['new', 'closed'],
            'transitions' => [['from' => 'new', 'to' => 'closed']],
        ],
    ]);
    if (Record::where('collection_id', $queue->id)->exists()) {
        return;
    }

    $records = app(RecordService::class);
    for ($index = 1; $index <= 26; $index++) {
        $records->save($queue, null, ['name' => 'Queue '.$index], 0, $user->id);
    }
    $closed = $records->save($queue, null, ['name' => 'Queue closed'], 0, $user->id);
    $records->transition($closed, $closed->version, 'closed', $user->id, null);
});

// The keyboard test of each browser project renames the record named after that project.
DB::transaction(function () use ($user) {
    $collection = Collection::firstOrCreate(['key' => 'keyboard_records'], [
        'name' => 'Shortcut records',
        'kind' => 'data',
        'definition' => ['fields' => [['key' => 'name', 'label' => 'Nazwa', 'type' => 'text']]],
    ]);
    if (Record::where('collection_id', $collection->id)->exists()) {
        return;
    }

    foreach (['chromium', 'firefox', 'webkit'] as $project) {
        app(RecordService::class)->save($collection, null, ['name' => 'Keyboard '.$project], 0, $user->id);
    }
});

// The row action test of each browser project changes the row named after that project.
if (! Schema::hasTable('qa_row_items')) {
    Schema::create('qa_row_items', function (Blueprint $table): void {
        $table->string('code')->primary();
        $table->string('status');
        $table->string('note')->nullable();
    });
}
foreach (['chromium', 'firefox', 'webkit'] as $code) {
    DB::table('qa_row_items')->updateOrInsert(['code' => $code], ['status' => 'open', 'note' => null]);
}
