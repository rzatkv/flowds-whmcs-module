<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Support;

use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Database\Capsule;

/** WHMCS billing-period dates (regdate / nextduedate) for a service. */
final class ServiceDates
{
    /** regdate / nextduedate for the service, from the model or tblhosting. */
    public static function dates(array $params)
    {        $regdate = null;
        $nextDueDate = null;

        if (!empty($params['model']) && is_object($params['model'])) {
            $model = $params['model'];
            foreach (array('regdate', 'registrationDate') as $prop) {
                if (empty($regdate) && !empty($model->$prop)) {
                    $regdate = $model->$prop;
                }
            }
            foreach (array('nextduedate', 'nextDueDate') as $prop) {
                if (empty($nextDueDate) && !empty($model->$prop)) {
                    $nextDueDate = $model->$prop;
                }
            }
        }

        if ((empty($regdate) || empty($nextDueDate)) && !empty($params['serviceid'])) {
            try {
                $row = HostingService::query()
                    ->where('id', (int) $params['serviceid'])
                    ->first(array('regdate', 'nextduedate'));
                if ($row) {
                    if (empty($regdate) && !empty($row->regdate)) {
                        $regdate = $row->regdate;
                    }
                    if (empty($nextDueDate) && !empty($row->nextduedate)) {
                        $nextDueDate = $row->nextduedate;
                    }
                }
            } catch (\Throwable $e) {
                // Dates stay null; callers decide whether that is fatal.
            }
        }

        $normalise = function ($value) {
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d');
            }
            $value = trim((string) $value);
            if ($value === '' || $value === '0000-00-00' || strpos($value, '0000-00-00') === 0) {
                return null;
            }
            $ts = strtotime($value);
            return $ts === false ? null : date('Y-m-d', $ts);
        };

        return array($normalise($regdate), $normalise($nextDueDate));
    }
}
