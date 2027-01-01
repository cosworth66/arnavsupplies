<?php require_once 'functions/functions.php';
echo render_header('Contact');

?>
<script src='https://www.google.com/recaptcha/api.js'></script>
<div id="ARNav-Home"> <a href="<?php echo $url; ?>index.php" onmouseover="MM_nbGroup('over','ARNav-Home','images/ARNav_Home_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Home','',1)"><img src="images/ARNav_Home.gif" name="ARNav-Home" height="34" width="100"></a></div>
<div id="ARNav-Store"> <a href="<?php echo $url; ?>cart/index.php" onmouseover="MM_nbGroup('over','ARNav-Store','images/ARNav_Store_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Store','',1)"><img src="images/ARNav_Store.gif" name="ARNav-Store" height="34" width="102"></a></div>
<div id="ARNav-Retailers"> <a href="<?php echo $url; ?>retailers.php" onmouseover="MM_nbGroup('over','ARNav-Retailers','images/ARNav_Retailers_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Retailers','',1)"><img src="images/ARNav_Retailers.gif" name="ARNav-Retailers" height="34" width="130"></a></div>
<div id="ARNav-Partners"> <a href="<?php echo $url; ?>partners.php" onmouseover="MM_nbGroup('over','ARNav-Partners','images/ARNav_Partners_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Partners','',1)"><img src="images/ARNav_Partners.gif" name="ARNav-Partners" height="34" width="120"></a></div>
<div id="ARNav-Resources"> <a href="<?php echo $url; ?>resources.php" onmouseover="MM_nbGroup('over','ARNav-Resources','images/ARNav_Resources_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Resources','',1)"><img src="images/ARNav_Resources.gif" name="ARNav-Resources" height="34" width="132"></a></div>
<div id="ARNav-BodyFull" >
<div id="ARNav-BodyText"><h2><a name="contact"></a>Contact AR Navigation Supplies, Inc.</h2>
	<form action="contact.php" method="post" enctype="multipart/form-data">
        	<div class="captcha_wrapper">
			<div class="g-recaptcha" data-sitekey="6Le90rgqAAAAABNe3S-4dgma1920t0iZJPP06SAk"></div>
		</div>
		<button type="submit" id="send_message">Reveal Contact Info</button>
	</form>
<?php
	if (isset($_POST['g-recaptcha-response'])) {
		$response = $_POST["g-recaptcha-response"];
	}
	else { $response = ""; }
        $recaptchaurl = 'https://www.google.com/recaptcha/api/siteverify';
        $data = array(
                'secret' => '6Le90rgqAAAAAG93HMZvPzYy-2T1yC_pKZPUodL0',
                'response' =>  $response
        );
        $options = array(
                'http' => array (
                        'method' => 'POST',
			'header' =>
       				'Content-Type: application/x-www-form-urlencoded\r\n',
                        'content' => http_build_query($data)
                )
        );
        $context  = stream_context_create($options);
        $verify = file_get_contents($recaptchaurl, false, $context);
        $captcha_success=json_decode($verify);
        if ($captcha_success->success==false) {
                echo "<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(Click Button to Reveal Contact Info)</p>";
        } else if ($captcha_success->success==true) {
                echo "<h2><p>E-Mail: info@arnavsupplies.com</p><p>Phone: 1-408-420-3883</p></h2>";
        }
?>
</div>
</div>
<div id="ARNav-ContactUs"> <a href="<?php echo $url; ?>contact.php" onmouseover="MM_nbGroup('over','ARNav-ContactUs','images/ARNav_ContactUs_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-ContactUs','',1)"><img src="images/ARNav_ContactUs_MO.gif" name="ARNav-ContactUs" height="35" width="124"></a></div>
<div id="ARNav-Team"> <a href="<?php echo $url; ?>team.php" onmouseover="MM_nbGroup('over','ARNav-Team','images/ARNav_Team_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Team','',1)"><img src="images/ARNav_Team.gif" name="ARNav-Team" height="35" width="80"></a></div>
<div id="ARNav-News"> <a href="<?php echo $url; ?>news.php" onmouseover="MM_nbGroup('over','ARNav-News','images/ARNav_News_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-News','',1)"><img src="images/ARNav_News.gif" name="ARNav-News" height="35" width="80"></a></div>
<div id="ARNav-AboutUs"> <a href="<?php echo $url; ?>about.php" onmouseover="MM_nbGroup('over','ARNav-AboutUs','images/ARNav_AboutUs_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-AboutUs','',1)"><img src="images/ARNav_AboutUs.gif" name="ARNav-AboutUs" height="35" width="115"></a></div>
<?php echo render_footer(); ?>
