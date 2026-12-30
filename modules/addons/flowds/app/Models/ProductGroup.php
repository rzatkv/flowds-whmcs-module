<?php
/**
 * ProductGroup model — Eloquent-style access to the tblproductgroups table.
 * Queries run through the model: ProductGroup::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class ProductGroup extends Model
{
    protected $table = 'tblproductgroups';

    protected $fillable = [];
}
