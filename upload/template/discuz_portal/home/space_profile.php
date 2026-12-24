<?php exit('Access Denied');?>
<!--{template common/header}-->

<div class="pt-profile">
	<div class="wp">
		<nav class="pt-crumb">
			<a href="./">{lang homepage}</a><em>/</em>
			<a href="home.php?mod=space&uid=$space[uid]">$space[username]</a><em>/</em>
			<span>{lang memcp_profile}</span>
		</nav>

		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

		<!--{subtemplate home/space_menu}-->

		<div class="pt-profile__layout{if !$ptc['spaceside']} pt-profile__layout--full{/if}">
			<main class="pt-profile__main">
				<!--[diy=diycontenttop]--><div id="diycontenttop" class="area"></div><!--[/diy]-->
				<div class="pt-panel pt-panel--profile">
					<!--{subtemplate home/space_profile_body}-->
				</div>
				<!--[diy=diycontentbottom]--><div id="diycontentbottom" class="area"></div><!--[/diy]-->
			</main>

			<!--{if $ptc['spaceside']}-->
			<aside class="pt-profile__side">
				<!--{subtemplate home/space_userabout}-->
			</aside>
			<!--{/if}-->
		</div>
	</div>

	<div class="wp mtn">
		<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
	</div>
</div>

<!--{template common/footer}-->
