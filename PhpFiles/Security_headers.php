<?php
header("X-Frame-Options: DENY");  
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: no-referrer");
header("Content-Security-Policy: frame-ancestors 'none';");

?>