<?php
require_once 'functions/indexfunctions.php';
echo render_header('Home');
?>

<!-- include jQuery library for slideshow plugin --->
<script type="text/javascript" src="jquery.min.js"></script>
<!-- include Cycle plugin -->
<script type="text/javascript" src="jquery.cycle.all.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('.slideshow').cycle({
		fx: 'fade,scrollUp,shuffle' // choose your transition type, ex: fade, scrollUp, shuffle, etc...  http://www.malsup.com/jquery/cycle/options.html for options
	});
});
</script>


<div id="ARNav-Home"> <a href="<?php echo $url; ?>index.php" onmouseover="MM_nbGroup('over','ARNav-Home','images/ARNav_Home_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Home','',1)"><img src="images/ARNav_Home_MO.gif" name="ARNav-Home" height="34" width="100"></a></div>
<div id="ARNav-Store"> <a href="<?php echo $url; ?>cart/index.php" onmouseover="MM_nbGroup('over','ARNav-Store','images/ARNav_Store_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Store','',1)"><img src="images/ARNav_Store.gif" name="ARNav-Store" height="34" width="102"></a></div>
<div id="ARNav-Retailers"> <a href="<?php echo $url; ?>retailers.php" onmouseover="MM_nbGroup('over','ARNav-Retailers','images/ARNav_Retailers_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Retailers','',1)"><img src="images/ARNav_Retailers.gif" name="ARNav-Retailers" height="34" width="130"></a></div>
<div id="ARNav-Partners"> <a href="<?php echo $url; ?>partners.php" onmouseover="MM_nbGroup('over','ARNav-Partners','images/ARNav_Partners_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Partners','',1)"><img src="images/ARNav_Partners.gif" name="ARNav-Partners" height="34" width="120"></a></div>
<div id="ARNav-Resources"> <a href="<?php echo $url; ?>resources.php" onmouseover="MM_nbGroup('over','ARNav-Resources','images/ARNav_Resources_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Resources','',1)"><img src="images/ARNav_Resources.gif" name="ARNav-Resources" height="34" width="132"></a></div>
<div id="ARNav-BodyCol1">
<div style="width: 720px !important; width: 740px; height: 244px !important; height: 264px; border: 10px solid #EFEFEF; overflow:hidden;">
 	<div class="slideshow">			<!-- This is the list of files used by the slideshow script --->    
		<img src="images/img/roamerARcarStick_004.jpg" />
		<img src="images/img/Bike-Hike100.jpg" />
		<img src="images/img/Caples_Lake-102009.jpg" />
		<img src="images/img/combologo.jpg" />
		<img src="images/img/mapcompass.jpg" />
		<img src="images/img/ARNavlogoweb_003.jpg" />
		<img src="images/img/surveymarker.jpg" />
	</div>
</div>
	<div>
		<div id="ARNav-BodyCol1Bot">
			<table id="ARNav-BodyCol1Bot" style=" border: 0px solid #EFEFEF; border-collapse:collapse; padding: 0px;">
				<tr id=ARNav-BodyText>
					<td style="border: 10px solid #EFEFEF; width: 200px; padding: 10px;"><h3>Our Unique Products</h3><li><a href="<?php echo $url; ?>brar.php" target="" >Basic Roamer AR</a></li><li><a href="<?php echo $url; ?>rotating_mapholder.php" target="" >Rotating Map Holder</a></li><li><a href="<?php echo $url; ?>nav_challenge.php" target="" >Navigation Challenge Books</a></li><li><a href="<?php echo $url; ?>waterproof_ped.php" target="" >Waterproof Pedometer</a></li><li><a href="<?php echo $url; ?>gelladder.php" target="" >Gel Ladder</a></li></td>
					<td style="border: 10px solid #EFEFEF; width: 200px; padding: 10px;"><h3>Coaching</h3><a href="coaching.php" target=""><li>Adventure Racing</li><li>Multi-Sport</li><li>Triathlon</li><li>Cycling</li></a><br><h3>Training/Certification</h3><li><a href="trainingclass.php" target="" >Navigation Classes<br>Basic, Intermediate, Advanced</a></li><li>Military Navigation<br>Pre Deployment Refresher Class</li></td>
					<td style="border: 10px solid #EFEFEF; width: 200px; padding: 10px;"><h3>Consulting</h3><a href="consulting.php" target=""><li>Course Design</li></a></td>
				</tr>
			</table>
		</div>
	</div>
</div>
<div id="ARNav-BodyCol2">
	<div style=" font-size: x-small; border: 10px solid #EFEFEF; height:448 !important; height:488; padding: 10px;">
		<table>
			<tr>
				<td style="width: 180px;">
					<?php 
					//	echo render_events_from_xml();
					?>
				</td>
			</tr>
			<tr>
				<td>
					<h3><a href="<?php echo $url; ?>challenge_answers.php" >*Click Here for Navigation Challenge Answers*</a></h3>
				</td>
			</tr>
		</table>
	</div>
</div>

<div id="ARNav-ContactUs"> <a href="<?php echo $url; ?>contact.php" onmouseover="MM_nbGroup('over','ARNav-ContactUs','images/ARNav_ContactUs_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-ContactUs','',1)"><img src="images/ARNav_ContactUs.gif" name="ARNav-ContactUs" height="35" width="124"></a></div>
<div id="ARNav-Team"> <a href="<?php echo $url; ?>team.php" onmouseover="MM_nbGroup('over','ARNav-Team','images/ARNav_Team_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-Team','',1)"><img src="images/ARNav_Team.gif" name="ARNav-Team" height="35" width="80"></a></div>
<div id="ARNav-News"> <a href="<?php echo $url; ?>news.php" onmouseover="MM_nbGroup('over','ARNav-News','images/ARNav_News_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-News','',1)"><img src="images/ARNav_News.gif" name="ARNav-News" height="35" width="80"></a></div>
<div id="ARNav-AboutUs"> <a href="<?php echo $url; ?>about.php" onmouseover="MM_nbGroup('over','ARNav-AboutUs','images/ARNav_AboutUs_MO.gif','',1)" onmouseout="MM_nbGroup('out')" onclick="MM_nbGroup('down','group1','ARNav-AboutUs','',1)"><img src="images/ARNav_AboutUs.gif" name="ARNav-AboutUs" height="35" width="115"></a></div>

<?php echo render_footer(); ?>

