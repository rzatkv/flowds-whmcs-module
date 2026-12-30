<?php
/**
 * HostingService model — Eloquent-style access to the tblhosting table.
 * Queries run through the model: HostingService::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class HostingService extends Model
{
    protected $table = 'tblhosting';

    protected $fillable = [];
}
