<h1><?php echo($lang['index']['module_lastcase_header']); ?></h1>
<div class="conteiner">
  <div class="block">
    <table border-spacing="0px">
      <tr>
        <th width="62px"></th>
        <th width="150px"><?php echo($lang['index']['module_lastcase_number']); ?></th>
        <th><?php echo($lang['index']['module_lastcase_status']); ?></th>
        <th><?php echo($lang['index']['module_lastcase_name']); ?></th>
        <th><?php echo($lang['index']['module_lastcase_date']); ?></th>
        <th><?php echo($lang['index']['module_lastcase_form']); ?></th>
        <th><?php echo($lang['index']['module_lastcase_1prior']); ?></th>
        <th><?php echo($lang['index']['module_lastcase_click']); ?></th>
      </tr>
      <?php
        $mysqli->set_charset("utf8");
        $sql = "SELECT `dossier`.`id` AS `id_dossier`, `ac-entrants`.`id` AS `id_ac_entrants`, `dossier`.`form_education`, `dossier`.`status`, `dossier`.`educational_institution`, `ac-entrants`.`surname`, `ac-entrants`.`name`, `ac-entrants`.`patronymic`, `dossier`.`added`, `dossier`.`1_prioritet` FROM `ac-entrants` INNER JOIN `dossier` ON `ac-entrants`.`id` = `dossier`.`ac-entrants` AND `dossier`.`educational_institution` = $educational_institution AND `dossier`.`status` != '0' GROUP BY `dossier`.`added` DESC LIMIT 10";
        $result = $mysqli->query($sql);
        while ($row = $result->fetch_assoc()){
          echo('<tr class="tr">
            <td><div class="img" style="background-image: url(');
          echo("$serverURL/server/AC_entrants/$row[id_ac_entrants].png");
          echo(');"></div></td>
            <td>');
          echo($row['id_dossier']);
          echo('</td>
            <td>');
          if($row['status'] == 1)
            $row['status_name'] = $lang['index']['module_lastcase_statusname_1'];
          if($row['status'] == 2)
            $row['status_name'] = $lang['index']['module_lastcase_statusname_2'];
          echo('<div class="');
          echo("status_$row[status]");
          echo('">');
          echo($row['status_name']);
          echo('</div></td>
              <td>');
          echo("$row[surname] $row[name] $row[patronymic]");
          echo('</td>
                        <td>');
          echo("$row[added]");
          echo('</td>
                        <td>');
          if($row['form_education'] == 1)
            $row['form_education_name'] = $lang['index']['module_lastcase_formeducation_1'];
          if($row['form_education'] == 2)
            $row['form_education_name'] = $lang['index']['module_lastcase_formeducation_2'];
          if($row['form_education'] == 3)
            $row['form_education_name'] = $lang['index']['module_lastcase_formeducation_3'];
          echo('<div class="');
          echo("form-education-$row[form_education]");
          echo('">');
          echo("$row[form_education_name]");
          echo('</div></td>
                        <td>');
          $pr = $row['1_prioritet'];
          echo file_get_contents("$serverURL/admission-campaign/scripts/table_data.php?table=ac-specialties&data=name&box=id&id=$pr");
          echo('</td>
                        <td><a href="dossier.php?id=');
          echo("$row[id_dossier]");
          echo('" class="button">'.$lang['index']['module_lastcase_button'].'</a></td>
                      </tr>');
        }
        $result->free();
      ?>

    </table>
  </div>
</div>
