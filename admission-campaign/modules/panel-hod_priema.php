<h1><?php echo($lang['index']['module_hodpriemma_header']); ?></h1>
<div class="conteiner">
  <?php
    $mysqli->set_charset("utf8");
    $sql = "SELECT * FROM `ac-specialties` WHERE status='1' AND `educational institution`=$educational_institution ORDER BY name";
    $result = $mysqli->query($sql);
    while ($row = $result->fetch_assoc()){
      $spec = $row['id'];
      $mysqli1 = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
      if($mysqli1->connect_errno){
        header("Location: 500.php");
        exit;
      }
      $mysqli1->set_charset("utf8");
      $sql1 = "SELECT COUNT(id) FROM `dossier` WHERE `status`='1' AND `1_prioritet`='$spec' GROUP BY `1_prioritet`";
      if(!$result1 = $mysqli1->query($sql1)){
        header("Location: 500.php");
        exit;
      }
      if ($result1->num_rows === 0) {
        $real = 0;
      }
      $row1 = $result1->fetch_assoc();
      if($row1['COUNT(id)'] == "")
        $real = "0";
      else
        $real = $row1['COUNT(id)'];
      $result1->free();
      $mysqli1->close();

      if($real != 0)
        $proc = (100 * $real) / $row['budgetary-place'];
      else
        $proc = 0;
      $proc = round($proc, 2);

      echo('<div class="special">
      <div class="name">');
      echo($row['name']);
      echo('</div>
      <div class="real">');
      echo($real);
      echo('</div>
        <div class="fact">'.$lang['index']['module_hodpriemma_iz'].' ');
      echo($row['budgetary-place']);
      echo('</div>
        <div class="proc-all">
          <div class="proc" style="width:');
      echo("$proc");
      echo('%"></div>
        </div>
        <div class="name">');
      echo("$proc");
      echo('%</div>
      </div>');
    }
    $result->free();
  ?>
</div>
