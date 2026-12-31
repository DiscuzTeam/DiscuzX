<?php exit('Access Denied');?>
<nav class="lc-crumb" aria-label="{lang lc_184}">
	<a href="./">$_G[setting][bbname]</a>
	<span class="lc-crumb-sep">/</span>
	<a href="home.php?mod=spacecp">{lang setup}</a>
	<span class="lc-crumb-sep">/</span>
	<span><!--{subtemplate home/spacecp_header_name}--></span>
</nav>

<div id="ct" class="lc-cp">
	<div class="lc-cp-main">
		<div class="lc-cp-card">
			<header class="lc-cp-head">
				<div>
					<span class="lc-eyebrow">SETTINGS</span>
					<h1><!--{subtemplate home/spacecp_header_name}--></h1>
				</div>
				<a class="lc-link-more" href="home.php?mod=space&uid=$_G[uid]">{lang lc_013}</a>
			</header>
<!--don't close the div here-->
