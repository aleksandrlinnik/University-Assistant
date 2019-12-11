<?php
  $mysqli->set_charset("utf8");
  $sql = "SELECT * FROM `user-notification` WHERE `status`='1' AND `user`='$id' GROUP BY `date` DESC";
  $result_notif = $mysqli->query($sql);
  if ($result_notif->num_rows === 0) {
    //echo("Нет ничего");
  }else {
    echo("<h1>".$lang['index']['notification']."</h1>");
    while ($row_notif = $result_notif->fetch_assoc()){
      echo('<div class="messages">'.$row_notif['text'].'<br><div class="date">'.$row_notif['date'].'</div><a class="close" href="scripts/close_notification.php?id='.$row_notif['id'].'&user='.$id.'&token='.$token.'">'.$lang['index']['notification_close'].'</a></div>');
    }
  }
  $result_notif->free();
?>
