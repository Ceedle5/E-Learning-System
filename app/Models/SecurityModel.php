<?php
namespace App\Models;

use CodeIgniter\Model;

class SecurityModel extends Model
{
    protected $db;

    public function __construct(){
		$this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
		$this->session->start();
		helper('utility');
    }	


	/** 
	* Get header Authorization
	* */
	public function getAuthorizationHeader(){
        $headers = null;
        if (isset($_SERVER['Authorization'])) {
            $headers = trim($_SERVER["Authorization"]);
        }
        else if (isset($_SERVER['HTTP_AUTHORIZATION'])) { //Nginx or fast CGI
            $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            // Server-side fix for bug in old Android versions (a nice side-effect of this fix means we don't care about capitalization for Authorization)
            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            //print_r($requestHeaders);
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }
        return $headers;
    }

	/** 
	* Get header Client-ID
	* */	
	public function getClientIdHeader(){
        $headers = null;
        if (isset($_SERVER['Client_ID'])) {
            $headers = trim($_SERVER["Client_ID"]);
        }
        else if (isset($_SERVER['HTTP_CLIENT_ID'])) { //Nginx or fast CGI
            $headers = trim($_SERVER["HTTP_CLIENT_ID"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();

            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
			
            if (isset($requestHeaders['Client_ID'])) {
                $headers = trim($requestHeaders['Client_ID']);
            }
        }
        return $headers;
    }
	
	/** 
	* Get header Secret-Key
	* */
	public function getSecretKeyHeader(){
        $headers = null;
        if (isset($_SERVER['Secret_Key'])) {
            $headers = trim($_SERVER["Secret_Key"]);
        }
        else if (isset($_SERVER['HTTP_SECRET_KEY'])) { //Nginx or fast CGI
            $headers = trim($_SERVER["HTTP_SECRET_KEY"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();

            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
			
            if (isset($requestHeaders['Secret_Key'])) {
                $headers = trim($requestHeaders['Secret_Key']);
            }
        }
        return $headers;
    }	
	
	/**
	* get access token from header
	* */
	public function getBearerToken() {
		$headers = $this->getAuthorizationHeader();
		// HEADER: Get the access token from the header
		if (!empty($headers)) {
			if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
				return $matches[1];
			}
		}
		return null;
	}

	public function appAuth($clientId, $secret)
	{
	    $builder = $this->db->table('third_party_system_access');
	    
	    $builder->select("client_id, app_name, secret_key");
	    
	    $builder->where('is_active', 1);
	    $builder->where('client_id', $clientId);
	    $builder->where('secret_key', $secret);
	    
	    $row = $builder->get()->getRowArray();
	    
	    // If no row is found, return an authentication failed message
	    if (!$row) {
	        return [
	            'message' => 'AUTHENTICATION FAILED',
	            'statusCode' => '-1001'
	        ];
	    }
	    
	    $appName = $row['app_name'];
	    $token = $this->generateToken($clientId, $appName, $secret);
	    
	    return [
	        'message' => 'SUCCESS',
	        'statusCode' => '2000',
	        'data' => [
	            'token' => $token,
	            'expireIn' => time() + 3600, // Token expires in 1 hour
	            'tokenDate' => date('Y-m-d')
	        ]
	    ];
	}

	
	/** 
	* Base64 URL Encoding for JWT
	*/
	private function base64UrlEncode($data) {
		return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
	}

	/** 
	* Base64 URL Decoding for JWT
	*/
	private function base64UrlDecode($data) {
		return base64_decode(strtr($data, '-_', '+/'));
	}

	/** 
	* Generate JWT
	* */
	public function generateToken($clientId, $appName, $secret) {
		// Header
		$header = json_encode([
			'alg' => 'HS256',
			'typ' => 'JWT'
		]);

		// Payload
		$now = time();
		$payload = json_encode([
			'iss' => 'https://treasury-system.ropali.com.ph',
			'iat' => $now,
			'exp' => $now + 3600,  // Token expires in 1 hour
			'clientId' => $clientId,
			'appName' => $appName,
			'secretKey' => $secret,
			'jti' => $this->getJti()
		]);

		// Base64 URL encode header and payload
		$base64UrlHeader = $this->base64UrlEncode($header);
		$base64UrlPayload = $this->base64UrlEncode($payload);

		// Create the signature
		$signature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->siteSigner(), true);
		$base64UrlSignature = $this->base64UrlEncode($signature);

		// Return the JWT
		$jwt = "$base64UrlHeader.$base64UrlPayload.$base64UrlSignature";
		return $jwt;
	}

	/** 
	* Verify JWT
	* */
	public function verifyToken($jwt) {
		// Split the token
		$parts = explode('.', $jwt);
		if (count($parts) !== 3) {
			return false;  // Invalid token format
		}

		list($base64UrlHeader, $base64UrlPayload, $base64UrlSignature) = $parts;

		// Recreate the signature
		$signature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->siteSigner(), true);
		$validSignature = $this->base64UrlEncode($signature);

		// Check if the provided signature matches the generated signature
		if (!hash_equals($validSignature, $base64UrlSignature)) {
			return false;  // Invalid signature
		}

		// Decode payload and check expiration time
		$payload = json_decode($this->base64UrlDecode($base64UrlPayload), true);
		if ($payload['exp'] < time()) {
			return false;  // Token expired
		}

		return true;  // Token is valid
	}

	/** 
	* Verify Signer of JWT
	* */
	public function verifySigner($jwt) {
		// Split the token
		$parts = explode('.', $jwt);
		if (count($parts) !== 3) {
			return false;  // Invalid token format
		}

		list($base64UrlHeader, $base64UrlPayload, $base64UrlSignature) = $parts;

		// Recreate the signature using the same process as token creation
		$expectedSignature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->siteSigner(), true);
		$base64UrlExpectedSignature = $this->base64UrlEncode($expectedSignature);

		// Validate the signature by comparing with the one in the token
		if (!hash_equals($base64UrlExpectedSignature, $base64UrlSignature)) {
			return false; // Signer is invalid
		}

		return true; // Valid signer
	}
	
	/** 
	* Decode JWT
	* */
	public function decryptToken($jwt) {
		$parts = explode('.', $jwt);
		if (count($parts) !== 3) {
			return null;
		}

		list($base64UrlHeader, $base64UrlPayload, $base64UrlSignature) = $parts;

		// Decode payload
		$payload = json_decode($this->base64UrlDecode($base64UrlPayload), true);
		return $payload;
	}

	/** 
	* Get a unique JTI
	*/
	public function getJti() {
		return bin2hex(random_bytes(16));  // Unique identifier for the JWT
	}

	/** 
	* Site signer secret key
	*/
	public function siteSigner() {
		return '1Ulrq8l3Y0nnXqMHkp137Lwc2PBRugl6w4jBl4YC6iw';  // Secret key
	}

	public function getAppKey(){
		return '3a912935-5f2d-8d7c-a2ae-52b175baf9d0';
	}	

}


