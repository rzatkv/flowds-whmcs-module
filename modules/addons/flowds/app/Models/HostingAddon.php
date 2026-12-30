<?php
/**
 * HostingAddon model — Eloquent-style access to the tblhostingaddons table.
 * Queries run through the model: HostingAddon::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class HostingAddon extends Model
{
    protected $table = 'tblhostingaddons';

    protected $fillable = [];
}
