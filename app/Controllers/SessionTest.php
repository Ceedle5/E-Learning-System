<?php

namespace App\Controllers;

class SessionTest extends BaseController
{
    public function index()
    {
        session()->set('test_key', 'Hello from session!');
        echo "✅ Session has been set. <a href='" . base_url('sessiontest/check') . "'>Click here to check</a>";
    }

    public function check()
    {
        $value = session()->get('test_key');
        echo $value ? "✅ Session Value: $value" : "⚠️ No session value set.";
    }
}
