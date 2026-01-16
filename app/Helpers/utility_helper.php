<?php 


     if ( ! function_exists('asset_url()'))
     {
       function asset_url()
       {
          return base_url().'public/assets/';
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

	function getKey()
	{
		$key = 'U3DYA7v6jmqszetL8hg295fJ'.date('Ymd');
		return $key;
	}
	
	function getExtractor()
	{
		$key = 'rNJmF5dUf3EntWxX9cVj7she'.date('Ymd');
		return $key;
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
	  $data = '1234567890';
	  
	  return substr(str_shuffle($data), 0, 6);
	}
	
	function checkDigit($number)
	{
		$sum = 0;
		$multiplier = 2;

		// Iterate through the digits in reverse order
		for ($i = strlen($number) - 1; $i >= 0; $i--) {
			$sum += intval($number[$i]) * $multiplier;
			$multiplier = ($multiplier < 7) ? $multiplier + 1 : 2; // Reset multiplier after 7
		}

		$mod = 11 - ($sum % 11);

		// Ensure the check digit is a single digit
		if ($mod >= 10) {
			$mod = 0;
		}

		return $number . $mod;
	}


	function decryptData($encryptedData, $key) {
		$encryptedData = base64_decode($encryptedData);
		$ivLength = openssl_cipher_iv_length('aes-256-cbc');
		$iv = substr($encryptedData, 0, $ivLength);
		$encryptedData = substr($encryptedData, $ivLength);
		$decryptedData = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
		return $decryptedData;
	}
	
	function encryptData($data, $key) {
		// Generate a random IV
		$iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));

		// Encrypt the data
		$encryptedData = openssl_encrypt($data, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

		// Combine the IV and the encrypted data
		$encryptedData = base64_encode($iv . $encryptedData);

		return $encryptedData;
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
	
	function textField($id,$label,$mandatory,$type){
		return '<div class="col-md-3">
					<div class="position-relative form-group">
						<label for="'.$id.'" class="">'.$label.'</label>
						<input id="'.$id.'" type="text" data-mandatory="'.$mandatory.'" data-type="'.$type.'" class="form-control">
					</div>
			    </div>';
	}

	function dateField($id,$label,$mandatory,$type){
		return '<div class="col-md-3">
					<div class="position-relative form-group">
						<label for="'.$id.'" class="">'.$label.'</label>
						<input id="'.$id.'" type="text" data-toggle="datepicker" data-mandatory="'.$mandatory.'" data-type="'.$type.'" class="form-control">
					</div>
			    </div>';
	}

	function numField($id,$label,$mandatory,$type){
		return '<div class="col-md-3">
					<div class="position-relative form-group">
						<label for="'.$id.'" class="">'.$label.'</label>
						<input id="'.$id.'" type="text" data-mandatory="'.$mandatory.'" data-type="'.$type.'" class="form-control">
					</div>
				</div>';
	}

	function floatField($id,$label,$mandatory,$type){
		return '<div class="col-md-3">
					<div class="position-relative form-group">
						<label for="'.$id.'" class="">'.$label.'</label>
						<input id="'.$id.'" type="text" data-mandatory="'.$mandatory.'" data-type="'.$type.'" class="form-control">
					</div>
			  </div>';
	}

	function optionField($id,$label,$opts,$mandatory,$type){
		
		//var item = opts.split(',');
		$opt = '<option value="" disabled selected>-Select-</option>'. $opts;
		/*
		for(i=0;i<item.length;i++){
			var val = item[i].split(':');
			opt += '<option value="'+val[0]+'">'+val[1]+'</option>';
		}
		*/
		
		$dropdown = '<select id="'.$id.'" class="form-control chosen-select" data-mandatory="'.$mandatory.'" data-type="'.$type.'">'.$opt.'</select>';
		
		//$('#'+id).trigger("chosen:updated");
		
		$div = '<div class="col-md-3">
					<div class="position-relative form-group">
						<label for="'.$id.'" class="">'.$label.'</label>'. $dropdown .
					'</div>
			    </div>';
			
		return $div;	  
	}

	function checkboxField($id,$label,$opts,$mandatory,$type){
		
		//var item = opts.split(',');
		$opt = '<option value="" disabled selected>-Select-</option>' . $opts;
		/*
		for(i=0;i<item.length;i++){
			var val = item[i].split(':');		
			opt += '<option value="'+val[0]+'">'+val[1]+'</option>';
		}
		*/
		
		$dropdown = '<select id="'.$id.'" multiple class="form-control chosen-select" 
					data-mandatory="'.$mandatory.'" data-type="'.$type.'">'.$opt.'</select>';
		
		//$('#'+id).trigger("chosen:updated");
		
		return '<div class="col-md-3">
					<div class="position-relative form-group">
						<label for="'.$id.'" class="">'.$label.'</label>' .$dropdown .
				 '	</div>
				</div>' ;
				
	}	

	function generatePassword($l = 8, $c = 1, $n = 3, $s = 1) {
		
		$out = '';
		// get count of all required minimum special chars
		$count = $c + $n + $s;
		
		// sanitize inputs; should be self-explanatory
		if(!is_int($l) || !is_int($c) || !is_int($n) || !is_int($s)) {
			trigger_error('Argument(s) not an integer', E_USER_WARNING);
			return false;
		}
		elseif($l < 0 || $l > 20 || $c < 0 || $n < 0 || $s < 0) {
			trigger_error('Argument(s) out of range', E_USER_WARNING);
			return false;
		}
		elseif($c > $l) {
			trigger_error('Number of password capitals required exceeds password length', E_USER_WARNING);
			return false;
		}
		elseif($n > $l) {
			trigger_error('Number of password numerals exceeds password length', E_USER_WARNING);
			return false;
		}
		elseif($s > $l) {
			trigger_error('Number of password capitals exceeds password length', E_USER_WARNING);
			return false;
		}
		elseif($count > $l) {
			trigger_error('Number of password special characters exceeds specified password length', E_USER_WARNING);
			return false;
		}

		// all inputs clean, proceed to build password
		
		// change these strings if you want to include or exclude possible password characters
		$chars = "abcdefghijklmnopqrstuvwxyz";
		$caps = strtoupper($chars);
		$nums = "0123456789";
		$syms = "!@#$%^&*()+?";
		
		// build the base password of all lower-case letters
		for($i = 0; $i < $l; $i++) {
			$out .= substr($chars, mt_rand(0, strlen($chars) - 1), 1);
		}
		
		// create arrays if special character(s) required
		if($count) {
			// split base password to array; create special chars array
			$tmp1 = str_split($out);
			$tmp2 = array();
			
			// add required special character(s) to second array
			for($i = 0; $i < $c; $i++) {
				array_push($tmp2, substr($caps, mt_rand(0, strlen($caps) - 1), 1));	
			}
			for($i = 0; $i < $n; $i++) {
				array_push($tmp2, substr($nums, mt_rand(0, strlen($nums) - 1), 1));	
			}
			for($i = 0; $i < $s; $i++) {
				array_push($tmp2, substr($syms, mt_rand(0, strlen($syms) - 1), 1));	
			}
			
			// hack off a chunk of the base password array that's as big as the special chars array
			$tmp1 = array_slice($tmp1, 0, $l - $count);
			// merge special character(s) array with base password array
			$tmp1 = array_merge($tmp1, $tmp2);
			// mix the characters up
			shuffle($tmp1);
			// convert to string for output
			$out = implode('', $tmp1); 
		}
		
		return $out;
	}



	if (!function_exists('core_datechange')) {
		function core_datechange($date, $format = 303) {
			if (empty($date) || $date === '0000-00-00') {
				return 'N/A';
			}
	
			switch ($format) {
				case 303:
					return date('F j, Y', strtotime($date));
				default:
					return date('Y-m-d', strtotime($date));
			}
		}
	}
	
	
	
	function dateAdd($refDate,$days){

		
		return date('Y-m-d', strtotime($refDate. ' + ' .$days.' days'));
	}

	function currencyToWords($input)
	{
		// Separate whole number and cents
		$number = floor($input); 
		$cents = round(($input - $number) * 100);
		
		if ($number == 0) {
			return 'Zero Pesos';
		}

		// Initialize variables
		$numbersToWords = [
			'00' => '', '01' => 'one', '02' => 'two', '03' => 'three', '04' => 'four',
			'05' => 'five', '06' => 'six', '07' => 'seven', '08' => 'eight', '09' => 'nine',
			'10' => 'ten', '11' => 'eleven', '12' => 'twelve', '13' => 'thirteen', '14' => 'fourteen',
			'15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen', '18' => 'eighteen', '19' => 'nineteen',
			'20' => 'twenty', '30' => 'thirty', '40' => 'forty', '50' => 'fifty', '60' => 'sixty',
			'70' => 'seventy', '80' => 'eighty', '90' => 'ninety'
		];

		$scales = ['', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion'];

		// Convert number to string and pad with leading zeros
		$inputNumber = str_pad($number, 3 * ceil(strlen($number) / 3), '0', STR_PAD_LEFT);
		$chunks = str_split($inputNumber, 3); // Split into groups of 3 digits
		$outputString = '';
		$counter = count($chunks);

		foreach ($chunks as $chunk) {
			if ($chunk !== '000') {
				$tensOnes = substr($chunk, 1, 2);
				$hundreds = substr($chunk, 0, 1);

				$chunkWords = '';

				// Handle hundreds
				if ($hundreds !== '0') {
					$chunkWords .= $numbersToWords['0' . $hundreds] . ' hundred ';
				}

				// Handle tens and ones
				if ($tensOnes <= 19) {
					$chunkWords .= $numbersToWords[$tensOnes];
				} else {
					$tens = $numbersToWords[substr($chunk, 1, 1) . '0'];
					$ones = $numbersToWords['0' . substr($chunk, 2, 1)];
					$chunkWords .= $tens . ' ' . $ones;
				}

				$outputString .= trim($chunkWords) . ' ' . $scales[$counter - 1] . ' ';
			}

			$counter--;
		}

		$outputString = trim($outputString) . ' Pesos';

		// Handle cents
		if ($cents > 0) {
			$outputString .= ' and ' . $numbersToWords[floor($cents / 10) . '0'] . ' ' . $numbersToWords['0' . ($cents % 10)] . ' Cents';
		}

		return strtoupper ($outputString);
	}	
	
?>