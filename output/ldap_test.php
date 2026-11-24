<?php

    $ldap_host = "ldap://192.168.14.156"; 
    $ldap_port = 389; 
    $ldap_user = "uid=juanbellenzier,ou=people,dc=mtess,dc=gov,dc=py"; 
    $ldap_password = "0Df52sp0EL1lk5yr"; 
    
    //juanbellenzier@mtess.gov.py
    
    
    $ldap_conn = ldap_connect($ldap_host, $ldap_port);

    if (!$ldap_conn) {
        die("Error: No se pudo conectar al servidor LDAP.");
    }

    
    ldap_set_option($ldap_conn, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ldap_conn, LDAP_OPT_REFERRALS, 0);

    
    if (@ldap_bind($ldap_conn, $ldap_user, $ldap_password)) {
        echo "OK conectado y autenticado usuario/contraseña!";
    } else {
        echo "Error en la autenticación LDAP: " . ldap_error($ldap_conn);
    }
    
    echo "<pre>";
    $search = ldap_search($ldap_conn, "dc=mtess,dc=gov,dc=py", "(uid=juanbellenzier)");
    $entries = ldap_get_entries($ldap_conn, $search);
    print_r($entries);
    echo "</pre>";

    
    ldap_close($ldap_conn);
?>