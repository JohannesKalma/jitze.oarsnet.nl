<?php
include 'lib/header.php';
include 'lib/database.php';
include ('lib/menu.php');
?>

    <div class="menu">
       <?php menu(1); ?>
    </div>

    <div class="content">
       <IMG src="img/wit.gif" width="1" height="500" align="right" border="0">
       <table><tr>
       	                            <td valign="middle" align="center">
	                                <object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,0,0" width="710" height="500" align="middle">
                                          <param name="movie" value="viewer.swf">
	                                      <param name="quality" value="high">
	                                      <param name="scale" value="noscale">
	                                      <param name="bgcolor" value="#ffffff">
	                                      <embed src="viewer.swf" width="710" height="500" align="middle" quality="high" scale="noscale"  bgcolor="#ffffff" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer">
	                                </object>
	                            </td>
	                            </tr><tr>
	                            <td align="right" valign="top" style="color : #5971ad; font-size : 70%; ">	                    Created with 
	                    <a href="http://www.digikam.org" target="_blank" style="color : #5971ad; text-decoration : none;">digiKam</a></td>
	                    </tr>
</table>	                    
    </div>



<?php
  include ('lib/footer.php');
?>
</tr>