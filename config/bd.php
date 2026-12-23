<?php

// TNS_ADMIN (carpeta del wallet) y DB_PASSWORD se definen como variables de entorno.
$usuarios = [
    'admin_aralias' => ['user' => 'admin_aralias', 'pass' => getenv('DB_PASSWORD')],
    'SEGURIDAD'     => ['user' => 'SEGURIDAD',     'pass' => getenv('DB_PASSWORD')],
    'ADMINISTRADOR' => ['user' => 'ADMINISTRADOR', 'pass' => getenv('DB_PASSWORD')],
    'AUDITOR'       => ['user' => 'AUDITOR',       'pass' => getenv('DB_PASSWORD')],
];

define('USUARIO_ACTIVO', 'admin_aralias');
define('DB_USERNAME', $usuarios[USUARIO_ACTIVO]['user']);
define('DB_PASSWORD', $usuarios[USUARIO_ACTIVO]['pass']);
define('DB_TNS_NAME', 'lenguajesbd_high');
define('PKG',         'admin_aralias.FIDE_CONDOMINIO_PKG');

function getConnection() {
    $conn = oci_pconnect(DB_USERNAME, DB_PASSWORD, DB_TNS_NAME, 'UTF8');
    if (!$conn) {
        $error = oci_error();
        http_response_code(500);
        die(json_encode([
            'error'   => true,
            'mensaje' => 'Error de conexión: ' . $error['message']
        ]));
    }
    return $conn;
}