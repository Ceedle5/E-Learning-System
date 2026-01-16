<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

     if ( ! function_exists('asset_url()'))
     {
       function asset_url()
       {
          return base_url().'assets/';
       }
     }
	
	function GUID()
	{
		if (function_exists('com_create_guid') === true)
		{
			return trim(com_create_guid(), '{}');
		}

		return strtolower(sprintf('%04X%04X-%04X-%04X-%04X-%04X%04X%04X', 
			mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), 
			mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535)));
	} 

	function secretKey()
	{
	  $data = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz';
	  
	  return substr(str_shuffle($data), 0, 48);
	}

	function memberHashKey($ClientID, $SecretKey, $MemberId)
	{	
		return sha1(md5($ClientID . ':' . $SecretKey . ':' . $MemberId));
	}

	function userHashKey($ClientID, $SecretKey)
	{	
		return sha1(md5($ClientID . ':' . $SecretKey));
	}	
	
	function passwordHashKey($ClientID, $Password)
	{	
		return sha1(md5($ClientID . ':' . $Password));
	}
	
	function passwordHash($Password)
	{	
		return sha1(md5($Password));
	}	

	function randomPassword()
	{
	  $data = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz@*()';
	  
	  return substr(str_shuffle($data), 0, 8);
	}	
	
	function verificationCode()
	{
	  $data = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ';
	  
	  return substr(str_shuffle($data), 0, 6);
	}


	function jetMb_chr($char) {
		return mb_convert_encoding('&#'.intval($char).';', 'UTF-8', 'HTML-ENTITIES');
	}

	function jetMb_ord($char) {
		$result = unpack('N', mb_convert_encoding($char, 'UCS-4BE', 'UTF-8'));

		if (is_array($result) === true) {
		return $result[1];
		}
		return ord($char);
	}

	function encryptJet($key, $str) {
		if (extension_loaded('mbstring') === true) {
			mb_language('Neutral');
			mb_internal_encoding('UTF-8');
			mb_detect_order(array('UTF-8', 'ISO-8859-15', 'ISO-8859-1', 'ASCII'));
		}

		$s = array();
		for ($i = 0; $i < 256; $i++) {
			$s[$i] = $i;
		}
		
		$j = 0;
		for ($i = 0; $i < 256; $i++) {
			$j = ($j + $s[$i] + jetMb_ord(mb_substr($key, $i % mb_strlen($key), 1))) % 256;
			$x = $s[$i];
			$s[$i] = $s[$j];
			$s[$j] = $x;
		}
		
		$i = 0;
		$j = 0;
		$res = '';

		for ($y = 0; $y < mb_strlen($str); $y++) {
			$i = ($i + 1) % 256;
			$j = ($j + $s[$i]) % 256;
			$x = $s[$i];
			$s[$i] = $s[$j];
			$s[$j] = $x;

			$res .= jetMb_chr(jetMb_ord(mb_substr($str, $y, 1)) ^ $s[($s[$i] + $s[$j]) % 256]);
		}
		
		return $res;
	}

	function decryptJet($key, $ct) {
		return encryptJet($key, $ct);
	}
	/*
	checkDigitValidation($nhs_no)
	{
		//Get Last Number
		$checkDigit = (int)substr($nhs_no, -1);
		
		//Get Remaining Numbers
		$numbers = substr($nhs_no, 0, -1);  
		// Sort Numbers Into an Array
		$numbers_array = str_split($numbers);
		//Define the base for the weights
		$base=2;
		// Multiply the weights to the numbers
		$numbers_array_reversed =  array_reverse($numbers_array);
		foreach($numbers_array_reversed as $number){$multiplier[$number.'x'.$base]=(float)$number * $base;$base++;}
		//Get the total sum
		$sum =(float) array_sum($multiplier);
		$modulus = 11;
		// Divide the sum by check digit 11
		$divider = (float)($sum / $modulus);
		// Get the remainder
		$remainder = (int)(($divider - (int)$divider)*$modulus);
		// Check if the remainder is matching with the last check digit
		$results = (int) ($modulus-$remainder);
		// Return true or false 
		return ($results == $checkDigit ? true : false);
	}
	*/
	
	function checkDigit($num)
	{
		// Sort Numbers Into an Array
		$numbers_array = str_split($num);
		
		//Define the base for the weights
		$base=2;
		
		// Multiply the weights to the numbers
		$numbers_array_reversed =  array_reverse($numbers_array);
		
		foreach($numbers_array_reversed as $number)
		{
			$multiplier[$number.'x'.$base] = (float)$number * $base; 
			$base++;
		}
		
		//Get the total sum
		$sum =(float) array_sum($multiplier);
		
		$modulus = 11;
		
		// Divide the sum by check digit 11
		$divider = (float)($sum / $modulus);
		
		// Get the remainder
		$remainder = (int)(($divider - (int)$divider)*$modulus);
		
		// Check if the remainder is matching with the last check digit
		$results = ($modulus-$remainder);

		return $num . $results;
	}
	
	function sendSMS($recipient,$message){		
		include('db_connect.php');
		$dstno = $recipient;
		$msg = urlencode($message);
		
		$res = array();
		$sql = sqlsrv_query($conn,"SELECT [UserName],[Password],[SenderId],[Url] FROM [dbo].[SMSApi] WHERE [ActiveFlag] = 'Y';");

		if($sql){
			if(sqlsrv_has_rows($sql)){
	
				$row = sqlsrv_fetch_array($sql);
						$un = $row[0];
						$pwd = $row[1];
						$senderId = $row[2];
						$url = $row[3];
										
				$file = $url."?un=".$un."&pwd=".$pwd."&dstno=".$dstno."&msg=".$msg."&type=1&sendid=".$senderId."";

				fopen($file,"r");
										
				$res = ['message' => 'SUCCESS','statusCode'	=>	'2000'];
				
				fclose($file);
				
			} else
			{
				$res = ['message' => 'NO SMS API FOUND','statusCode'=>'-1005'];		
			}
		}else {
			$res = ['message' => 'UNKNOWN ERROR','statusCode'=>'-1000'];
		}
		
		sqlsrv_close($conn);
		return json_encode($res);
		
	}

	function encryptText($str){
		$ciphering = "BF-CBC"; 
  
		// Use OpenSSl encryption method 
		$iv_length = openssl_cipher_iv_length($ciphering); 
		$options = 0; 
		  
		// Use random_bytes() function which gives 
		// randomly 16 digit values 
		$encryption_iv = random_bytes($iv_length); 
		  
		// Alternatively, we can use any 16 digit 
		// characters or numeric for iv 
		$encryption_key = openssl_digest(php_uname(), 'MD5', TRUE); 
		  
		// Encryption of string process starts 
		$encryption = openssl_encrypt($str, $ciphering, 
				$encryption_key, $options, $encryption_iv); 
		
		return $encryption; 	
	}	
	
	function decryptText($str){
		$cipher = "BF-CBC"; 
		$iv_length = openssl_cipher_iv_length($cipher); 
		$options = 0; 
		$iv = random_bytes($iv_length);
		
		$decryption_iv = random_bytes($iv_length); 
		$decryption_key = openssl_digest(php_uname(), 'MD5', TRUE); 
		$decrypted_string = openssl_decrypt ($str, $cipher,$decryption_key, $options, $iv); 		
		
		return $decrypted_string;
	}
	
?>