<?php
session_start();
session_destroy();
header(header: "Location: signin.php");
exit();