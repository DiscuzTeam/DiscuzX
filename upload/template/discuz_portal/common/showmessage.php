<?php exit('Access Denied');?>
<!--{if !$_G['inajax']}-->
	<!--{template common/header}-->
	<div class="pt-page pt-page--narrow">
		<div class="pt-msg">
			<!--{if !$param[login]}-->
			<div class="pt-msg__box">
			<!--{else}-->
			<div class="pt-msg__box" id="main_succeed" style="display:none">
				<div class="pt-alert alert_right">
					<p id="succeedmessage"></p>
					<p id="succeedlocation" class="pt-alert__sub"></p>
					<p class="pt-alert__act"><a id="succeedmessage_href" class="pt-btn">{lang message_forward}</a></p>
				</div>
			</div>
			<div class="pt-msg__box" id="main_message">
			<!--{/if}-->
<!--{else}-->
	<!--{template common/header_ajax}-->
<!--{/if}-->
<!--{if $param[msgtype] == 1 || $param[msgtype] == 2 && !$_G[inajax]}-->
			<div id="messagetext" class="pt-alert $alerttype">
				<p class="pt-alert__text">$show_message</p>
				<!--{if $url_forward}-->
					<!--{if !$param[redirectmsg]}-->
						<p class="pt-alert__act"><a class="pt-btn" href="$url_forward">{lang message_forward}</a></p>
					<!--{else}-->
						<p class="pt-alert__act"><a class="pt-btn" href="$url_forward">{lang attach_forward}</a></p>
					<!--{/if}-->
				<!--{elseif $allowreturn}-->
				<script type="text/javascript">
					if(history.length > (BROWSER.ie ? 0 : 1)) {
						document.write('<p class="pt-alert__act"><a class="pt-btn pt-btn--ghost" href="javascript:history.back()">{lang message_go_back}</a></p>');
					} else {
						document.write('<p class="pt-alert__act"><a class="pt-btn pt-btn--ghost" href="./">[ $_G[setting][bbname] {lang homepage} ]</a></p>');
					}
				</script>
				<!--{/if}-->
			</div>
			<!--{if $param[login]}-->
				<div id="messagelogin" class="pt-msg__login"></div>
				<script type="text/javascript">ajaxget('member.php?mod=logging&action=login&infloat=yes&frommessage', 'messagelogin');</script>
			<!--{/if}-->
<!--{elseif $param[msgtype] == 2}-->
		<h3 class="flb"><em>{lang board_message}</em><!--{if $_G[inajax]}--><span><a href="javascript:;" class="flbc" onclick="hideWindow('$_GET['handlekey']');" title="{lang close}">{lang close}</a></span><!--{/if}--></h3>
		<div class="c altw">
			<div class="pt-alert $alerttype">$show_message</div>
		</div>
		<p class="o pns">
			<!--{if $param['closetime']}-->
				<span class="z xg1">$param['closetime'] {lang message_closetime}</span>
			<!--{elseif $param['locationtime']}-->
				<span class="z xg1">$param['locationtime'] {lang message_locationtime}</span>
			<!--{/if}-->
			<!--{if $param[login]}-->
				<button type="button" class="pn pnc" onclick="hideWindow('$_GET['handlekey']');showWindow('login', 'member.php?mod=logging&action=login');"><strong>{lang login}</strong></button>
				<!--{if !$_G['setting']['bbclosed']}-->
					<button type="button" class="pn pnc" onclick="hideWindow('$_GET['handlekey']');window.open('member.php?mod={$_G[setting][regname]}');"><em>$_G['setting']['reglinkname']</em></button>
				<!--{/if}-->
				<button type="button" class="pn" onclick="hideWindow('$_GET['handlekey']');"><em>{lang cancel}</em></button>
			<!--{elseif !$param['closetime'] && !$param['locationtime']}-->
				<button type="button" class="pn pnc" id="closebtn" onclick="hideWindow('$_GET['handlekey']');"><strong>{lang confirms}</strong></button>
				<script type="text/javascript" reload="1">if($('closebtn')) {$('closebtn').focus();}</script>
			<!--{/if}-->
		</p>
<!--{else}-->$show_message<!--{/if}-->
<!--{if !$_G['inajax']}-->
			</div>
		</div>
	</div>
	<!--{template common/footer}-->
<!--{else}-->
	<!--{template common/footer_ajax}-->
<!--{/if}-->
