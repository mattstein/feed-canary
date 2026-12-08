<?php

use App\Models\ConnectionFailure;
use App\Models\Feed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Runs the callback and returns the SQL of every query it made.
 *
 * @return array<int, string>
 */
function queriesDuring(Closure $callback): array
{
    $queries = [];
    DB::listen(function ($query) use (&$queries) {
        $queries[] = $query->sql;
    });

    $callback();

    return $queries;
}

/**
 * A latest-check lookup: the newest check for one feed.
 *
 * @param  array<int, string>  $queries
 */
function latestCheckLookups(array $queries): int
{
    return count(array_filter($queries, fn (string $sql) => preg_match(
        '/^select \* from "checks" where "checks"\."feed_id" = \? and "checks"\."feed_id" is not null order by "created_at" desc limit 1$/',
        $sql,
    ) === 1));
}

it('indexes checks and connection failures for newest-first lookups', function () {
    expect(Schema::hasIndex('checks', ['created_at']))->toBeTrue()
        ->and(Schema::hasIndex('checks', ['feed_id', 'created_at']))->toBeTrue()
        ->and(Schema::hasIndex('connection_failures', ['feed_id', 'created_at']))->toBeTrue();
});

it('looks up the latest check once when rendering the feed page', function () {
    $feed = Feed::factory()->create(['confirmed' => true, 'status' => 'healthy']);
    makePastCheck($feed, ['is_valid' => true, 'status' => '200']);

    $queries = queriesDuring(fn () => $this->get('/feed/'.$feed->id)->assertOk());

    expect(latestCheckLookups($queries))->toBe(1);
});

it('does not reload the feed for each connection failure in the history', function () {
    $feed = Feed::factory()->create(['confirmed' => true, 'status' => 'failing']);
    makePastCheck($feed, ['is_valid' => true, 'status' => '200', 'created_at' => now()->subHour()]);

    foreach (range(1, 5) as $minutes) {
        ConnectionFailure::factory()->for($feed)->create(['created_at' => now()->subMinutes($minutes)]);
    }

    $queries = queriesDuring(fn () => $this->get('/feed/'.$feed->id)->assertOk());

    $feedLookups = array_filter($queries, fn (string $sql) => str_starts_with($sql, 'select * from "feeds" where "feeds"."id" = ?'));

    expect($feedLookups)->toBeEmpty();
});
