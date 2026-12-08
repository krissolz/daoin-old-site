<div id="footer">
	<p>Страницата се разработва. <?=date("Y")?>г.</p>
</div>
<!--/footer -->


<?php if(!isset($_GET['id'])){?>

<!-- google old code
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-3701210-1', 'auto');
  ga('send', 'pageview');

</script> -->
<!-- Google tag (gtag.js) -->
<script type="text/javascript" async src="https://www.googletagmanager.com/gtag/js?id=UA-3701210-1"></script>
<script type="text/javascript">
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-3701210-1');
</script>
<!-- /google-->

<?php }?>

<a id="bot"></a>

</body>
</html>
