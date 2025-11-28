<?php
header('Content-Type: application/json');

// 1. Recibir JSON
$input = json_decode(file_get_contents("php://input"), true);
$username = $input["username"] ?? '';
$password = $input["password"] ?? '';

// 2. ARRAY DE USUARIOS (Requisito de la Tarea)
$usuarios = [
    ["username" => "admin", "password" => "1234"],
    ["username" => "user", "password" => "abcd"]
];

// 3. Validar credenciales
$usuarioValido = false;
foreach ($usuarios as $user) {
    if ($user['username'] === $username && $user['password'] === $password) {
        $usuarioValido = true;
        break;
    }
}

if (!$usuarioValido) {
    http_response_code(401);
    echo json_encode(["error" => "Credenciales incorrectas"]);
    exit;
}

// --- AQUI EMPIEZA EL CÓDIGO DEL PROFESOR (GENERACIÓN JWT) ---

// HEADER
$header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
$headerB64 = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');

// PAYLOAD (Modificado para guardar el username)
$payload = json_encode([
    "username" => $username, // Guardamos el usuario, no el email
    "iat" => time(),
    "exp" => time() + 3600
]);
$payloadB64 = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');

// FIRMA
$secret = "MI_SECRETO_SUPER_SEGURO";
$signature = hash_hmac('sha256', "$headerB64.$payloadB64", $secret, true);
$signatureB64 = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

// TOKEN FINAL
$jwt = "$headerB64.$payloadB64.$signatureB64";

echo json_encode(["token" => $jwt]);
?>