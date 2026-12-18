<?php

$gmail = 'notificaciones.projectmanager@gmail.com';

$appPassword = 'mertcudgmofwfnqu';

return [
    'email' => $gmail,

    'nombre' => 'Sistema de Gestión de Proyectos',

    'dsn' => 'smtp://' .
        rawurlencode($gmail) . ':' .
        rawurlencode($appPassword) .
        '@smtp.gmail.com:587'
];
