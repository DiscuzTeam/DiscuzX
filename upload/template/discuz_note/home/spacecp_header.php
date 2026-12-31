<?php exit('Access Denied');?>
<nav class="nb-crumb nb-crumb--page" aria-label="{lang nb_214}">
	<a href="./">$_G[setting][bbname]</a>
	<span class="nb-crumb__sep">/</span>
	<a href="home.php?mod=spacecp">{lang setup}</a>
	<span class="nb-crumb__sep">/</span>
	<span class="nb-muted"><!--{subtemplate home/spacecp_header_name}--></span>
</nav>

<div id="ct" class="nb-cp">
	<div class="nb-cp__main">
		<div class="nb-cp__card">
			<header class="nb-cp__head">
				<div>
					<p class="nb-eyebrow">SETTINGS</p>
					<h1 class="nb-cp__title"><!--{subtemplate home/spacecp_header_name}--></h1>
				</div>
				<a class="nb-link-more" href="home.php?mod=space&uid=$_G[uid]">{lang nb_014}</a>
			</header>
<!--don't close the div here-->
