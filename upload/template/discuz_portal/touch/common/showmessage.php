<?php exit('Access Denied');?>
<!--{if $param['login']}-->
	<!--{if $_G['inajax']}-->
	<!--{eval dheader('Location:member.php?mod=logging&action=login&inajax=1&infloat=1');exit;}-->
	<!--{else}-->
	<!--{eval dheader('Location:member.php?mod=logging&action=login');exit;}-->
	<!--{/if}-->
<!--{/if}-->
<!--{template common/header}-->
<!--{if $_G['inajax']}-->
<div class="tip">
	<dt id="messagetext">
		<p>$show_message</p>
		<!--{if $_G['forcemobilemessage']}-->
		<p>
			<a href="{$_G['setting']['mobile']['pageurl']}" class="mtn">{lang continue}</a><br />
			<a href="javascript:history.back();">{lang goback}</a>
		</p>
		<!--{/if}-->
		<!--{if $url_forward && !$_GET['loc']}-->
		<script type="text/javascript">
			setTimeout(function() {
				window.location.href = '$url_forward';
			}, '3000');
		</script>
		<!--{elseif $allowreturn}-->
		<dd><input type="button" class="close pn" onclick="ptCloseMsg(this);" value="{lang close}"></dd>
		<script type="text/javascript">
		function ptHideMask() {
			var ids = ['mask', 'fwinmask', 'append_parent_mask'];
			for(var i = 0; i < ids.length; i++) {
				var e1 = document.getElementById(ids[i]);
				if(e1) { e1.style.display = 'none'; }
			}
			var list = document.querySelectorAll('[id^="fwin_mask_"], .fwinmask, .dz-mask, .pt-mask');
			for(var j = 0; j < list.length; j++) {
				list[j].style.display = 'none';
			}
			try { document.body.style.overflow = ''; } catch(e) {}
		}
		function ptCloseMsg(el) {
			var p = el;
			while(p && p !== document.body) {
				var cls = String(p.className || '');
				if(cls.indexOf('fwin') > -1) {
					try { if(window.hideWindow) { hideWindow(); } } catch(e) {}
					try { if(window.popup && popup.close) { popup.close(); } } catch(e) {}
					p.style.display = 'none';
					ptHideMask();
					return false;
				}
				p = p.parentNode;
			}
			try {
				if(window.popup && popup.close) { popup.close(); }
				else if(window.hideWindow) { hideWindow(); }
			} catch(e) {}
			ptHideMask();
			return false;
		}
		</script>
		<!--{if $param['mobileextrajs']}-->
		{$param['mobileextrajs']}
		<!--{/if}-->
		<!--{/if}-->
	</dt>
</div>
<!--{else}-->
<div class="pt-mhead">
	<a class="pt-mhead__back" href="javascript:history.back();"><i class="pt-mhead__caret"></i></a>
	<h2 class="pt-mhead__title">{lang mobtishi}</h2>
	<a class="pt-mhead__home" href="index.php">{lang homepage}</a>
</div>
<div class="pt-mbody">
	<div class="pt-mmsg">
		<div class="pt-mmsg__text $alerttype">$show_message</div>
		<!--{if $_G['forcemobilemessage']}-->
		<div class="pt-mmsg__act">
			<a class="pt-mbtn" href="{$_G['setting']['mobile']['pageurl']}">{lang continue}</a>
			<a class="pt-mbtn pt-mbtn--ghost" href="javascript:history.back();">{lang goback}</a>
		</div>
		<!--{/if}-->
		<!--{if $url_forward}-->
		<div class="pt-mmsg__act"><a class="pt-mbtn" href="$url_forward">{lang message_forward_mobile}</a></div>
		<!--{elseif $allowreturn}-->
		<div class="pt-mmsg__act"><a class="pt-mbtn pt-mbtn--ghost" href="javascript:history.back();">{lang message_go_back}</a></div>
		<!--{/if}-->
	</div>
</div>
<!--{/if}-->
<!--{template common/footer}-->
