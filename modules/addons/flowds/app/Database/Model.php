<?php
/**
 * FlowDS base model — Eloquent-style models without Laravel.
 *
 * Each model names its table, fillable/guarded attributes and
 * relations; queries run through the model, e.g.
 * Queue::where('status', 'pending')->orderBy('id')->first(),
 * Queue::create([...]), $model->update([...]), $model->delete().
 * Underneath is the WHMCS Capsule builder, so SQL and results are
 * exactly the same as the direct Capsule calls used before.
 */

namespace WHMCS\Module\Addon\Flowds\Database;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

abstract class Model
{
    /** @var string Database table name. */
    protected $table = '';

    /** @var string Primary key column. */
    protected $primaryKey = 'id';

    /** @var array Mass-assignable attributes (empty = none guarded by list). */
    protected $fillable = [];

    /** @var array Attributes never mass-assigned. */
    protected $guarded = [];

    /** @var bool Whether created_at/updated_at are maintained. */
    public $timestamps = false;

    /** @var array Attribute values of this instance. */
    protected $attributes = [];

    public function __construct(array $attributes = [])
    {
        $this->fill($attributes);
    }

    /** Mass-assign fillable (and not guarded) attributes. */
    public function fill(array $attributes): self
    {
        foreach ($attributes as $key => $value) {
            if ($this->fillable !== [] && !in_array($key, $this->fillable, true)) {
                continue;
            }
            if (in_array($key, $this->guarded, true)) {
                continue;
            }
            $this->attributes[$key] = $value;
        }
        return $this;
    }

    public function __get($key)
    {
        return isset($this->attributes[$key]) ? $this->attributes[$key] : null;
    }

    public function __set($key, $value)
    {
        $this->attributes[$key] = $value;
    }

    /** New query builder for this model's table. */
    public static function query(): QueryBuilder
    {
        $model = new static();
        return new QueryBuilder($model->table);
    }

    /** Eloquent-style static where shortcut: Model::where(...)->first() */
    public static function where(...$arguments): QueryBuilder
    {
        return static::query()->where(...$arguments);
    }

    /** Insert a row through the model; returns the insert id/result. */
    public static function create(array $attributes)
    {
        $model = new static($attributes);
        return static::query()->insert($model->attributes);
    }

    /** Update this instance's row by primary key. */
    public function update(array $attributes)
    {
        $this->fill($attributes);
        return static::query()
            ->where($this->primaryKey, $this->attributes[$this->primaryKey] ?? null)
            ->update($attributes);
    }

    /** Delete this instance's row by primary key. */
    public function delete()
    {
        return static::query()
            ->where($this->primaryKey, $this->attributes[$this->primaryKey] ?? null)
            ->delete();
    }

    /** belongsTo relation query: related rows matching the foreign key. */
    protected function belongsTo(string $related, string $foreignKey, string $ownerKey = 'id'): QueryBuilder
    {
        return $related::query()->where($ownerKey, $this->attributes[$foreignKey] ?? null);
    }

    /** hasMany relation query: related rows pointing at this model. */
    protected function hasMany(string $related, string $foreignKey, string $localKey = 'id'): QueryBuilder
    {
        return $related::query()->where($foreignKey, $this->attributes[$localKey] ?? null);
    }
}
