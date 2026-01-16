
<?php

function generate_code($length) {
  $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $charactersLength = strlen($characters);
  $randomString = '';
  for ($i = 0; $i < $length; $i++) {
      $randomString .= $characters[rand(0, $charactersLength - 1)];
  }
  return $randomString;
}


function api_initialize($curl_url,$curl_postfield){

    $pem = 'C:/Program Files/PHP/cacert.pem';

    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => "https://agribankph.instafin.com/".$curl_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => $curl_postfield,
    CURLOPT_HTTPHEADER => array(
        "Content-Type: application/json",
        "Accept: application/json",
        "Authorization: Basic SVQtaG1hZHJpYW5vOkNsb3NlckAxMjM=",
        "User-Agent: spider" 
    ),
    CURLOPT_CAINFO => $pem
    ));


    $response = null;
    if (curl_errno($curl)) {
    $error_msg = curl_error($curl);
    }
    else{
    $response = curl_exec($curl);
    }
    curl_close($curl);

    if (isset($error_msg)) {
    // echo $error_msg;
    //send email
    return false;
    }
    else{
    return $response;
    }



}



function smart_sms($destination,$msg){

    $username = "inhouse.sms@agribank.com.ph";
    $password = "Closer@!23";

    $msg = html_entity_decode($msg, ENT_QUOTES, 'utf-8'); 
    $message = urlencode($msg);

    $link = "https://messagingsuite.smart.com.ph/cgphttp/servlet/sendmsg?username=$username&password=$password&destination=$destination&text=$message";

    // $pem = 'C:/PHP/cacert.pem';
    $pem = 'C:/Program Files/PHP/cacert.pem';

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $link,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_CAINFO => $pem
    ));

    $http_result = curl_exec($curl);

    return $http_result;
}


function send_mail($send_to, $subject, $content) {
  return true;
  /*
    $ci=& get_instance();
    $ci->load->database();

    $sql = "SELECT * FROM agri_core.dbo.tblsettings";
    $set = $ci->cm->get_query($sql,1);
  
    $mail_password = $ci->encryption->decrypt($set->email_pw);
    require_once(FCPATH .'vendor\autoload.php');
    $mail = new PHPMailer\PHPMailer\PHPMailer();

    try {
      //$mail->SMTPDebug = 2;                                      // Enable verbose debug output
      $mail->isSMTP();                                            // Set mailer to use SMTP
      $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
      $mail->Debugoutput = 'html';

      $mail->SMTPSecure = "tls";                  
      $mail->Port       = 25;

      $mail->Host       = 'mail2.agribank.com.ph';        // Specify main and backup SMTP servers
      $mail->Username   = 'noreply@agribank.com.ph';        // SMTP username
      $mail->Password   = $mail_password;             // SMTP password
      
      
      //Recipients
      $mail->From = "noreply@agribank.com.ph";
      $mail->FromName = 'AGRIBANK AI';
      $mail->addAddress($send_to);     // Add a recipient

      $mail->SetFrom("noreply@agribank.com.ph","AGRIBANK (do-not-reply)");  

      
      // Content
      $mail->isHTML(true);
      $mail->Subject = $subject;
      
      $mail->Body    = $content;


      $mail->send();
      //echo 'Message has been sent';

       if(!$mail->Send()) {
            // return 'Mailer Error: ' . $mail->ErrorInfo;  
            return false;
          }
          else{
              return true;
          }

        
    } catch (Exception $e) {
      echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }*/
  }