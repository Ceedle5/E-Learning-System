<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class TokenSessionAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $jwtSecretKey = 'necB9YUwz7Jj4ELpXTSRqCZP3Wfb8hgHKkFrGAxDuyvQsNaM';

		$uri = $request->getUri()->getPath();
		$excludedRoutes = ['welcome', 'login'];

		if (in_array($uri, $excludedRoutes)) {
			return; // Allow access to welcome and login pages
		}
	
        // Check if session is active
        if ($session->has('UserID')) {
            return;
        }

        // Check if JWT is present and valid
        $authHeader = $request->getServer('HTTP_AUTHORIZATION');
        if ($authHeader && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $jwtToken = $matches[1];

            try {
                $decoded = JWT::decode($jwtToken, new Key($jwtSecretKey, 'HS256'));
                if ($decoded) {
                    return;
                }
            } catch (\Exception $e) {
                // Invalid JWT token
                return redirect()->to('/login')->with('error', 'Invalid token');
            }
        }

        // If neither session nor JWT is valid, redirect to login
        return redirect()->to('/login')->with('error', 'Unauthorized access');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
