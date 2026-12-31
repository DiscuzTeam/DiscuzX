<?php exit('Access Denied');?>
<div class="pt-clicks">
	<!--{eval $clicknum = 0;}-->
	<!--{loop $clicks $key $value}-->
	<!--{eval $clicknum = $clicknum + $value['clicknum'];}-->
	<a href="home.php?mod=spacecp&ac=click&op=add&clickid=$key&idtype=$idtype&id=$id&hash=$hash&handlekey=clickhandle" id="click_{$idtype}_{$id}_{$key}" class="pt-click" onclick="{if $_G[uid]}ajaxmenu(this);{else}showWindow(this.id, this.href);{/if}doane(event);">
		<!--{if $value[clicknum]}--><span class="pt-click__num ac{$value[classid]}"><em>{$value[clicknum]}</em></span><!--{/if}-->
		<img src="$value['icon']" alt="$value[name]" class="pt-click__ico" />
		<span class="pt-click__name">$value[name]</span>
	</a>
	<!--{/loop}-->
</div>

<script type="text/javascript">
	function errorhandle_clickhandle(message, values) {
		if(values['id']) {
			showCreditPrompt();
			show_click(values['idtype'], values['id'], values['clickid']);
		}
	}
</script>

<!--{if $clickuserlist}-->
<div class="pt-clickers">
	<h3 class="pt-clickers__title">
		{lang pt_118}
		<span class="pt-clickers__count"><a href="javascript:;" onclick="show_click('$idtype', '$id', '$key')">$clicknum {lang pt_people}</a></span>
		<!--{if $_G[magic][anonymous]}-->
		<a id="a_magic_anonymous" href="home.php?mod=magic&mid=anonymous&idtype=$idtype&id=$id" onclick="ajaxmenu(event,this.id, 1)" class="pt-clickers__magic">{$_G[magic][anonymous]}</a>
		<!--{/if}-->
	</h3>
	<div id="trace_div" class="pt-clickers__body">
		<ul id="trace_ul" class="pt-clickers__list">
		<!--{loop $clickuserlist $value}-->
			<li class="pt-clicker">
				<!--{if $value[username]}-->
				<a class="pt-clicker__avatar" href="home.php?mod=space&uid=$value[uid]" target="_blank" title="$value[clickname]"><!--{avatar($value['uid'], 'small')}--></a>
				<a class="pt-clicker__name" href="home.php?mod=space&uid=$value[uid]" title="$value[username]" target="_blank">$value[username]</a>
				<!--{else}-->
				<span class="pt-clicker__avatar"><img src="{STATICURL}image/magic/hidden.gif" alt="" /></span>
				<span class="pt-clicker__name">{lang pt_119}</span>
				<!--{/if}-->
			</li>
		<!--{/loop}-->
		</ul>
	</div>
</div>
<!--{/if}-->

<!--{if $click_multi}--><div class="pgs cl mtm">$click_multi</div><!--{/if}-->
