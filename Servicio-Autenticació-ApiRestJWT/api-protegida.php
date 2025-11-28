<?php
header('Content-Type: application/json');

// --- CÓDIGO DEL PROFESOR (VALIDACIÓN) ---
$headers = getallheaders();

if (!isset($headers["Authorization"])) {
    http_response_code(401);
    echo json_encode(["error" => "Falta token"]);
    exit;
}

$auth = $headers["Authorization"];
$jwt = str_replace("Bearer ", "", $auth);
$partes = explode(".", $jwt);

if (count($partes) !== 3) {
    http_response_code(401);
    echo json_encode(["error" => "Token malformado"]);
    exit;
}

list($headerB64, $payloadB64, $signatureB64) = $partes;

$payloadJson = base64_decode(strtr($payloadB64, '-_', '+/'));
$payload = json_decode($payloadJson, true);

if ($payload["exp"] < time()) {
    http_response_code(401);
    echo json_encode(["error" => "Token caducado"]);
    exit;
}

$secret = "MI_SECRETO_SUPER_SEGURO";
$firmaEsperada = rtrim(strtr(base64_encode(
    hash_hmac('sha256', "$headerB64.$payloadB64", $secret, true)
), '+/', '-_'), '=');

if (!hash_equals($firmaEsperada, $signatureB64)) {
    http_response_code(401);
    echo json_encode(["error" => "Firma inválida"]);
    exit;
}

// --- FIN CÓDIGO PROFESOR / INICIO RESPUESTA TAREA ---

// Si llega aquí, el token es válido. Devolvemos JSON de bienvenida.
echo json_encode([
    "mensaje" => "Acceso autorizado",
    "usuario" => $payload['username'], // Dato extraído del token
    "hora" => date('H:i:s')
]);
?>