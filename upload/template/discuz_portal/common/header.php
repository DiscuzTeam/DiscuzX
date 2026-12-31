<?php exit('Access Denied');?>
<!--{subtemplate common/header_common}-->
{cells common/header/css}
{cells common/header/js}
</head>

<body id="nv_{$_G[basescript]}" class="pt-body{if $ptc[serif]} pt-serif{/if} pg_{CURMODULE} pt-pg_{CURMODULE}{if $_G['basescript'] === 'portal' && CURMODULE === 'list' && !empty($cat)} {$cat['bodycss']}{/if}" onkeydown="if(event.keyCode==27) return false;">
	<div id="append_parent"></div><div id="ajaxwaitid"></div>
	<!--{if $_GET['diy'] == 'yes' && check_diy_perm($topic)}-->
		<!--{template common/header_diy}-->
	<!--{/if}-->
	<!--{if check_diy_perm($topic)}-->
		<!--{template common/header_diynav}-->
	<!--{/if}-->
	<!--{if CURMODULE == 'topic' && $topic && empty($topic['useheader']) && check_diy_perm($topic)}-->
		$diynav
	<!--{/if}-->
	<!--{if empty($topic) || $topic['useheader']}-->
		<!--{if $_G['setting']['mobile']['allowmobile'] && (!$_G['setting']['cacheindexlife'] && !$_G['setting']['cachethreadon'] || $_G['uid']) && ($_GET['diy'] != 'yes' || !$_GET['inajax']) && ($_G['mobile'] != '' && $_G['cookie']['mobile'] == '' && $_GET['mobile'] != 'no')}-->
			<div class="pt-tipbar">
				{lang your_mobile_browser}<a href="{$_G['siteurl']}forum.php?mobile=yes">{lang go_to_mobile}</a> <span class="pipe">|</span> <a href="$_G['setting']['mobile']['nomobileurl']">{lang to_be_continue}</a>
			</div>
		<!--{/if}-->
		<!--{if $_G['setting']['shortcut'] && $_G['member'][credits] >= $_G['setting']['shortcut']}-->
			<div id="shortcut">
				<span><a href="javascript:;" id="shortcutcloseid" title="{lang close}">{lang close}</a></span>
				{lang shortcut_notice}
				<a href="javascript:;" id="shortcuttip">{lang shortcut_add}</a>
			</div>
			<script type="text/javascript">setTimeout(setShortcut, 2000);</script>
		<!--{/if}-->

		<!--{if !IS_ROBOT}-->
			<!--{if $_G['uid']}-->
			<ul id="myitem_menu" class="p_pop" style="display: none;">
				<!--{if $_G['setting']['forumstatus']}--><li><a href="home.php?mod=space&do=thread&view=me">{lang mypost}</a></li><!--{/if}-->
				<!--{if $_G['setting']['favoritestatus']}--><li><a href="home.php?mod=space&do=favorite&view=me">{lang favorite}</a></li><!--{/if}-->
				<!--{if $_G['setting']['friendstatus']}--><li><a href="home.php?mod=space&do=friend">{lang friends}</a></li><!--{/if}-->
				<!--{hook/global_myitem_extra}-->
			</ul>
			<!--{elseif $_G['connectguest']}-->
			<ul id="myitem_menu" class="p_pop" style="display: none;"></ul>
			<!--{/if}-->
			<!--{if $_G['uid'] && !empty($_G['style']['extstyle'])}-->
				<div id="sslct_menu" class="p_pop" style="display: none;">
					<!--{if !$_G[style][defaultextstyle]}--><span class="sslct_btn" onclick="extstyle('')" title="{lang default}"><i></i></span><!--{/if}-->
					<!--{loop $_G['style']['extstyle'] $extstyle}-->
						<span class="sslct_btn" onclick="extstyle('$extstyle[0]')" title="$extstyle[1]"><i style="background:$extstyle[2]"></i></span>
					<!--{/loop}-->
				</div>
			<!--{/if}-->
			<!--{subtemplate common/header_qmenu}-->
		<!--{/if}-->

		<!--{ad/headerbanner/wp a_h}-->

		<header id="pt_header" class="pt-header{if $ptc[sticky]} pt-header--sticky{/if}">
			<!--{if $ptc['topbar']}-->
			<div class="pt-util" id="toptb">
				<div class="pt-wrap pt-util__in">
					<div class="pt-util__left">
						<!--{loop $_G['setting']['topnavs'][0] $nav}-->
							<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1))}-->$nav[code]<!--{/if}-->
						<!--{/loop}-->
						<!--{hook/global_cpnav_extra1}-->
					</div>
					<div class="pt-util__right">
						<!--{loop $_G['setting']['topnavs'][1] $nav}-->
							<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1))}-->$nav[code]<!--{/if}-->
						<!--{/loop}-->
						<!--{if empty($_G['disabledwidthauto']) && $_G['setting']['switchwidthauto']}-->
							<a href="javascript:;" id="switchwidth" onclick="widthauto(this)"><!--{if widthauto()}-->{lang switch_narrow}<!--{else}-->{lang switch_wide}<!--{/if}--></a>
						<!--{/if}-->
						<!--{hook/global_cpnav_extra2}-->
						{cells common/header/i18n_switch}
					</div>
				</div>
			</div>
			<!--{/if}-->

			<div class="pt-mast">
				<div class="pt-wrap pt-mast__in">
					<!--{eval $mnid = getcurrentnav();}-->
					<a class="pt-brand" href="{if $_G['setting']['domain']['app']['default']}{$_G['scheme']}://{$_G['setting']['domain']['app']['default']}/{else}./{/if}" title="$_G['setting']['bbname']">
						<!--{if $ptc['logo']}-->
						<span class="pt-brand__text">$ptc[logo]</span>
						<!--{else}-->
						<span class="pt-brand__img">{$_G['style']['boardlogo']}</span>
						<!--{/if}-->
						<!--{if $ptc['slogan']}--><em class="pt-brand__slogan">$ptc[slogan]</em><!--{/if}-->
					</a>
					<!--{subtemplate common/header_userstatus}-->
				</div>
			</div>
		</header>

		<div id="dz_btm_layer" class="pt-navbar{if $ptc['sticky']} pt-navbar--sticky{/if}">
				<div class="pt-wrap pt-navbar__in">
					<a href="javascript:;" id="qmenu" class="pt-navbar__qmenu" onmouseover="delayShow(this, function () {showMenu({'ctrlid':'qmenu','pos':'34!','ctrlclass':'a','duration':3});showForummenu($_G[fid]);})"><i class="pt-ico pt-ico-menu"></i><span>{lang my_nav}</span></a>
					<ul class="pt-navbar__list">
						<!--{eval $n = 0; $nn = $ptc['navnum'];}-->
						<!--{loop $_G['setting']['navs'] $nav}-->
							<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1))}-->
								<!--{eval $n++;}-->
								<!--{if $n <= $nn}-->
									<li {if $mnid == $nav[navid] || substr($_SERVER['REQUEST_URI'], 1) == str_replace('./', '', $nav[filename])}class="a" {/if}$nav[nav]></li>
								<!--{/if}-->
							<!--{/if}-->
							<!--{if $n > $nn}-->
								<!--{eval $n = 9999;}--><!--{eval break;}-->
							<!--{/if}-->
						<!--{/loop}-->
					</ul>
					<!--{if $n == 9999}-->
					<a href="javascript:;" id="top_menumore" class="pt-navbar__more" onmouseover="showMenu({'ctrlid':'top_menumore','pos':'34!'});"><span>{lang pt_003}</span><i class="pt-ico pt-ico-caret"></i></a>
					<!--{/if}-->
					<!--{hook/global_nav_extra}-->
					<div class="pt-navbar__extra">
						<!--{if $_G['group']['allowpostarticle'] || $_G['group']['allowmanagearticle'] || $_G['group']['allowdiy'] || getstatus($_G['member']['allowadmincp'], 4)}-->
						<a href="portal.php?mod=portalcp" rel="nofollow" class="pt-navbar__cms">{lang portal_manage}</a>
						<!--{/if}-->
					</div>
				</div>
			</div>

			<div id="hds" class="pt-subnav">
				<div class="pt-wrap">
					<!--{if !empty($_G['setting']['plugins']['jsmenu'])}-->
					<ul class="p_pop h_pop" id="plugin_menu" style="display: none">
						<!--{loop $_G['setting']['plugins']['jsmenu'] $module}-->
						<!--{if !$module['adminid'] || ($module['adminid'] && $_G['adminid'] > 0 && $module['adminid'] >= $_G['adminid'])}-->
						<li>$module[url]</li>
						<!--{/if}-->
						<!--{/loop}-->
					</ul>
					<!--{/if}-->
					$_G[setting][menunavs]
					<div id="mu" class="cl">
						<!--{if $_G['setting']['subnavs']}-->
						<!--{loop $_G[setting][subnavs] $navid $subnav}-->
						<!--{if $_G['setting']['navsubhover'] || $mnid == $navid}-->
						<ul class="pt-subnav__list cl {if $mnid == $navid}current{/if}" id="snav_$navid" style="display:{if $mnid != $navid}none{/if}">$subnav</ul>
						<!--{/if}-->
						<!--{/loop}-->
						<!--{/if}-->
					</div>
					<!--{ad/subnavbanner/a_mu}-->
					<!--{if $n == 9999}-->
					<!--{eval $n = 0;}-->
					<ul id="top_menumore_menu" class="p_pop" style="display:none">
						<!--{loop $_G['setting']['navs'] $nav}-->
							<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1))}-->
								<!--{eval $n++;}-->
								<!--{if $n <= $nn}--><!--{eval continue;}--><!--{/if}-->
								<li {if $mnid == $nav[navid] || substr($_SERVER['REQUEST_URI'], 1) == str_replace('./', '', $nav[filename])}class="a" {/if}$nav[nav]></li>
							<!--{/if}-->
						<!--{/loop}-->
					</ul>
					<!--{/if}-->
				</div>
			</div>

		<!--{hook/global_header}-->
	<!--{/if}-->

	<div id="wp" class="wp">
