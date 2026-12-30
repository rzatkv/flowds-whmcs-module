<?php
/**
 * Addon model — Eloquent-style access to the tbladdons table.
 * Queries run through the model: Addon::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class Addon extends Model
{
    protected $table = 'tbladdons';

    protected $fillable = [];
}
