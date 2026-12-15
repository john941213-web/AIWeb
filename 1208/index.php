<html>
<body bgcolor=pink text=red>
<marquee><h1>承信車業</marquee>

<form action="" method="post">
	<p>車種<br>
	  DRG        (100000) <input type=checkbox name='DRG' value=1>
	  <img src=DRG.png width=500> <br>
	  MMBCU		 (110000) <input type=checkbox name='mmbcu' value=1>
	  <img src=mmbcu.png width=500> 
	  
	  <p>拉桿 (1700) <img src=apexx.png width=250><br>
	  <input type=radio name="拉桿" value="1" <label>1  </label>
	  <input type=radio name="拉桿" value="1" <label>2 </label>
	  <input type=radio name="拉桿" value="1" <label>3 </label>
	  
	  <p> <input type="submit" value="點我送出">

</form>

</body>
</html>

<?php
	error_reporting(0);
	$DRG = $_POST['DRG'];
	$mmbcu = $_POST['mmbcu'];
	$拉桿 = $_POST['拉桿'];
	$sum = 0;
	if($DRG) {echo " 您買了一輛DRG，恭喜! 恭喜!";  $sum += 10000;}
	if($mmbcu) {echo " 您買了一輛mmbcu， 恭喜!";  $sum += 11000;}
	if($拉桿) {echo " 您買了 $拉桿 ， 恭喜!";  $sum += $拉桿*1700;}
	if($DRG || $mmbcu) echo "總價= $sum ，從您的帳戶扣款，謝謝光臨!";
	else echo "至少要買一輛車";
?>
	