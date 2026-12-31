<?php exit('Access Denied');?>
<!--{template common/header}-->
<!--{eval require_once libfile('function/discuzcode');}-->

<div class="nb-msub">
	<a class="nb-msub__back" href="javascript:history.back();" aria-label="{lang nb_273}"><i class="dm-c-left" aria-hidden="true"></i></a>
	<div class="nb-msub__t">
		<strong>{lang feed}</strong>
		<span>{lang nb_297}</span>
	</div>
	<a class="nb-msub__act" href="home.php?mod=space&do=notice" aria-label="{lang remind}"><i class="dm-notice" aria-hidden="true"></i></a>
</div>

<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

<nav class="nb-mtabs" aria-label="{lang nb_298}">
	<a class="nb-mtabs__item<!--{if $actives['all']}--> is-active<!--{/if}-->" href="home.php?mod=space&do=home&view=all">{lang view_all}</a>
	<a class="nb-mtabs__item<!--{if $actives['we']}--> is-active<!--{/if}-->" href="home.php?mod=space&do=home&view=we">{lang friend_feed}</a>
	<a class="nb-mtabs__item<!--{if $actives['me']}--> is-active<!--{/if}-->" href="home.php?mod=space&do=home&view=me">{lang my_feed}</a>
</nav>

<!--[diy=diy2]--><div id="diy2" class="area"></div><!--[/diy]-->

<!--{if $list}-->
<div class="nb-mfeed">
	<!--{loop $list $day $values}-->
	<!--{if $_GET['view']!='hot'}-->
	<p class="nb-mfeed__day"><!--{if $day=='yesterday'}-->{lang yesterday}<!--{elseif $day=='today'}-->{lang today}<!--{else}-->$day<!--{/if}--></p>
	<!--{/if}-->
	<div class="nb-mfeed__group">
		<a class="nb-mfeed__avatar" href="home.php?mod=space&uid={$values['uid']}" aria-hidden="true"><!--{avatar($values['uid'], 'small')}--></a>
		<div class="nb-mfeed__body">
			<!--{loop $values $value}-->
			<!--{subtemplate home/space_feed_li}-->
			<!--{/loop}-->
		</div>
	</div>
	<!--{/loop}-->
</div>
<!--{elseif $feed_users}-->
<div class="nb-mfeed">
	<!--{loop $feed_users $day $users}-->
	<p class="nb-mfeed__day"><!--{if $day=='yesterday'}-->{lang yesterday}<!--{elseif $day=='today'}-->{lang today}<!--{else}-->$day<!--{/if}--></p>
	<!--{loop $users $user}-->
	<!--{eval $daylist = $feed_list[$day][$user['uid']];}-->
	<!--{eval $morelist = $more_list[$day][$user['uid']];}-->
	<div class="nb-mfeed__group">
		<!--{if $user['uid']}-->
		<a class="nb-mfeed__avatar" href="home.php?mod=space&uid={$user['uid']}" aria-hidden="true"><!--{avatar($user['uid'], 'small')}--></a>
		<!--{else}-->
		<a class="nb-mfeed__avatar" href="javascript:;" aria-hidden="true"><img src="{IMGDIR}/systempm.png" alt="" /></a>
		<!--{/if}-->
		<div class="nb-mfeed__body">
			<!--{loop $daylist $value}-->
			<!--{subtemplate home/space_feed_li}-->
			<!--{/loop}-->
			<!--{if $morelist}-->
			<div id="home_feed_more_div_{$day}_{$user['uid']}">
				<!--{loop $morelist $value}-->
				<!--{subtemplate home/space_feed_li}-->
				<!--{/loop}-->
			</div>
			<!--{/if}-->
		</div>
	</div>
	<!--{/loop}-->
	<!--{/loop}-->
</div>
<!--{else}-->
<div class="nb-mempty">
	<h4>{lang no_feed}</h4>
	<p>{lang nb_299}</p>
	<a class="nb-btn nb-btn--sm" href="home.php?mod=space&do=blog&view=all">{lang nb_300}</a>
</div>
<!--{/if}-->

<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
<!--{if $multipage}--><div class="nb-mpager">$multipage</div><!--{/if}-->
<!--[diy=diy4]--><div id="diy4" class="area"></div><!--[/diy]-->

<!--{template common/footer}-->
