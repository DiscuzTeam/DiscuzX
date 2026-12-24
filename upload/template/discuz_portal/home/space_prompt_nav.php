<?php exit('Access Denied');?>
<div class="tbn pt-promptnav">
	<h2 class="mt bbda">{lang prompt}</h2>
	<ul>
		<!--{if !empty($_G['setting']['pmstatus'])}-->
			<li $opactives['pm']><a href="home.php?mod=space&do=pm">{lang news}<!--{if $newpmcount}--><strong class="xi1">($newpmcount)</strong><!--{/if}--></a></li>
		<!--{/if}-->
		<li $opactives['all']><a href="home.php?mod=space&do=notice"><!--{eval echo lang('template', 'notice_all')}--><!--{if $_G['member']['newprompt']}--><strong class="xi1">($_G['member']['newprompt'])</strong><!--{/if}--></a></li>
		<!--{loop $_G['notice_structure'] $key $type}-->
		<li $opactives[$key]><a href="home.php?mod=space&do=notice&view=$key"><!--{eval echo lang('template', 'notice_'.$key)}--><!--{if $_G['member']['category_num'][$key]}--><strong class="xi1">($_G['member']['category_num'][$key])</strong><!--{/if}--></a></li>
		<!--{/loop}-->
	</ul>
</div>
