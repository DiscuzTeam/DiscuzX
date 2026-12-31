<?php exit('Access Denied');?>
<!--{if $_G[setting][homepagestyle]}-->
	<!--{subtemplate home/space_header}-->
	<div id="ct" class="nb-pg">
		<div class="nb-pg__main">
			<div class="nb-cp__card nb-profile">
				<!--{subtemplate home/space_profile_body}-->
			</div>
		</div>
		<aside class="nb-pg__side">
			<!--{subtemplate home/space_userabout}-->
		</aside>
	</div>
<!--{else}-->
	<!--{template common/header}-->

	<nav class="nb-crumb nb-crumb--page" aria-label="{lang nb_214}">
		<a href="./">$_G[setting][bbname]</a>
		<span class="nb-crumb__sep">/</span>
		<a href="home.php?mod=space&uid=$space[uid]">$space[username]</a>
		<span class="nb-crumb__sep">/</span>
		<span class="nb-muted">{lang memcp_profile}</span>
	</nav>

	<style id="diy_style" type="text/css"></style>

	<div class="nb-shell nb-space-top">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->
	</div>

	<!--{template home/space_menu}-->

	<div id="ct" class="nb-pg">
		<div class="nb-pg__main">
			<!--[diy=diycontenttop]--><div id="diycontenttop" class="area"></div><!--[/diy]-->
			<div class="nb-cp__card nb-profile">
				<!--{subtemplate home/space_profile_body}-->
			</div>
			<!--[diy=diycontentbottom]--><div id="diycontentbottom" class="area"></div><!--[/diy]-->
		</div>
		<aside class="nb-pg__side">
			<!--{subtemplate home/space_userabout}-->
			<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
		</aside>
	</div>
<!--{/if}-->

<!--{template common/footer}-->
