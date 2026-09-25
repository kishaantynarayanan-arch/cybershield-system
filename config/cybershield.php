<?php

return [
    'employee_storage_limit_mb' =>
        (int) env(
            'EMPLOYEE_STORAGE_LIMIT_MB',
            200
        ),
];
