<?php
function menu()
{
?>

      <IMG src="./img/wit.gif" width="1" height="500" align="left" border="0">
      <?php
        if ($_SERVER["SCRIPT_NAME"] == '/oarsnet.nl/jitze/index.php')
        {
      ?>
          <IMG src="img/wit.gif" width="200" height="90" border="0">
      <?php  }
        else
             {
       ?>
       <a href=".">
 <IMG src="./img/jitze_top2.png" width="150" height="90" align="left" border="0">
 </a>
       <?php
       }
      ?>

      <a href="./geboarte.php" onMouseover="afbeeldingAan('afbeelding01')" onMouseout="afbeeldingUit('afbeelding01')"><!--geboorte--><img src="img/text2421.jpg" border="0" name="afbeelding01"></a>

      <a href="./namme.php" onMouseover="afbeeldingAan('afbeelding02')" onMouseout="afbeeldingUit('afbeelding02')"><!--leppel--><img src="img/text2429.jpg" border="0" name="afbeelding02"></a>

      <a href="./leppel.php" onMouseover="afbeeldingAan('afbeelding03')" onMouseout="afbeeldingUit('afbeelding03')"><!--namme--> <img src="img/text2437.jpg" border="0" name="afbeelding03"></a>

      <a href="./fotos.php" onMouseover="afbeeldingAan('afbeelding04')" onMouseout="afbeeldingUit('afbeelding04')"><!--fotos--><img src="img/text2445.jpg" border="0" name="afbeelding04"></a>

      <!--weblog mem weblog.php<br>-->
      Jitze Jakob Kalma
<?php
}
?>
