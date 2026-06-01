<?php

    session_start();
    session_destroy();
    header("Location: ../index.php");
    exit();
//Vai ser usado para levar o usuário de volta para a tela inicial de login 
?>