<?php

    session_start();
    unset($_SESSION['username']);
    unset($_SESSION['usertype']);
    unset($_SESSION['alert_shown']);

?>
<script>
    localStorage.clear(); 
    window.location.href = "login.php"; 
</script>