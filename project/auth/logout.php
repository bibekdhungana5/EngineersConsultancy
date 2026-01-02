<?php
session_start();
session_destroy();
header("Location: /main/project/index.php");
exit;
