<?php
class pisp{
	public $url;
	public $payload;
	public $apiVersion = null;
	private $authentication;
	
	public function __construct($user=null, $pass=null){
		$this->url = "https://za.proactiveisp.com/api/";
		$this->payload = [];
		$this->authentication = "$user:$pass";
	}
	
	public function __destruct(){
		$this->url = null;
		$this->payload = [];
		$this->authentication = "null:null";
	}
	
	public function authenticate($username, $password){
		$this->authentication = "$username:$password";
	}
	
	public function payload($payload){
		$this->payload = http_build_query($payload);
	}
	
	public function execute(){
		if(function_exists('curl_init')){
			$options = [
			CURLOPT_URL => $this->url,
			CURLOPT_HEADER => false,
			CURLOPT_TIMEOUT => 60,
			CURLOPT_CONNECTTIMEOUT => 60,
			CURLOPT_FOLLOWLOCATION => false,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_VERBOSE => false,
			CURLOPT_SSL_VERIFYHOST => 2,
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_HTTPHEADER => array_merge(
				array("Content-Type: application/x-www-form-urlencoded; charset=utf-8", "Content-Length: ".strlen($this->payload)),
				$this->apiVersion !== null && $this->apiVersion !== "" ? array("HTTP_API_VERSION: ".ltrim((string)$this->apiVersion, "vV")) : array()
			),
			CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
			CURLOPT_USERPWD => $this->authentication,
			CURLOPT_POSTFIELDS => $this->payload,
			];
		
			$ch = curl_init();
			curl_setopt_array($ch, $options);
			$contents = curl_exec($ch);
			
			//$myfile = fopen("error.txt", "w") or die("Unable to open file!");
			//fwrite($myfile, $contents."\r\n");
			//fclose($myfile);
			
			$raw = $contents;
			$contents = json_decode((string)$raw, true);
			$headers = curl_getinfo($ch);
			
			if($errno = curl_errno($ch)) {
				$contents = curl_strerror($errno);
			}
			curl_close($ch);
		}
		return $contents ?? "PHP cURL extension unavailable or invalid JSON response";
	}
}
?>