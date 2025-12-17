<?php
session_start();

// JavaScript for confirmation popup
echo '
<script>
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "../login/login1.php";
    } else {
        window.history.back();
    }
</script>
';

?>