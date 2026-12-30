<?php
/**
 * FlowDS query builder — Eloquent-style chainable queries without
 * loading Laravel. Wraps the WHMCS Capsule (Illuminate) builder:
 * every call is delegated unchanged, chainable calls return $this,
 * terminal calls (first/get/count/...) return the Capsule result.
 * The generated SQL is exactly what the direct Capsule call made.
 */

namespace WHMCS\Module\Addon\Flowds\Database;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class QueryBuilder
{
    /** @var object Illuminate query builder from Capsule::table(). */
    private $query;

    public function __construct(string $table)
    {
        $this->query = \WHMCS\Database\Capsule::table($table);
    }

    /** Delegate to the Capsule builder, keeping the chain fluent. */
    public function __call($method, $arguments)
    {
        $result = $this->query->{$method}(...$arguments);
        return $result === $this->query ? $this : $result;
    }

    /** The underlying Capsule builder (escape hatch, same query). */
    public function toBase()
    {
        return $this->query;
    }
}
