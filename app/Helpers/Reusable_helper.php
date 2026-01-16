<?php

if (!function_exists('removenumber_format')) {
    function removenumber_format($value)
    {
        return floatval(str_replace(',', '', $value));
    }
}

if (!function_exists('core_dateChange')) {
    function core_dateChange($date, $type)
    {
        if ($date !== null) {
            switch ($type) {
                case 101: return date("m/d/y h:i A", strtotime($date));
                case 102: return date("m/d/Y", strtotime($date));
                case 103: return date("F j, Y", strtotime($date));
                case 104: return date("m/y", strtotime($date));
                case 1051: return date("m", strtotime($date));
                case 1052: return date("Y", strtotime($date));
                case 106: return date("Y-m-d", strtotime($date));
                case 107: return date("Y-md", strtotime($date));
                case 108: return date("m/d", strtotime($date));
                case 109: return date("D", strtotime($date));
                case 110: return date("g:iA", strtotime($date));
                case 302: return date("m/d/Y", strtotime($date));
                case 303: return date("F j, Y", strtotime($date));
                case 307: return date("Y/m/d h:i:s A", strtotime($date));
                case 311: return date("d-m-Y", strtotime($date));
            }
        }
    }
}

if (!function_exists('number_format_short')) {
    function number_format_short($n, $precision = 1)
    {
        $addNegate = "";
        if ($n < 0) {
            $n = -$n;
            $addNegate = '-';
        }

        if ($n < 999) {
            $n_format = number_format($n, $precision);
            $suffix = '';
        } elseif ($n < 999999) {
            $n_format = number_format($n / 1000, $precision);
            $suffix = 'K';
        } elseif ($n < 999999999) {
            $n_format = number_format($n / 1000000, $precision);
            $suffix = 'M';
        } elseif ($n < 999999999999) {
            $n_format = number_format($n / 1000000000, $precision);
            $suffix = 'B';
        } else {
            $n_format = number_format($n / 1000000000000, $precision);
            $suffix = 'T';
        }

        if ($precision > 0) {
            $dotzero = '.' . str_repeat('0', $precision);
            $n_format = str_replace($dotzero, '', $n_format);
        }

        return $addNegate . $n_format . $suffix;
    }
}

if (!function_exists('core_dateChange_alt')) {
    function core_dateChange_alt($date, $format = 303)
    {
        switch ($format) {
            case 303: return date('F j, Y', strtotime($date));
            default:  return date('Y-m-d', strtotime($date));
        }
    }
}
