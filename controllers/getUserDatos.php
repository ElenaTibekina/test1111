<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
    $errors = [];

    $required = ['nombre', 'apellido', 'telefono', 'email', 'mensaje'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $errors[$field] = "El campo $field es obligatorio";
        }
    }

    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "El correo electrónico no es válido";
    }

    if (empty($errors)) {
        $safeData = array_map('htmlspecialchars', $data);
        $message = "Gracias, {$safeData['nombre']}! Tu mensaje ha sido enviado correctamente.";
    }
} else {
    header("Location: contacto.php");
    exit;
}
