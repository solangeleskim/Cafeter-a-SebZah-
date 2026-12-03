<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

try {
    $json = file_get_contents('php://input');
    $datos = json_decode($json);

    if (!$datos || !isset($datos->paymentMethodId) || !isset($datos->cliente)) {
        throw new Exception('No se recibieron datos válidos.');
    }

    $paymentMethodId = $datos->paymentMethodId;
    $cliente = $datos->cliente; 

    if (!isset($_SESSION['total_a_pagar']) || $_SESSION['total_a_pagar'] <= 0) {
        throw new Exception('El carrito está vacío o el total es inválido.');
    }
    
    $total = $_SESSION['total_a_pagar']; 
    $montoEnCentavos = (int) round($total * 100);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.stripe.com/v1/payment_intents');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $parametros = http_build_query([
        'amount' => $montoEnCentavos,
        'currency' => 'mxn', 
        'payment_method' => $paymentMethodId,
        'confirm' => 'true',
        'automatic_payment_methods[enabled]' => 'true',
        'automatic_payment_methods[allow_redirects]' => 'never',
        'return_url' => 'http://localhost/tienda/gracias.html',
    ]);
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, $parametros);
    curl_setopt($ch, CURLOPT_USERPWD, STRIPE_SECRET_KEY . ':');

    $respuestaRaw = curl_exec($ch);

    if ($respuestaRaw === false) {
        throw new Exception('Error cURL: ' . curl_error($ch));
    }

    $codigoHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $respuesta = json_decode($respuestaRaw);

    if ($codigoHttp === 200 && isset($respuesta->id)) {
        if (isset($respuesta->status) && $respuesta->status === 'requires_action') {
            echo json_encode(['success' => false, 'requires_action' => true, 'client_secret' => $respuesta->client_secret]);
        } else {
            echo json_encode(['success' => true]);
        }
    } else {
        $mensajeError = isset($respuesta->error->message) ? $respuesta->error->message : 'Error al procesar el pago.';
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $mensajeError]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>