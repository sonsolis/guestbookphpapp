sudo tee /var/www/html/index.php >/dev/null <<'PHP'
<?php
   date_default_timezone_set('America/New_York');
   $who = htmlspecialchars($_GET['name'] ?? 'world');
?>

<!doctype html>
<html>
   <head><meta charset="utf-8"><title>Pi PHP Test</title></head>
   <body>
	   <h1>Hello, <?= $who ?>!</h1>
	   <p>Server Time: <?= date('Y-m-d H:i:s') ?></p>
      	   <form method="get">
               <input name="name" placeholder="Your name">
	       <button type="submit">Greet me</button>
           </form>
   </body>
</html>
