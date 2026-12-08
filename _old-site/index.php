<?php 
	include "header.php"; 
?>
<!--/header -->

<!--content -->
<table class="container" align="center" cellpadding="0" cellspacing="0">
<tr> 
<td class="txtCll">
<!-- left -->

<!-- theory -->

<fieldset class="b">
<legend><strong>теория</strong></legend>

<ul class="scrl">

<li class="title"><h2>чи гун:</h2></li>

<!-- <li><a href="https://daoin.com/calendar.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/матерял от акаемия Ханлин/"><strong>Китайски календар <?=date("Y")?>г.</strong></a></li> -->

<li><a href="/sanbao.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Tрите съкровища на Даоската вътрешна алхимия" class="new"><strong>Tрите Даоски съкровища - 三宝</strong></a><sup class="comt">(new)</sup></li>
<li><a href="/daoyin.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Даоин - Изкуството за регулиране на тялото, дишането и ума" class="new"><strong>Даоин - (Dǎoyǐn / 导引)</strong></a><sup class="comt">(new)</sup></li>
<li><a href="/zhang-sanfeng.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Послание за дълголетие и вътрешно усъвършенстване на Джан Санфънг (張三丰 / Zhāng Sānfēng)" class="new"><strong>Послание за дълголетие и вътрешно усъвършенстване</strong></a><sup class="comt">(new)</sup></li>

<li><a href="chigun2.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/Матерял от Акаемия Ханлин/">Чи Гун</a></li>
<li><a href="chigun.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Мисловно упражнение /Матерял от Акаемия Ханлин/">У Вей (<strong>медитация</strong>)</a></li>
<li><a href="practicing_meditation.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Практикуване на медитация - Дзин Дзуо (спокойно седене) /Матерял от Акаемия Ханлин/"><strong>Практикуване на медитация  <br /> Дзин Дзуо (медитация)</strong></a></li>

<li><a href="https://daoin.com/wuxing.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Китайската теория на Петте елемента">Петте Eлемента</a></li>

<?php if($_GET['id'] == $pin or true){?>
<li><a href="https://daoin.com/fiveorgans.php?id=<?=$pin?>" title="/Матерял от Акаемия Ханлин/">Петте органа</a></li>
<?php }?>

<li><a href="https://daoin.com/shun.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/Матерял от Тайдзицюан Център Ба Лин/">Регулиране на духа</a></li>
<li><a href="https://daoin.com/12-heavenly-star-points<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Ода за 12-те точки на небесните звезди - Матерял от Ханлин"><strong>Ода за 12-те точки</strong></a></li>

<li><a href="sleeping_qigong.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Матерял от Акаемия Ханлин">Спяща медитация</a></li>

<?php if($_GET['id'] == $pin or true){?>
<li>
	<a href="https://www.youtube.com/" target="_blank"><img src="i/tube.gif" alt="YouTube" border="0" style="float: right;" /></a>
	<a href="https://www.youtube.com/watch?v=COTy0MIFAMY" title="YouTube" target="_blank" onclick="_gaq.push(['_trackEvent', 'Index Page', '16 двигателни', 'Video link 1']);"><strong>Чи Гун упражнения:</strong> <br />16 двигателни упражнения</a>
</li>
<?php }else{?>
<li>
	<a href="https://vbox7.com/play:d1b68d68" title="От Vbox7" target="_blank" onclick="_gaq.push(['_trackEvent', 'Index Page', '16 двигателни', 'Video link 1']);"><strong>Чи Гун упражнения:</strong> <br />16 двигателни упражнения</a>
</li>
<?php }?>

<li>
	<a href="https://daoin.com/24seasons.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Чи Гун упражнения"><strong>Чи Гун упражнения:</strong> <br />Чи Гун на 24-те сезона</a>
</li>

<li><a href="breathing.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Матерял от Акаемия Ханлин"><strong>Дихателни упражнения</strong></a></li>

<li>
<a href="https://www.youtube.com/" target="_blank"><img src="i/tube.gif" alt="YouTube" border="0" style="float: right;" /></a>
<a href="https://daoin.com/baduanjin.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Материал от YouTube"><strong>Чи Гун упражнения:</strong> <br />Осем къса коприна</a>
</li>

<li><a href="https://daoin.com/meridians.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Масаж на меридианите по материали от интернет"><strong>Масаж на енергийните <br />меридиани</strong></a></li>

<li>
<a href="https://daoin.com/meditation-methods.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/Матерял от kaldata.com/">Методи за медитация</a>
</li>

<li>
<a href="https://daoin.com/mind-exercises.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/Матерял от Акаемия Ханлин и Пракаш/">Упражнения за ума</a>
</li>

<li><a href="https://daoin.com/faq.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/Матерял от Акаемия Ханлин/">Въпроси и отговори <br /> относно медитацията</a></li>

<?php if($_GET['id'] == $pin){?><!-- Хан Лин Академия --><?php }?>

<li><a href="https://daoin.com/lifestyle.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Ван Циенцюн /Aкаемия Ханлин/"><strong>Въздействие на морала <br />(поведението)</strong></a></li>
<li><a href="https://daoin.com/50barriers.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/матерял от Акаемия Ханлин/">50 прегради по пътя <br />на развитието</a></li>


<li class="title"><h2>трактати:</h2></li>

<li><a href="/400_verse.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="400 думи за златния еликсир - 金丹四百字"class="c">Четиристотин думи <br />
за златния еликсир</a></li>

<li class="title"><h2>други:</h2></li>

<li><a href="/yoga.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="yogabn.com">Осем-степенна Йога</a></li>
<li><a href="/yoga_sutras.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Ига сутра">Йога сутра на Патанджали</a></li>

<li><a href="/<?php  if($_GET['id'] == $pin) echo 'feeding.php?id='.$pin; else echo 'алкално-киселинен-баланс'; ?>" title="Правилно хранене"><strong>Хранене и алкално-<br />киселинен баланс</strong></a></li>


<?php if($_GET['id'] == $pin or true){?>
<li><a href="/teachings-of-don-juan.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Учението на Дон Хуан по Карлос Кастанеда">Учението на Дон Хуан</a></li>
<li><a href="/kidney.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="материал от cri">Бъбреците – извор на живота</a></li>
<?php }?>

<!-- 
<li><a href="https://www.yoga108.info/meditation_yoga/osnovi_meditation.html" target="_blank" title="От yoga108.info на Свами Вишну Девананда"  onclick="_gaq.push(['_trackEvent', 'Index Page', 'Основи на медитацията', 'Text link 5']);">Основи на медитацията</a></li> -->

</ul>

</fieldset>

<!-- /theory -->    
<!-- styles -->
      
<fieldset class="b">
<legend><strong>ушу теория и стилове</strong></legend>

<ul class="scrl">

<li><a href="http://pigua.dankin.net/jibengong.htm" target="_blank" title="школа по ушу Цзин У">Дзи Бен Гун</a></li>
<li><a href="taidjiquan.php" title="/матерял от Акаемия Ханлин/">Тай Дзи Чюан</a></li>
<li><a href="http://pigua.dankin.net/zhang_zhuang.html" target="_blank" title="школа по ушу Цзин У">Джан Джуан</a></li>
<li><a href="http://pigua.dankin.net/oruzhia.html" target="_blank" title="школа по ушу Цзин У">Оръжия в у шу</a></li>

<li>
	<a href="/hung_gar.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>"><strong>Хун Гар Куен</strong></a>
</li>

<li class="yt">
<a href="https://www.youtube.com/" target="_blank"><img src="i/tube.gif" alt="YouTube" border="0" style="float: right;" /></a>
<a href="https://www.youtube.com/watch?v=JD7CQEhvCzU" title="YouTube" target="_blank">Твърд <strong>Уин Чун</strong> - <br />Сю Лим Тао</a>
</li>

<li class="yt">
<a href="https://www.youtube.com/" target="_blank"><img src="i/tube.gif" alt="YouTube" border="0" style="float: right;" /></a>
<a href="https://www.youtube.com/watch?v=UTrR6_-LKkk" title="YouTube" target="_blank"><strong>Уин Чун</strong> - Бил Джи</a>
</li>

<li><a href="http://pigua.dankin.net/pigua.html" target="_blank" title='школа по ушу "Цзин У"'>пи гуа цюан</a></li>
<li><a href="http://pigua.dankin.net/tongbei.htm" target="_blank" title='школа по ушу "Цзин У"'>тун бей цюан</a></li>
<li><a href="http://pigua.dankin.net/baji.htm" target="_blank" title='школа по ушу "Цзин У"'>ба дзи цюан</a></li>
<li><a href="http://pigua.dankin.net/chuojiao.htm" target="_blank" title='школа по ушу "Цзин У"'>чуо цзяо</a></li>
<li><a href="http://pigua.dankin.net/fanzi.htm" target="_blank" title='школа по ушу "Цзин У"'>фан цзъ цюан</a></li>
<li><a href="http://pigua.dankin.net/tanglang.htm" target="_blank" title='школа по ушу "Цзин У"'>тан лан цюан</a></li>
<li><a href="http://pigua.dankin.net/taijiquan.htm" target="_blank" title='школа по ушу "Цзин У"'>тай дзи цюан</a></li>
<li><a href="http://pigua.dankin.net/emei.htm" target="_blank" title='школа по ушу "Цзин У"'>ъмейски школи</a></li>
<li><a href="http://pigua.dankin.net/isliamsko_wu_shu.htm" target="_blank" title='школа по ушу "Цзин У"'>ислямско ушу</a></li>
<!-- <li><a href="https://daobg.com/forum/index.php?act=articles&amp;CODE=03&amp;id=25" target="_blank" title="форум за бойни изкуства Daobg.com">син и цюан</a></li> -->
<li><a href="baguazhang.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Ба Гуа Джан - Длан на осемте триграми.">ба гуа джан</a></li>

</ul>

</fieldset>   

<!-- /styles -->

<!-- history -->

<fieldset class="b">
<legend><strong>история</strong></legend>

<ul class="scrl">
<li class="title"><h2>дао, даоизъм:</h2></li>
<li><a href="laodzi.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="превод на Петя Каридова">Лао Дзъ</a></li>
<li><a href="zhuangzi.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Джуандзъ">Джуандзъ</a></li>
<li><a href="ludunbin.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="матерял от Академия Ханлин">Лю Дунбин</a></li>
<li><a href="taohundze.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="матерял от Академия Ханлин">Тао Хундзин</a></li>
<li><a href="/sudongpo.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="матерял от блога на Ани Пешева"><strong>Су Дунпо</strong></a></li>

<li class="title"><h2>ушу:</h2></li>

<li><a href="tun.php" title="от страницата на Хейлун">Тун Хай Чуан</a></li>
<li><a href="sun.php" title="от страницата на Хейлун">Сун Лутан</a></li>
<li><a href="http://pigua.dankin.net/bagua.htm" target="_blank" title="школа по ушу Цзин У">Ма Чуан Сюй</a></li> 
<li><a href="http://pigua.dankin.net/voenna.htm" target="_blank" title="школа по ушу Цзин У">Северен Китай</a></li>
</ul>

</fieldset>

<!-- /hystory -->
   
<!-- /left -->
</td>
<td class="ctrCll" valign="top">  
  <div class="comt" style="padding: 830px 10px 40px; text-align: center; font: 11px/1.8 Georgia;" itemscope itemtype="https://schema.org/Article">
    <meta itemprop="image" content="https://daoin.com/i/LiuBg.gif" />
    <h2 class="c">百字碑</h2>
    <p>
      养气忘言守，降心为不为。<br>
      动静知宗祖，无事更寻谁。<br>
      真常须应物，应物要不迷。<br>
      不迷性自住，性住气自回。<br>
      气回丹自结，壶中配坎离。<br>
      阴阳生反复，普化一声雷。<br>
      白云朝顶上，甘露洒须弥。<br>
      自饮长生酒，逍遥谁得知。<br>
      坐听无弦曲，明通造化机。<br>
      都来二十句，端的上天梯。
    </p>  
    <p><em>Подхранвай енергията и държи думите в забрава;<br />
      Подчинявай си сърцето и осъществявай естествения път.<br />
      В движението и покоя осъзнавай изначалните предци.<br />
      Какво още търсиш в отсъствието на нещата?<br />
      В постоянството на истината всичко се разкрива;<br />
      Но при разкриването на нещата не изпадай в заблуда.<br />
      Когато не се заблуждаваш, природата сама се възвръща.<br />
      Когато енергията се възвръща, еликсирът сам се образува.<br />
      А в средата на пещта се съединяват Кан и Ли.<br />
      Ин и Ян пораждат се отново и отново,<br />
      И се разнася звук от гръм.<br />
      Бели облаци към върха се стелят,<br />
      Сладки роси оросяват Сумера.<br />
      Напих се с виното на дълголетието - <br />
      Който постига знанията, пътешества из безкрая.<br />
      Седейки слушам мелодията от безструнна цитра;<br />
      И прониквам ясно в тайните на съзиданието <br />
      и превъплъщенията.<br />
      И като написах тези 20 строфи,<br />
      Изкачих се по стълбата към небесата
      </em></p>
    <p class="r"><em>Стих в 100 йероглифа - Лю Дунбин</em> (吕洞宾)</p>
  </div>
</td>
<td class="txtCll">
<!-- right -->

<!-- books and articles -->

<fieldset class="b">
<legend><strong>книги, статии, филми</strong></legend>

<ul class="scrl">
<li class="title"><h2>дао, даоизъм:</h2></li>
<li><a href="https://daoin.com/daodedjing.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Лао Дзъ">Дао Дъ Дзин</a></li>
<li><a href="afterdao.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="статия на Вилхелм Рихард">След Лао Дзъ</a></li>
<li><a href="https://daoin.com/immortality.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="От Стюърт Олв Олсън">Какво е безсмъртието?</a></li>
<li><a href="https://daoin.com/purity_treatise.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Превод на Галина Лачева">Трактат за чистотата<br /> и покоя</a></li>
<li><a href="https://www.goldenelixir.com/files/The_Way_of_the_Golden_Elixir.pdf" title="От Фабрицио Прегадио">Книга "Пътят на златния еликсир" <br />( en .pdf, 3.17 MB  )</a></li>

<li class="title"><h2>чи гун:</h2></li>

<li><a href="https://daoin.com/ying_yang.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="/ статия от taiji-bg.com /">Канон на Чистата Дева</a></li>

<li><a href="https://daoin.com/meditation.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Медитацията, осем стъпки към вечността."><strong>Медитацията</strong></a></li>

<li><a href="https://daoin.com/meditacia_osnovi.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Медитация и основи за нейното практикуване"><strong>Медитация и практика</strong></a></li>

<!-- <li>
<a href="https://www.youtube.com/" target="_blank"><img src="i/tube.gif" alt="YouTube" border="0" style="float: right;" /></a>
<a href="https://www.youtube.com/watch?v=jwnF_3ovmaw" title="YouTube" target="_blank">84 годишен чигун майстор</a>
</li> -->

<li>
<a href="https://www.youtube.com/" target="_blank"><img src="i/tube.gif" alt="YouTube" border="0" style="float: right;" /></a>
<a href="https://www.youtube.com/watch?v=Aos0hnwiHt8" title="YouTube" target="_blank">Чигун майстор</a>
</li>

<li class="yt">
<a href="https://www.youtube.com/" target="_blank"><img src="i/tube.gif" alt="YouTube" border="0" style="float: right;" /></a>
<a href="https://www.youtube.com/watch?v=0WufSKgXPH0" title="YouTube" target="_blank"><strong>Твърд Чигун</strong> в <br />Китайската Армия</a>
</li>

<li><a href="chigun4.php" title="Академия Ханлин">Естествен Чигун I част</a></li>
<li><a href="chigun3.php" title="Академия Ханлин">Естествен Чигун II част</a></li>

<li><a href="lunman.php">Портите на Дракона</a></li>

<li class="title"><h2>ушу:</h2></li>

<li><a href="https://daoin.com/womanwushu.php" title="Трениране на ушу от жени/China Radio International/">Трениране на ушу<br /> от жени</a></li>
<li><a href="https://daoin.com/machuan.php" title="Интервю на Я. Сцимански /Цзин У/">Интервю с<br /> г-н Ма Чуан Сюй</a></li>
<li><a href="http://pigua.dankin.net/jarek_1.htm" target="_blank" title="Я. Сцимански /Цзин У/">Китайското У ШУ</a></li>
<li><a href="http://pigua.dankin.net/jarek_2.htm" target="_blank" title="Я. Сцимански /Цзин У/">Китайското У ШУ2</a></li>
<li><a href="http://pigua.dankin.net/mitove.html" target="_blank" title="С.Л. Березнюк /Цзин У/">Митове за У ШУ</a></li>

<li class="title"><h2>гностицизъм:</h2></li>

<li><a href="dobrodetelnost.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Лествица към рая от Свети Йоан Лествичник">Стълба на добродетелта</a></li>

<li><a href="dobrodetelnost2.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Стълба на добродетелта от Архимандрит Тадей Шабулович">Стълба на добродетелта II</a></li>

<li><a href="https://daoin.com/gospel_of_thomas.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Логии на Иисус Христос">Евангелие от Тома</a></li>

<li><a href="/docs/nastavlenie.pdf" title="Исихазъм" target="_blank"  onclick="_gaq.push(['_trackEvent', 'Index Page', 'Исихазъм', 'Text link 2']);">Исихазъм - Наставление <br />към безмълвниците(.pdf 134kb)</a></li>

<li class="title"><h2>други:</h2></li>

<li><a href="https://daoin.com/feedingtimes.php" title="Правилно хранене">Колко пъти на ден<br /> трябва да се храним</a></li>

<li><a href="https://daoin.com/feeding2.php" title="Правилно хранене">Проф. Джао Лин  - за<br /> храненето и здравето</a></li>
<li><a href="https://lubomirivanov.com/1043/" target="_blank" title="Правилно хранене" onclick="_gaq.push(['_trackEvent', 'Index Page', 'Мазнини', 'Text link 4']);"><strong>Мазнините - обща представа</strong></a></li>

<li><a href="https://daoin.com/hypnosis.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Хипноза - мощна програма за самоусъвършенстване">Хипноза</a></li>

<li><a href="dreams.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Осъзнато сънуване - Стивън Лаберж">Изкуството на<br /> осъзнатото сънуване</a></li>

<?php if($_GET['id'] == $pin){?>
<li class="title"><h2>малко поезия:</h2></li>
<li><a href="https://daoin.com/love_poetry.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" target="_blank" title="Daobg.com">Философия на любовта</a></li>
<?php }?>

</ul>

</fieldset>

<!-- /books and articles -->
<!-- links -->

<fieldset class="b">
<legend><strong>връзки</strong></legend>

<ul class="scrl">

<li class="title"><h2>ушу:</h2></li>
<li><a href="http://pigua.dankin.net/" target="_blank" title="Школа по У ШУ Цзин У">Цзин У</a></li>

<?php if(rand(1,2) % 2) { ?>

<li><a href="https://www.wingtsun-bg.com/" target="_blank" title="WT България">Винг Чун Клуб ЕВТО</a></li>

<?php } else { ?>

<li><a href="https://vingtsun-beimo.com/" target="_blank" title="Винг Чун Кунг Фу Клуб БЕЙМО">Винг Чун Клуб БЕЙМО</a></li>

<?php } ?>

<li class="title"><h2>форуми за бойни изкуства:</h2></li>

<li><a href="https://www.daobg.com/" target="_blank" title="форум за бойни изкуства">Daobg.com</a></li>
<li><a href="https://forum.abv.bg/index.php?showforum=203" target="_blank" title="форум за бойни изкуства">forum.abv.bg</a></li>
<li class="title"><h2>други:</h2></li>
<li><a href="https://prakash-info.info/" target="_blank" title="Пракаш">Страница на Пракаш</a></li>

<li class="title"><h2>форум на страницата:</h2></li>

<li><a href="https://www.facebook.com/pages/Daoyin/171462656210491" target="_blank">Даоин във Фейсбук</a></li>

</ul>
</fieldset>
  
<!-- /links -->  
  
<div class="b comt" style="margin: 10px 0; padding: 4px; text-align: center; line-height: 1.5;">
  <p style="margin: 0 0 10px;">последно добавени статии в категория:<br /> 
    <!-- category -->
    <strong>теория:</strong>
    <br />
    <!-- subject -->
    <a href="/practicing_meditation.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Практикуване на медитация - Дзин Дзуо (Huang Yuanji - 黃元吉)"><strong>Практикуване на <br /> медитация - Дзин Дзуо</strong></a>
    <br />
    <strong>трактати:</strong>
    <br />
    <a href="/400_verse.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="400 думи за златния еликсир - 金丹四百字"><strong>Четиристотин думи <br />за златния еликсир</strong></a>
    <br />
    <!-- category -->
    <strong>други:</strong>
    <br />
    <a href="/zhang-sanfeng.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Послание за дълголетие и вътрешно усъвършенстване на Джан Санфънг (張三丰 / Zhāng Sānfēng)" class="new"><strong>Послание за дълголетие и вътрешно усъвършенстване</strong></a>
    <br />
    <a href="/daoyin.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Даоин - Изкуството за регулиране на тялото, дишането и ума"><strong>Даоин - (Dǎoyǐn / 导引)</strong></a>
    <br />
    <a href="https://daoin.com/12-heavenly-star-points<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Ода за 12-те точки на небесните звезди - Матерял от Ханлин"><strong>Ода за 12-те точки</strong></a>
    <br />
    <?php if($_GET['id'] == $pin){?>
      <br /><a href="https://daoin.com/love_poetry.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" title="Daobg.com">Философия на любовта</a>
    <?php } else { ?>
    
      <br /><strong>книги, статии, филми:</strong>
      <br /><a href="https://www.goldenelixir.com/files/The_Way_of_the_Golden_Elixir.pdf" title="От Фабрицио Прегадио"><strong>Книга "Пътят на златния еликсир"</strong></a>
    <?php  } ?>
                                                                                                        
  </p>

  <?php include '24title.php';?>

<!-- <p><a href="https://daoin.com/mind-exercises.php<?php  if($_GET['id'] == $pin) echo '?id='.$pin; ?>" class="eml"><strong>Упражнения за ума</strong></a></p> -->

  <p style="margin: 0 0 5px;">страницата е подновена <br />на 02.07.2026 г.</p>
  <p style="margin: 0;">
  	designed by: [
  	<script type="text/javascript">
  	/* <![CDATA[ */
  	d.write('<a href="mailto:dao' + 'yin.#'.replace(/.\#/,'@'),
  	'abv.bg" class="wEml">daoyin<\/a>');
  	/* ]]> */
  	</script>
  	]
  </p>

</div>

<div id="ban">
<div id="fb-root"></div>
<script type="text/javascript">
// var bans = [];
// d.write(bans[Math.round(Math.random()*(bans.length - 1))]);
</script>
</div>

<!-- /right -->
</td>
</tr>
</table>
<!--/content -->

<!--footer -->
<?php 
	include "footer.php"; 
?>
