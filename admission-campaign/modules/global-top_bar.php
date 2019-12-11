<top-bar>
  <a href="index.php" class="logo">
    <div class="service">UA:</div>
    <div class="name"><?php echo($lang['menu']['header_name']); ?></div>
  </a>
  <div class="search">
    <form action="dossier.php" method="get">
      <p><input value="" placeholder="<?php echo($lang['menu']['search_box']); ?>" type="text" name="id"></p>
    </form>
  </div>
  <a class="login" href="settings.php">
    <div class="photo" style="background-image: url(<?php echo($photo); ?>);"></div>
    <div class="user-name"><?php echo("$name $surname"); ?></div>
  </a>
</top-bar>
