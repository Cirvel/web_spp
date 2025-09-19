<?php

session_start();

function loggedSession($header_res){
    if (!isset($_SESSION['id'])) {
        return header($header_res);
    }
}

?>