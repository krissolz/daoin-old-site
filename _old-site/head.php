<?php
include 'pin.php'; 
$actual_link = urldecode('http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"]);
?>
<!DOCTYPE html>
<html lang="bg">
<head>
<title><?php  if(isset($titleDescription)) echo $titleDescription;
elseif(isset($description)) echo $description;
else echo 'Най-доброто от У ШУ, Чи Гун и мистицизъм в българският интернет.'; ?></title>
<meta name="verify-v1" content="bpg1SFKvq49Lpo192V0Yncq0PwfZ9bKe9LaLzhEFKW8=" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="language" content="bulgarian" />
<meta name="description" content="<?= !empty($description) ? $description : 'Най-доброто от У ШУ, Чи Гун и мистицизъм в българският интернет.'?>" />
<meta name="keywords" content="<?= !empty($keywards) ? $keywards : 'най-доброто, у шу, чи гун, мистицизъм'?>" />
<meta name="content-language" content="bulgarian" />
<meta name="DC.title" content="<?php  if(isset($description)) echo $description; ?>" />
<meta name="geo.region" content="BG-23" />
<meta name="geo.placename" content="Sofia" />
<meta name="geo.position" content="42.69;23.32" />
<meta name="ICBM" content="42.69, 23.32" />
<?php  echo (  ( isset($canonical) && intval( strpos($actual_link, '.php') ) )? '' : ($canonical ?? '') ); ?>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="s.css" rel="stylesheet" type="text/css" />
<link rel="shortcut icon" type="image/x-icon" href="//daoin.com/favicon.ico" />

<!--[if lt IE 9]>
<script src="//html5shim.googlecode.com/svn/trunk/html5.js" type="text/javascript"></script>
<script src="//css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
<![endif]-->

<?php 

if(isset($openGraph)) echo $openGraph;

?>
</head>


<body class="hBG">
<!--header -->

<table class="container" align="center" cellspacing="0">
  <tr align="left"> 
    <td valign="top" class="lang" colspan="2">
		
		<?php if($_GET['id'] == $pin){?><!-- html --><?php } else { ?><!-- html --><?php  } ?>	
		<ul id="languages">
			<!-- <li title="Google translation" onclick="$h('langList');">En Ru Es De Fr Cn</li> -->
			<li>
				<ul id="langList">
					<li><a href="https://daoin-com.translate.goog/?_x_tr_sl=bg&amp;_x_tr_tl=en&amp;_x_tr_hl=bg&amp;_x_tr_pto=wapp" rel="nofollow">En</a></li>
					<li><a href="https://daoin-com.translate.goog/?_x_tr_sl=bg&amp;_x_tr_tl=ru&amp;_x_tr_hl=bg&amp;_x_tr_pto=wapp" rel="nofollow">Ru</a></li>
					<li><a href="https://daoin-com.translate.goog/?_x_tr_sl=bg&amp;_x_tr_tl=es&amp;_x_tr_hl=bg&amp;_x_tr_pto=wapp" rel="nofollow">Es</a></li>
					<li><a href="https://daoin-com.translate.goog/?_x_tr_sl=bg&amp;_x_tr_tl=de&amp;_x_tr_hl=bg&amp;_x_tr_pto=wapp" rel="nofollow">De</a></li>
					<li><a href="https://daoin-com.translate.goog/?_x_tr_sl=bg&amp;_x_tr_tl=fr&amp;_x_tr_hl=bg&amp;_x_tr_pto=wapp" rel="nofollow">Fr</a></li>
					<li><a href="https://daoin-com.translate.goog/?_x_tr_sl=bg&amp;_x_tr_tl=zh-CN&amp;_x_tr_hl=bg&amp;_x_tr_pto=wapp" rel="nofollow">Cn</a></li>
				</ul>
			</li>
		</ul>
		
		</td>
  </tr>
  <tr>
	<td width="530" align="left">
		<h1><a href="/<?php if($_GET['id'] == $pin) echo 'index.php?id='.$pin?>" class="subh">У ШУ, Чи Гун и мистицизъм</a> - най-доброто в българският интернет</h1>
	</td>
    <td class="date"> 
       <noscript>
	  	<?php
			$m = date("M", time());
			switch($m){
			case "Jan":
			$bg = "Ян";
			break;
			case "Feb":
			$bg = "Фев";
			break;
			case "Mar":
			$bg = "Март";
			break;
			case "Apr":
			$bg = "Апр";
			break;
			case "May":
			$bg = "Май";
			break;
			case "Jun":
			$bg = "Юни";
			break;
			case "Jul":
			$bg = "Юли";
			break;
			case "Aug":
			$bg = "Авг";
			break;
			case "Sep":
			$bg = "Сеп";
			break;
			case "Oct":
			$bg = "Окт";
			break;
			case "Nov":
			$bg = "Ноем";
			break;
			case "Dec":
			$bg = "Дек";
			break;
			default:
			$bg = $m;
			break;
			}
			echo $bg;
			echo date(" d Y", time());
		?>
	  </noscript>
	  <span class="pr">
			<script type="text/javascript" src="/js/m.js"></script>
			<span class="hint">лунна фаза</span>
		</span>
    </td>
  </tr>
</table>
<br />
