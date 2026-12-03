<?php
session_start();
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header('Location: index.php');
    exit();
}

$total = isset($_SESSION['total_a_pagar']) ? $_SESSION['total_a_pagar'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Pago</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; margin: 0; }
        .checkout-container { max-width: 500px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); box-sizing: border-box; }
        .resumen-pago { background: #e7f3ff; padding: 15px; border-radius: 5px; text-align: center; margin-bottom: 25px; }
        
        input, textarea, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 16px; font-family: sans-serif; }
        textarea { resize: vertical; min-height: 80px; }
        
        #card-element { padding: 15px; border: 1px solid #ccc; border-radius: 4px; background: white; margin-bottom: 25px; box-sizing: border-box; }
        #submit { background: #ffd814; width: 100%; padding: 15px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px; transition: background 0.2s; }
        #submit:hover { background: #f7ca00; }
        #submit:disabled { background: #e0e0e0; cursor: not-allowed; }
        #payment-message { margin-top: 15px; text-align: center; font-weight: bold; color: #d9534f; }
        h3 { margin-bottom: 15px; margin-top: 25px; }

        @media (max-width: 768px) {
            body { padding: 10px; }
            .checkout-container { padding: 20px; margin: 10px auto; width: 100%; }
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2 style="text-align: center; margin-top: 0;">Completar Pedido</h2>
    
    <div class="resumen-pago">
        <p style="margin: 0 0 5px 0; color: #555;">Total a pagar:</p>
        <h2 style="margin:0; color: #000;">MX$<?php echo number_format($total, 2); ?></h2>
    </div>

    <form id="payment-form">
        <h3>Datos de Envío</h3>
        <input type="text" id="nombre" placeholder="Nombre completo" required>
        <input type="email" id="correo" placeholder="Correo electrónico" required>
        <input type="tel" id="telefono" placeholder="Teléfono" required>
        <input type="text" id="direccion" placeholder="Dirección completa de envío" required>
        <textarea id="referencias" placeholder="Referencias de entrega (Opcional)"></textarea>

        <h3>Información de Pago</h3>
        <div id="card-element"></div>
        
        <button id="submit">Pagar MX$<?php echo number_format($total, 2); ?></button>
        <div id="payment-message"></div>
    </form>
</div>

<script>
  const stripe = Stripe('pk_test_51UgS553DNfMA3LuMPGzotCDTaDI0W4NRrACRJ1AVSrVJnF2Z0WplGmc9povSlwx9YDJp560wUU1QO1jdqt7re4f600Fsw7eomJ');
  const elements = stripe.elements();
 
  const style = {
    base: {
      fontSize: '16px',
      color: '#32325d',
      fontFamily: 'sans-serif',
      '::placeholder': {
        color: '#aab7c4',
      },
    },
    invalid: {
      color: '#fa755a',
      iconColor: '#fa755a',
    },
  };
  
  const card = elements.create('card', {style: style});
  card.mount('#card-element');

  const form = document.getElementById('payment-form');
  
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const submitBtn = document.getElementById('submit');
    submitBtn.disabled = true;
    submitBtn.innerText = 'Procesando pago...';

    const clienteDatos = {
        nombre: document.getElementById('nombre').value,
        correo: document.getElementById('correo').value,
        telefono: document.getElementById('telefono').value,
        direccion: document.getElementById('direccion').value,
        referencias: document.getElementById('referencias').value
    };

    const {paymentMethod, error} = await stripe.createPaymentMethod('card', card);
    
    if (error) {
        document.getElementById('payment-message').innerText = error.message;
        submitBtn.disabled = false;
        submitBtn.innerText = 'Pagar MX$<?php echo number_format($total, 2); ?>';
    } else {
       fetch('procesar_pago.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ paymentMethodId: paymentMethod.id, cliente: clienteDatos })
})
.then(async res => {
    const texto = await res.text();
    console.log('Respuesta del servidor:', texto);
    return JSON.parse(texto);
})
.then(data => {
    if (data.success) {
        window.location.href = "gracias.php";
    } else {
        document.getElementById('payment-message').innerText = "Error: " + data.error;
        submitBtn.disabled = false;
        submitBtn.innerText = 'Pagar';
    }
})
.catch(err => {
    document.getElementById('payment-message').innerText = "Error: " + err.message;
    submitBtn.disabled = false;
    submitBtn.innerText = 'Pagar';
});
    }
  });
</script>
</body>
</html>