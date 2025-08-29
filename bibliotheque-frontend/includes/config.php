<?php
// Configuration de l'API
define('API_BASE_URL', 'http://localhost:3000/api');

// Fonction pour faire des appels à l'API
function callAPI($method, $url, $data = false, $token = null) {
    $curl = curl_init();
    
    $headers = [
        'Content-Type: application/json',
        'Accept: application/json'
    ];
    
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    
    switch ($method) {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);
            if ($data) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case "PUT":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
            if ($data) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case "DELETE":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
            break;
        default:
            if ($data) {
                $url = sprintf("%s?%s", $url, http_build_query($data));
            }
    }
    
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($curl, CURLOPT_TIMEOUT, 30);
    
    $result = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
    if (curl_error($curl)) {
        $error_msg = curl_error($curl);
        curl_close($curl);
        return ['error' => true, 'message' => "Erreur CURL: $error_msg", 'http_code' => $http_code];
    }
    
    curl_close($curl);
    
    // Debug
    error_log("API Call: $method $url");
    error_log("API Response Code: $http_code");
    error_log("API Response: " . substr($result, 0, 500));
    
    $response = json_decode($result, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['error' => true, 'message' => 'Réponse API non valide', 'raw_response' => $result, 'http_code' => $http_code];
    }
    
    if ($http_code >= 400) {
        return ['error' => true, 'message' => $response['message'] ?? 'Erreur API', 'http_code' => $http_code];
    }
    
    return $response;
}

// Démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>