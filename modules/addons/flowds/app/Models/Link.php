<?php
/**
 * Link model — Eloquent-style access to the mod_flowds_links table.
 * Queries run through the model: Link::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class Link extends Model
{
    protected $table = 'mod_flowds_links';

    protected $fillable = [];
}
