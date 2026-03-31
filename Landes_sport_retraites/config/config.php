<?php
session_start();

function isconnect() {
    if (isset($_SESSION["connection"]) && $_SESSION["connection"] == true) {
        return true;
    }
    return false;
}