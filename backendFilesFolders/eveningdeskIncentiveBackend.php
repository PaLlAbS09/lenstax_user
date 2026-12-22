<?php
    if(isset($_GET['value']) && $_GET['value'] != "") 
    {
        $userId = trim($_GET['value']);

        $url = 'https://devsystem.eveningdesk.in/backendFilesFolders/incentiveRecivedLenstax';
        
        $data = array(
            'user_id' => $userId,
        );

        file_put_contents('debug_request_data.txt', json_encode($data) . "\n", FILE_APPEND);

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        $response = curl_exec($ch);

        if ($response === false) 
        {
            file_put_contents('debug_curl_error.txt', 'cURL Error: ' . curl_error($ch) . "\n", FILE_APPEND);
        } 
        else 
        {
            file_put_contents('debug_raw_response.txt', "Response from Server B: " . $response . "\n", FILE_APPEND);

            $decodedResponse = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE) 
            {
                if (isset($decodedResponse['status']))
                {
                    if($decodedResponse['status'] == 'Success') 
                    {
                        echo '1';
                    } 
                    else if($decodedResponse['status'] == 'Error') 
                    {
                        echo '2';
                    }
                }
                else 
                {
                    echo '0'; 
                }
            } 
            else 
            {
                echo 'Invalid JSON response from Server B. Response: ' . $response;
                file_put_contents('debug_json_error.txt', 'JSON Error: ' . json_last_error_msg() . "\n", FILE_APPEND);
            }
        }

        curl_close($ch);
    }
?>