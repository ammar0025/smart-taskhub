<?php

return [
    'enabled' => env('ACTIVITY_LOG_ENABLED', true),
    'delete_records_older_than_days' => 365,
    'default_log_name' => 'default',
    'subject_returns_soft_deleted_models' => true,
];

