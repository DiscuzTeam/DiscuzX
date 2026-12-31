<?php exit('Access Denied');?>
<div class="pt-mhead">
	<a class="pt-mhead__back" href="javascript:history.back();"><i class="pt-mhead__caret pt-mhead__caret--left"></i></a>
	<h2 class="pt-mhead__title"><!--{template home/spacecp_header_name}--></h2>
	<a class="pt-mhead__home" href="index.php">{lang homepage}</a>
</div>

<div class="pt-mnav pt-mnav--tabs">
	<div id="dhnav">
		<div id="dhnav_li">
		<ul class="swiper-wrapper">
			<!--{template home/spacecp_footer}-->
		</ul>
		</div>
	</div>
</div>

<script>initdhnav('#dhnav_li');</script>

<div class="pt-mbody pt-mbody--form">
