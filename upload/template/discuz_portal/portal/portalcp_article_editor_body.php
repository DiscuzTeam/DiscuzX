<?php exit('Access Denied');?>
<div class="pbw pt-editor__pbw">
	<script type="text/javascript" language="javascript" src="{STATICURL}image/editor/editor_function.js?{VERHASH}&amp;v=20261127"></script>
	<!--{template home/editor_image_menu}-->
	<textarea class="userData" name="content" id="uchome-ttHtmlEditor" style="height: 100%; width: 100%; display: none; border: 0px">$article_content[content]</textarea>
	<div class="pt-editor__frame" id="pt_editor_frame">
		<iframe src="home.php?mod=editor&charset={CHARSET}&allowhtml=1&isportal=1" name="uchome-ifrHtmlEditor" id="uchome-ifrHtmlEditor" scrolling="no" border="0" frameborder="0" style="width: 100%; height: 100%; position: relative;"></iframe>
	</div>
</div>
<script type="text/javascript">
(function() {
	if(typeof window.edit_save != 'function') {
		return;
	}
	var origSave = window.edit_save;
	var origBackup = window.backupContent;

	window.backupContent = function(sHTML) {
		if(typeof sHTML !== 'string') {
			sHTML = '';
		}
		try {
			return origBackup ? origBackup(sHTML) : null;
		} catch(e) {
			return null;
		}
	};

	window.edit_save = function() {
		var ta = document.getElementById('uchome-ttHtmlEditor');
		var p = window.frames['uchome-ifrHtmlEditor'];
		try {
			if(origSave && p && p.document) {
				origSave();
			}
		} catch(e) {}
		try {
			if(!ta || !p || !p.document) {
				return;
			}
			var statusEl = p.document.getElementById('uchome-editstatus');
			var stv = statusEl ? statusEl.value : '';
			if(stv == 'code') {
				var srcEl = p.document.getElementById('sourceEditor');
				if(srcEl) {
					ta.value = srcEl.value;
				}
				return;
			}
			var obj = (p.window && p.window.frames) ? p.window.frames['HtmlEditor'] : null;
			var bodyEl = (obj && obj.document && obj.document.body) ? obj.document.body : p.document.body;
			if(bodyEl && typeof bodyEl.innerHTML == 'string') {
				ta.value = bodyEl.innerHTML;
			}
		} catch(e) {}
	};

	var frameEl = document.getElementById('uchome-ifrHtmlEditor');
	if(!frameEl || !frameEl.addEventListener) {
		return;
	}
	frameEl.addEventListener('load', function() {
		try {
			var w = frameEl.contentWindow;
			if(!w) {
				return;
			}
			if(typeof w.VERHASH == 'undefined') {
				w.VERHASH = '{VERHASH}';
			}
			if(typeof w.STATICURL == 'undefined') {
				w.STATICURL = '{STATICURL}';
			}
			if(typeof w.IMGDIR == 'undefined') {
				w.IMGDIR = '{IMGDIR}';
			}
			if(typeof w.STYLEID == 'undefined') {
				w.STYLEID = '{STYLEID}';
			}
			if(typeof w.charset == 'undefined') {
				w.charset = '{CHARSET}';
			}
			if(typeof w.JSPATH == 'undefined') {
				w.JSPATH = '{$_G[setting][jspath]}';
			}
			if(typeof w.discuz_uid == 'undefined') {
				w.discuz_uid = '{$_G['uid']}';
			}
			var d = w.document;
			if(d) {
				var head = d.head || d.getElementsByTagName('head')[0] || d.documentElement;
				if(!d.getElementById('pt_frame_vars')) {
					var s = d.createElement('script');
					s.id = 'pt_frame_vars';
					s.type = 'text/javascript';
					s.text = 'var VERHASH="' + w.VERHASH + '",STATICURL="' + w.STATICURL + '",IMGDIR="' + w.IMGDIR + '",STYLEID="' + w.STYLEID + '";';
					head.appendChild(s);
				}
			}
			if(!w.__ptFullPatched) {
				w.__ptFullPatched = 1;
				w.changeEditFull = function() {
					try {
						if(window.parent && typeof window.parent.ptToggleEditorFull == 'function') {
							window.parent.ptToggleEditorFull();
						}
					} catch(e) {}
					return false;
				};
			}
		} catch(e) {}
	});

	window.ptToggleEditorFull = function() {
		var fr = document.getElementById('pt_editor_frame');
		if(!fr) {
			return false;
		}
		var on = fr.className.indexOf('pt-editor__frame--full') === -1;
		fr.className = on ? 'pt-editor__frame pt-editor__frame--full' : 'pt-editor__frame';
		try {
			document.body.style.overflow = on ? 'hidden' : '';
		} catch(e) {}
		return false;
	};
})();
</script>
