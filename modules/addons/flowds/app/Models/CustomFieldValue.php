<?php
/**
 * CustomFieldValue model — Eloquent-style access to the tblcustomfieldsvalues table.
 * Queries run through the model: CustomFieldValue::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class CustomFieldValue extends Model
{
    protected $table = 'tblcustomfieldsvalues';

    protected $fillable = [];
}
