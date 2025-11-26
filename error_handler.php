<?php
function customErrorHandler($e) {
    // Log the detailed error message to a file.
    error_log($e->getMessage(), 3, 'errors.log');

    // Display a generic error message to the user.
    die('Se ha producido un error. Por favor, inténtelo de nuevo más tarde.');
}
?>