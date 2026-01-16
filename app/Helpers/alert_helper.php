<?php

if (!function_exists('alert_me')) {
    function alert_me(string $msg, string $type = null): string
    {
        $type = strtolower($type ?? '');

        switch ($type) {
            case 'success':
                $val = '<div class="alert alert-success">
                            <strong>Success!</strong> ' . esc($msg) . '
                        </div>';
                break;
            case 'danger':
                $val = '<div class="alert alert-danger">
                            <strong>Error!</strong> ' . esc($msg) . '
                        </div>';
                break;
            case 'warning':
                $val = '<div class="alert alert-warning">
                            <strong>Warning!</strong> ' . esc($msg) . '
                        </div>';
                break;
            case 'info':
                $val = '<div class="alert alert-info">
                            ' . esc($msg) . '
                        </div>';
                break;
            default:
                $val = '<div class="alert bg-secondary text-white">
                            <strong>Notice:</strong> ' . esc($msg) . '
                        </div>';
                break;
        }

        return $val;
    }
}
