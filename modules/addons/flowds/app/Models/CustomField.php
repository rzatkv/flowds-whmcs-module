<?php
/**
 * CustomField model — Eloquent-style access to the tblcustomfields table.
 * Queries run through the model: CustomField::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class CustomField extends Model
{
    protected $table = 'tblcustomfields';

    protected $fillable = [];
}
