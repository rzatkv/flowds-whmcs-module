<?php
/**
 * ModuleConfiguration model — Eloquent-style access to the tblmodule_configuration table.
 * Queries run through the model: ModuleConfiguration::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class ModuleConfiguration extends Model
{
    protected $table = 'tblmodule_configuration';

    protected $fillable = [];
}
