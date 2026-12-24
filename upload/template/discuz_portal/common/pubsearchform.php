<?php exit('Access Denied');?>
<!--{if $_G['setting']['search']}-->
<div id="scbar" class="pt-search">
	<form id="scbar_form" method="post" autocomplete="off" onsubmit="searchFocus($('scbar_txt'))" action="search.php?searchsubmit=yes" target="_blank">
		<input type="hidden" name="formhash" value="{FORMHASH}" />
		<input type="hidden" name="srchtype" value="title" />
		<input type="hidden" name="srhfid" value="$_G[fid]" />
		<input type="hidden" name="srhlocality" value="$_G['basescript']::{CURMODULE}" />
		<div class="pt-search__bar">
			<!--{if $_G['setting']['portalstatus'] && !empty($_G['setting']['search']['portal']['status']) && ($_G['group']['allowsearch'] & 1 || $_G['adminid'] == 1)}-->
				<a href="javascript:;" id="scbar_type" class="pt-search__type" onclick="showMenu(this.id)">{lang article}</a>
				<input type="hidden" name="mod" id="scbar_mod" value="article" />
			<!--{elseif $_G['setting']['forumstatus'] && !empty($_G['setting']['search']['forum']['status']) && ($_G['group']['allowsearch'] & 2 || $_G['adminid'] == 1)}-->
				<a href="javascript:;" id="scbar_type" class="pt-search__type" onclick="showMenu(this.id)">{lang thread}</a>
				<input type="hidden" name="mod" id="scbar_mod" value="forum" />
			<!--{elseif helper_access::check_module('blog') && !empty($_G['setting']['search']['blog']['status']) && ($_G['group']['allowsearch'] & 4 || $_G['adminid'] == 1)}-->
				<a href="javascript:;" id="scbar_type" class="pt-search__type" onclick="showMenu(this.id)">{lang blog}</a>
				<input type="hidden" name="mod" id="scbar_mod" value="blog" />
			<!--{elseif helper_access::check_module('album') && !empty($_G['setting']['search']['album']['status']) && ($_G['group']['allowsearch'] & 8 || $_G['adminid'] == 1)}-->
				<a href="javascript:;" id="scbar_type" class="pt-search__type" onclick="showMenu(this.id)">{lang album}</a>
				<input type="hidden" name="mod" id="scbar_mod" value="album" />
			<!--{else}-->
				<a href="javascript:;" id="scbar_type" class="pt-search__type" onclick="showMenu(this.id)">{lang users}</a>
				<input type="hidden" name="mod" id="scbar_mod" value="user" />
			<!--{/if}-->
			<input type="text" name="srchtxt" id="scbar_txt" value="" autocomplete="off" x-webkit-speech speech />
			<button type="submit" name="searchsubmit" id="scbar_btn" sc="1" value="true" class="pt-search__submit"><i class="pt-ico pt-ico-search"></i></button>
		</div>
	</form>
	<ul id="scbar_type_menu" class="p_pop pt-search__types" style="display: none;">
		<!--{if $_G['setting']['portalstatus'] && !empty($_G['setting']['search']['portal']['status']) && ($_G['group']['allowsearch'] & 1 || $_G['adminid'] == 1)}-->
		<li><a href="javascript:;" rel="article">{lang article}</a></li>
		<!--{/if}-->
		<!--{if $_G['setting']['forumstatus'] && !empty($_G['setting']['search']['forum']['status']) && ($_G['group']['allowsearch'] & 2 || $_G['adminid'] == 1)}-->
		<li><a href="javascript:;" rel="forum">{lang thread}</a></li>
		<!--{/if}-->
		<!--{if helper_access::check_module('blog') && !empty($_G['setting']['search']['blog']['status']) && ($_G['group']['allowsearch'] & 4 || $_G['adminid'] == 1)}-->
		<li><a href="javascript:;" rel="blog">{lang blog}</a></li>
		<!--{/if}-->
		<!--{if helper_access::check_module('album') && !empty($_G['setting']['search']['album']['status']) && ($_G['group']['allowsearch'] & 8 || $_G['adminid'] == 1)}-->
		<li><a href="javascript:;" rel="album">{lang album}</a></li>
		<!--{/if}-->
		<li><a href="javascript:;" rel="user">{lang users}</a></li>
	</ul>
</div>
<script type="text/javascript">initSearchmenu('scbar', '');</script>
<!--{/if}-->
