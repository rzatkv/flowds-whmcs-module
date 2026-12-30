<?php
/**
 * Product model — Eloquent-style access to the tblproducts table.
 * Queries run through the model: Product::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class Product extends Model
{
    protected $table = 'tblproducts';

    protected $fillable = [];
}
