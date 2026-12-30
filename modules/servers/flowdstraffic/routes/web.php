<?php
/**
 * WHMCS server-module actions for this module. WHMCS calls the
 * module functions in the entry file by name; this file only names
 * the routes, exactly as before.
 */

return [
    'create' => 'CreateAccount',
    'suspend' => 'SuspendAccount',
    'unsuspend' => 'UnsuspendAccount',
    'terminate' => 'TerminateAccount',
    'client_area' => 'ClientArea',
];
