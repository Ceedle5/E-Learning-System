<?php

namespace App\Models;

use CodeIgniter\Model;

class MessagingModel extends Model
{
    protected $session;
    
    public function sendEmail(){
		$this->email->setFrom('jaatchuela@ropali.com.ph', 'Joejet');
		$this->email->setTo('jetacademe@gmail.com','Jet');
		$this->email->setSubject('Your Subject');
		$this->email->setMessage('Your Message');
		
		try{
			$this->email->send();
			return 'Message has been sent.';
		}catch(Exception $e){
			return $e->getMessage();
		}
		
	}
		
	public function sendSMS($recipient,$message){		

		$dstno = $recipient;
		$msg = urlencode($message);
		
		$res = array();

		$un = 'ropaliSender';
		$pwd = 'Qazwsxe@0987';
		$senderId = 'AGRIBANK';
		$url = 'http://isms.com.my/isms_send_all.php';
								
		$file = $url."?un=".$un."&pwd=".$pwd."&dstno=".$dstno."&msg=".$msg."&type=1&sendid=".$senderId."";

		$result = fopen($file,"r");
		
		$res = ['message' => 'SUCCESS','statusCode'	=>	'2000'];
		$smsres = 'SUCCESS';
		fclose($file);
				
		return $this->response->setJSON($res);
		
	}
}
