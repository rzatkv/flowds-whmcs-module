<?php
/**
 * AddonModule model — Eloquent-style access to the tbladdonmodules table.
 * Queries run through the model: AddonModule::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class AddonModule extends Model
{
    protected $table = 'tbladdonmodules';

    protected $fillable = [];
}
