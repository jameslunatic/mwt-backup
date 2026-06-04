<?php

namespace App\Helpers;

use Ramsey\Uuid\Uuid;

class IncidentIdHelper
{
    /**
     * Generate a unique incident ID for error tracking
     */
    public static function generate(): string
    {
        return 'INC-' . strtoupper(substr(Uuid::uuid4()->toString(), 0, 8)));
    }

    /**
     * Get incident ID from session or generate new one
     */
    public static function getOrGenerate(): string
    {
        $incidentId = session('incident_id');

        if (!$incidentId) {
            $incidentId = self::generate();
            session(['incident_id' => $incidentId]);
        }

        return $incidentId;
    }

    /**
     * Clear incident ID from session
     */
    public static function clear(): void
    {
        session()->forget('incident_id');
    }
}
