<?php

return [
    // Number of occurrences within the window before alerting
    'alert_threshold' => env('ERROR_ALERT_THRESHOLD', 5),

    // Window in minutes to count occurrences
    'alert_window_minutes' => env('ERROR_ALERT_WINDOW_MINUTES', 60),

    // Recipient for alert notifications (single email address)
    'alert_recipient' => env('ERROR_ALERT_RECIPIENT', null),
];
