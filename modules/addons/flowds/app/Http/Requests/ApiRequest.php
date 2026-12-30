<?php
/**
 * FlowDS request handler — captures the current WHMCS admin request.
 *
 * Laravel FormRequest-style wrapper around $_REQUEST: the same keys
 * are read with the same semantics as before (isset check for the
 * flowds_ajax marker); nothing is validated away or altered.
 */

namespace WHMCS\Module\Addon\Flowds\Http\Requests;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class ApiRequest
{
    /** @var array */
    private $input;

    public function __construct(array $input)
    {
        $this->input = $input;
    }

    /** Capture the current request exactly as PHP received it. */
    public static function capture(): self
    {
        return new self($_REQUEST);
    }

    /** True when the request carries the flowds_ajax marker. */
    public function isAjax(): bool
    {
        return isset($this->input['flowds_ajax']);
    }

    /**
     * Raw input value, or $default when the key is absent.
     *
     * @param mixed $default
     * @return mixed
     */
    public function input(string $key, $default = null)
    {
        return isset($this->input[$key]) ? $this->input[$key] : $default;
    }
}
