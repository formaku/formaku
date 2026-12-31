<?php

namespace Tests\Feature;

use Formaku\Cms\Models\Collection;
use Formaku\Cms\Models\Offer;
use Formaku\Cms\Models\OfferDecision;
use Formaku\Cms\Models\OfferVersion;
use Formaku\Cms\Models\Record;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Tests\TestCase;

class OfferModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_sent_content_is_read_back_byte_for_byte(): void
    {
        $content = '{"z":"Montaż – 1/2”","a":{"gross_cents":156600,"net":1.50},"b":  []}';
        $offer = $this->offer();
        $version = $this->version($offer, 1, $content);
        $offer->update(['current_version_id' => $version->id]);

        $saved = $offer->fresh()->currentVersion;
        $this->assertSame($content, $saved->content);
        $this->assertSame($saved->content_hash, hash('sha256', $saved->content));
        $this->assertSame(['items' => []], $offer->fresh()->draft);
        $this->assertSame(1, $offer->fresh()->version);
    }

    public function test_versions_and_decisions_cannot_be_changed_or_deleted(): void
    {
        $version = $this->version($this->offer(), 1);
        $decision = $this->decide($version, OfferDecision::ACCEPTED);

        $attempts = [
            fn () => $version->update(['content' => '{"changed":true}']),
            fn () => $version->delete(),
            fn () => $decision->update(['decision' => OfferDecision::REJECTED]),
            fn () => $decision->delete(),
        ];
        foreach ($attempts as $attempt) {
            try {
                $attempt();
                $this->fail('Expected the change to be refused.');
            } catch (LogicException) {
            }
        }

        $this->assertSame('{}', $version->fresh()->content);
        $this->assertSame(OfferDecision::ACCEPTED, $version->fresh()->decision->decision);
    }

    public function test_database_refuses_a_second_decision_and_a_repeated_version_number(): void
    {
        $offer = $this->offer();
        $version = $this->version($offer, 1);
        $this->decide($version, OfferDecision::ACCEPTED);

        $this->assertRefused(UniqueConstraintViolationException::class, fn () => $this->decide($version, OfferDecision::REJECTED));
        $this->assertRefused(UniqueConstraintViolationException::class, fn () => $this->version($offer, 1));
        $this->decide($this->version($offer, 2), OfferDecision::REJECTED);
        $this->assertDatabaseCount('formaku_offer_decisions', 2);
    }

    public function test_a_request_with_an_offer_cannot_be_deleted_from_the_database(): void
    {
        $offer = $this->offer();

        $this->assertRefused(QueryException::class, fn () => DB::table('formaku_records')->where('id', $offer->record_id)->delete());
        $this->assertModelExists($offer);
    }

    public function test_migration_only_adds_its_tables_and_can_be_repeated(): void
    {
        $tables = ['formaku_offers', 'formaku_offer_versions', 'formaku_offer_decisions'];
        // A separate database, because MySQL commits the surrounding test transaction on schema changes.
        config(['database.connections.offers_migration' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true]]);
        $default = config('database.default');
        DB::setDefaultConnection('offers_migration');
        try {
            Schema::create('formaku_records', fn ($table) => $table->id());
            $before = Schema::getColumns('formaku_records');
            $migration = require base_path('../../packages/cms/database/migrations/2026_12_30_120000_create_formaku_offers.php');
            foreach ([1, 2] as $run) {
                $migration->up();
                $this->assertEqualsCanonicalizing(['formaku_records', ...$tables], array_column(Schema::getTables(), 'name'));
                $this->assertSame($before, Schema::getColumns('formaku_records'));
                $migration->down();
                $this->assertSame(['formaku_records'], array_column(Schema::getTables(), 'name'));
            }
        } finally {
            DB::setDefaultConnection($default);
        }
    }

    private function assertRefused(string $exception, callable $write): void
    {
        try {
            // A savepoint keeps the PostgreSQL test transaction usable after the error.
            DB::transaction($write);
            $this->fail('Expected the database to refuse the write.');
        } catch (QueryException $error) {
            $this->assertInstanceOf($exception, $error);
        }
    }

    private function offer(): Offer
    {
        $collection = Collection::create(['key' => 'requests', 'name' => 'Requests', 'kind' => 'app', 'definition' => ['fields' => []]]);
        $record = Record::create(['collection_id' => $collection->id]);

        return Offer::create(['record_id' => $record->id, 'draft' => ['items' => []]]);
    }

    private function version(Offer $offer, int $number, string $content = '{}'): OfferVersion
    {
        return $offer->versions()->create(['number' => $number, 'content' => $content, 'content_hash' => hash('sha256', $content), 'sent_at' => now()]);
    }

    private function decide(OfferVersion $version, string $decision): OfferDecision
    {
        return $version->decision()->create(['decision' => $decision, 'user_id' => 1, 'decided_at' => now()]);
    }
}
