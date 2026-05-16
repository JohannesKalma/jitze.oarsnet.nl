<?php

$dbhost = "mysql03.hosting.widexs.nl";  // Mysql Database Host
$dbuser = "buurnet";                    // Mysql User
$dbpass = "qrqix";                      // Mysql Password
$dbname = "buurnet";

$dbcon = mysql_connect($dbhost,$dbuser,$dbpass);
$dbsel = mysql_select_db($dbname,$dbcon);


$sql = "select ipadres,inserttime,pagina from jitze_teller;";
$qry=mysql_query($sql);

while($result=mysql_fetch_assoc($qry))
{
  echo $result['ipadres'].';'.$result['inserttime'].';'.$result['pagina'].'<br>';
}

echo '<br><br><br><br>';

$sql = "SELECT ipadres, min(inserttime) AS mintime, max(inserttime) AS maxtime, count(*) AS aantal 
        FROM jitze_teller GROUP BY ipadres ORDER BY 3,4;";
$qry=mysql_query($sql);

while($result=mysql_fetch_assoc($qry))
{
  echo
$result['ipadres'].';'.$result['mintime'].';'.$result['maxtime'].';'.$result['aantal'].'<br>';
}
?>