<?php
/**
 * Currency model — Eloquent-style access to the tblcurrencies table.
 * Queries run through the model: Currency::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class Currency extends Model
{
    protected $table = 'tblcurrencies';

    protected $fillable = ['code', 'prefix', 'suffix'];
}
