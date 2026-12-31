<?php exit('Access Denied');?>
<!--{template common/header}-->

<div class="lc-page">
	<div class="lc-shell">
		<nav class="lc-crumb" aria-label="{lang lc_184}">
			<a href="./">$_G[setting][bbname]</a>
			<span class="lc-crumb-sep">/</span>
			<a href="home.php?mod=space&uid=$space[uid]">$space[username]</a>
			<span class="lc-crumb-sep">/</span>
			<span>{lang memcp_profile}</span>
		</nav>

		<style id="diy_style" type="text/css"></style>

		<div class="wp">
			<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->
		</div>

		<!--{template home/space_menu}-->

		<div class="lc-space-layout">
			<main class="lc-space-main">
				<!--[diy=diycontenttop]--><div id="diycontenttop" class="area"></div><!--[/diy]-->
				<section class="lc-card lc-profile-card">
					<!--{subtemplate home/space_profile_body}-->
				</section>
				<!--[diy=diycontentbottom]--><div id="diycontentbottom" class="area"></div><!--[/diy]-->
			</main>

			<aside class="lc-space-side">
				<!--{subtemplate home/space_userabout}-->
				<div class="wp">
					<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
				</div>
			</aside>
		</div>
	</div>
</div>

<!--{template common/footer}-->
