<?php 
    /* PayPal REST API configuration 
    * You can generate API credentials from the PayPal developer panel. 
    * See your keys here: https://developer.paypal.com/dashboard/ 
    */ 

    define('PAYPAL_SANDBOX', TRUE); //TRUE=Sandbox | FALSE=Production 
    define('PAYPAL_SANDBOX_CLIENT_ID', 'AYZJ0ij2N58UEo9X9C8O8INzsSdrMpQ2g3wwl_ok4uM1rxiARqYjMPR2HnJ4IKEedoOh4G3lYG-rnSZH'); 
    define('PAYPAL_SANDBOX_CLIENT_SECRET', 'EKw4eoR__8sM3IF72DhIEAnOXYN_9JHkKgxiyvas5I9SqkRm7d_NIZCb0JT0_QLt6Z32P49q5w3SjbBJ'); 
    define('PAYPAL_PROD_CLIENT_ID', 'Insert_Live_PayPal_Client_ID_Here'); 
    define('PAYPAL_PROD_CLIENT_SECRET', 'Insert_Live_PayPal_Secret_Key_Here'); 

    // PayPal API endpoints 
    if (PAYPAL_SANDBOX) {
        $paypalAuthAPI = 'https://api-m.sandbox.paypal.com/v1/oauth2/token';
        $paypalAPI = 'https://api-m.sandbox.paypal.com/v2/checkout/orders';
    } else {
        $paypalAuthAPI = 'https://api-m.paypal.com/v1/oauth2/token';
        $paypalAPI = 'https://api-m.paypal.com/v2/checkout/orders';
    }
?>
