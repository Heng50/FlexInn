<?php  
/**  
 * This PayPal Checkout API handler class is a custom PHP library to handle the PayPal API calls.  
**/

// Include the configuration file 
// Include the configuration file 
include_once 'config.php'; 
 
class PaypalCheckout{  
    public $paypalAuthAPI;
    public $paypalAPI;
    public $paypalClientID;
    private $paypalSecret;

    public function __construct() {
        $this->paypalAuthAPI = PAYPAL_SANDBOX ? 'https://api-m.sandbox.paypal.com/v1/oauth2/token' : 'https://api-m.paypal.com/v1/oauth2/token';
        $this->paypalAPI = PAYPAL_SANDBOX ? 'https://api-m.sandbox.paypal.com/v2/checkout' : 'https://api-m.paypal.com/v2/checkout';
        $this->paypalClientID = PAYPAL_SANDBOX ? PAYPAL_SANDBOX_CLIENT_ID : PAYPAL_PROD_CLIENT_ID;
        $this->paypalSecret = PAYPAL_SANDBOX ? PAYPAL_SANDBOX_CLIENT_SECRET : PAYPAL_PROD_CLIENT_SECRET;
    }
    
    private function getAccessToken(){
        $ch = curl_init();  
        curl_setopt($ch, CURLOPT_URL, $this->paypalAuthAPI);  
        curl_setopt($ch, CURLOPT_HEADER, false);  
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);  
        curl_setopt($ch, CURLOPT_POST, true);  
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  
        curl_setopt($ch, CURLOPT_USERPWD, $this->paypalClientID.":".$this->paypalSecret);  
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");  
        $auth_response = json_decode(curl_exec($ch)); 
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); 
        curl_close($ch);  
        
        if ($http_code != 200 && !empty($auth_response->error)) {  
            return ['error' => 'Error ' . $auth_response->error . ': ' . $auth_response->error_description];  
        } 
        
        if (empty($auth_response)) { 
            return ['error' => 'Auth Response is empty.']; // Return error array  
        } else { 
            return !empty($auth_response->access_token) ? $auth_response->access_token : ['error' => 'Access token is empty.'];
        }
    }


    public function validate($order_id){ 
        $accessToken = $this->getAccessToken();
        if(isset($accessToken['error'])){
            return $accessToken;
        }
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $this->paypalAPI.'/orders/'.$order_id); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);  
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Authorization: Bearer '. $accessToken));  
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET'); 
        $api_data = json_decode(curl_exec($ch), true); 
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);  
        curl_close($ch); 

        if ($http_code != 200 && !empty($api_data['error'])) {  
            return ['error' => 'Error ' . $api_data['error'] . ': ' . $api_data['error_description']];
        } 
    
        return !empty($api_data) && $http_code == 200 ? $api_data : ['error' => 'Empty API data or invalid HTTP code.'];
    }

    public function refund($transaction_id, $amount){
        $accessToken = $this->getAccessToken();
        if(isset($accessToken['error'])){
            return $accessToken;
        }

        $url = $this->paypalAPI.'/payments/captures/'.$transaction_id.'/refund';

        $headers = [
            "Content-Type: application/json",
            "Authorization: Bearer $accessToken",
        ];

        $postData = json_encode([
            'amount' => [
                'value' => $amount,
                'currency_code' => 'MYR'
            ]
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

        $response = curl_exec($ch);
        if (empty($response)) {
            return ['error' => 'No response from PayPal API'];
        } else {
            $jsonResponse = json_decode($response, true);
            return $jsonResponse;
        }
        curl_close($ch);
    }
}

?>