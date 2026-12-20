<?php
/**
 * FlowDS WHMCS module — database schema.
 *
 * Tables (created by Schema::ensure(), also called from _activate):
 *   mod_flowds_queue — pending traffic grants
 *   mod_flowds_links — WHMCS userid/serviceid <-> API customer/service
 *   mod_flowds_settings — module-owned settings (e.g. phone field)
 */

namespace WHMCS\Module\Addon\Flowds\Repository;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

final class Schema
{
    public static function ensure(): void
    {
        $schema = Capsule::schema();

        if (!$schema->hasTable('mod_flowds_queue')) {
            $schema->create('mod_flowds_queue', static function ($table) {
                $table->increments('id');
                $table->string('type')->default('traffic');
                $table->unsignedInteger('hostingaddon_id')->default(0);
                $table->unsignedInteger('serviceid')->default(0);
                $table->unsignedInteger('userid')->default(0);
                $table->decimal('gb', 12, 3)->default(0);
                $table->string('status')->default('pending');
                $table->unsignedInteger('attempts')->default(0);
                $table->dateTime('next_attempt_at')->nullable();
                $table->text('last_error')->nullable();
                $table->string('idempotency_key')->unique();
                $table->timestamps();
                $table->index(['status', 'next_attempt_at']);
            });
        }

        if (!$schema->hasTable('mod_flowds_links')) {
            $schema->create('mod_flowds_links', static function ($table) {
                $table->increments('id');
                $table->unsignedInteger('userid')->default(0);
                $table->string('customer_code')->nullable();
                $table->unsignedInteger('customer_id')->nullable();
                $table->unsignedInteger('serviceid')->unique();
                $table->string('service_code')->nullable();
                $table->string('last_sync_status')->nullable();
                $table->timestamps();
                $table->index('userid');
            });
        }

        if (!$schema->hasTable('mod_flowds_settings')) {
            $schema->create('mod_flowds_settings', static function ($table) {
                $table->increments('id');
                $table->string('setting')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }
    }
}
