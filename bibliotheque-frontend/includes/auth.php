<?php
include_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}

// Vérifier le rôle de l'utilisateur
if (!function_exists('isBibliothecaire')) {
    function isBibliothecaire() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'bibliothecaire';
    }
}

// Vérifier le rôle de l'utilisateur
if (!function_exists('isEtudiant')) {
    function isEtudiant() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'etudiant';
    }
}

// Rediriger si non connecté
if (!function_exists('redirectIfNotLoggedIn')) {
    function redirectIfNotLoggedIn() {
        if (!isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }
}

// Rediriger si non bibliothécaire
if (!function_exists('redirectIfNotBibliothecaire')) {
    function redirectIfNotBibliothecaire() {
        redirectIfNotLoggedIn();
        if (!isBibliothecaire()) {
            header('Location: dashboard.php');
            exit();
        }
    }
}

// Rediriger si non étudiant
if (!function_exists('redirectIfNotEtudiant')) {
    function redirectIfNotEtudiant() {
        redirectIfNotLoggedIn();
        if (!isEtudiant()) {
            header('Location: dashboard.php');
            exit();
        }
    }
}
?>