<?php
/**
 * Client model — Eloquent-style access to the tblclients table.
 * Queries run through the model: Client::where(...)->first().
 */

namespace WHMCS\Module\Addon\Flowds\Models;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Database\Model;

final class Client extends Model
{
    protected $table = 'tblclients';

    protected $fillable = ['firstname', 'lastname', 'companyname', 'email', 'phonenumber'];
}
