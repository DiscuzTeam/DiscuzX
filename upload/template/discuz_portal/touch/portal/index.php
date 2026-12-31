<?php exit('Access Denied');?>
<!--{template common/header}-->
<!--{eval require_once DISCUZ_ROOT.'./template/discuz_portal/common/pt_mobile_home.php';}-->
<!--{eval $page = isset($_GET['page']) ? intval($_GET['page']) : 1;}-->

<div class="pt-mhead">
	<div class="pt-mhead__logo">
		<a href="index.php" title="$_G['setting']['bbname']">
			<!--{if $ptc['logo']}--><span class="pt-mhead__logo-text">$ptc[logo]</span><!--{else}-->{$_G['style']['touchlogo']}<!--{/if}-->
		</a>
	</div>
	<div class="pt-mhead__tools">
		<!--{if $ptc['search']}--><a class="pt-mhead__ico" href="search.php?mod=portal" title="{lang mobsearchtxt}"><i class="pt-ico pt-ico-search"></i></a><!--{/if}-->
		<a class="pt-mhead__ico" href="home.php?mod=space&uid=$_G[uid]" title="{lang my_space}"><i class="pt-ico pt-ico-bell"></i><!--{if $_G['member']['newprompt']}--><em class="pt-mhead__dot">$_G[member][newprompt]</em><!--{/if}--></a>
	</div>
</div>

<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

<!--{if $catelist && $_G['setting']['mobile']['portal']['catnav']}-->
<div class="pt-mnav">
	<div id="dhnavs">
		<div id="dhnavs_li">
			<ul class="swiper-wrapper">
				<!--{eval $i = 1;}-->
				<!--{loop $catelist $value}-->
				<li class="swiper-slide"><a href="{$_G['cache']['portalcategory'][$value['catid']]['caturl']}">$value['catname']</a></li>
				<!--{eval $i--;}-->
				<!--{/loop}-->
			</ul>
		</div>
	</div>
</div>
<script>initdhnav();</script>
<!--{/if}-->

<!--[diy=diy2]--><div id="diy2" class="area"></div><!--[/diy]-->
<!--{hook/portal_index_top_mobile}-->

<!--{if $page == 1 && $_G['setting']['mobile']['portal']['wzpicture']}-->
<!--{eval $imglist = portal_get_list(1, 5, "at.pic != ''");}-->
<!--{if count($imglist['list'])}-->
<div class="pt-swiper dz-swiper">
	<ul class="swiper-wrapper">
		<!--{loop $imglist['list'] $value}-->
			<!--{eval $article_url = fetch_article_url($value);}-->
			<li class="swiper-slide"><a href="$article_url"><img src="$value['pic']" width="100%" class="vm" alt="$value['title']"><span title="$value['title']">$value['title']</span></a></li>
		<!--{/loop}-->
	</ul>
	<!--{if count($imglist['list']) > 1}--><div class="swiper-forum" id="pt_swiper_forum"></div><!--{/if}-->
</div>
<!--{if count($imglist['list']) > 1}-->
<script>
var swiper = new Swiper('.dz-swiper', {
	autoplay: {
		disableOnInteraction: false,
		delay: 4000,
	},
	pagination: {
		el: '#pt_swiper_forum',
		type: 'fraction',
	},
});
</script>
<!--{/if}-->
<!--{/if}-->
<!--{/if}-->

<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
<!--{hook/portal_index_middle_mobile}-->

<!--{if $_G['setting']['mobile']['portal']['wzlist']}-->
<!--{eval $list = array();}-->
<!--{eval $list = portal_get_list($page);}-->
<!--{if count($list['list'])}-->
<div class="wzlist pt-mlist mt10 cl">
<!--{loop $list['list'] $value}-->
	<!--{eval $highlight = article_title_style($value);}-->
	<!--{eval $article_url = fetch_article_url($value);}-->
	<li>
		<a href="$article_url" $highlight>
		<!--{if $ptc['pic'] && $value['pic']}--><div class="mimg"><img src="$value['pic']" alt="$value['title']" loading="lazy" /></div><!--{/if}-->
		<div class="minfo">
			<p class="mtit">$value['title']</p>
			<!--{if !empty($value['summary'])}--><p class="mdesc">$value['summary']</p><!--{/if}-->
			<p class="mtime"><!--{if $value['catname']}--><span class="pt-mlist__cat">$value['catname']</span><!--{/if}-->$value['dateline']<!--{if $value['status'] == 1}--> <span>{lang moderate_need}</span><!--{/if}--></p>
		</div>
		</a>
	</li>
<!--{/loop}-->
</div>
<!--{else}-->
<div class="pt-mempty">
	<h4>{lang mobnodata}</h4>
</div>
<!--{/if}-->
<!--[diy=diy4]--><div id="diy4" class="area"></div><!--[/diy]-->
<!--{if $list['multi']}-->{$list['multi']}<!--{/if}-->
<script>
var flowpage = $page;
var mobnodata = '{lang mobnodata}';
portal_flowlazyload();
</script>
<!--{/if}-->
<!--[diy=diy5]--><div id="diy5" class="area"></div><!--[/diy]-->
<!--{hook/portal_index_bottom_mobile}-->
<!--{template common/footer}-->
