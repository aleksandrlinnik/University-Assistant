<?php
  require_once 'bd.php';

  SetCookie("UA_AC_style", "2", time()+60*60*24*30, "/", "");
  header("Location: $serverURL/admission-campaign/index.php");
?>
