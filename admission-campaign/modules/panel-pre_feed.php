<h1>Предварительная подача документов</h1>
<div class="conteiner">
  <div class="block">
    <table border-spacing="0px">
      <tr>
        <th width="62px"></th>
        <th>ФИО</th>
        <th>Дата внесения информации</th>
        <th>Действия</th>
      </tr>
      <?php
        $mysqli->set_charset("utf8");
        $sql = "SELECT `id`, `status`, `added`, `surname`, `name`, `patronymic` FROM `ac-entrants` WHERE `status`='0' GROUP BY `surname` DESC LIMIT 10";
        $result = $mysqli->query($sql);
        while ($row = $result->fetch_assoc()){
          echo('<tr class="tr">
            <td><div class="img" style="background-image: url(');
          echo("$serverURL/server/AC_entrants/$row[id].png");
          echo(');"></div></td>
            <td>');
          echo("$row[surname] $row[name] $row[patronymic]");
          echo('</td>
                        <td>');
          echo("$row[added]");
          echo('</td>
                        <td><a href="');
          echo("$row[id]");
          echo('" class="button">Проверить данные</a></td>
                                    </tr>');
        }
        $result->free();
      ?>
    </table>
  </div>
</div>
