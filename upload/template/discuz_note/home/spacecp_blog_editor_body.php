<?php exit('Access Denied');?>
<!--{eval $nb_doodle = ($_G['setting']['magicstatus'] && !empty($_G['setting']['magics']['doodle'])) ? 1 : 0;}-->
<!--{subtemplate home/editor_image_menu}-->
<div class="nb-editor" id="nb-editor">
	<textarea class="nb-editor__data" name="message" id="uchome-ttHtmlEditor" style="display:none;border:0;width:100%;height:100%">$blog[message]</textarea>
	<iframe src="home.php?mod=editor&charset={CHARSET}&allowhtml=$allowhtml&doodle=$nb_doodle" name="uchome-ifrHtmlEditor" id="uchome-ifrHtmlEditor" scrolling="no" border="0" frameborder="0" class="nb-editor__frame" title="{lang nb_212}"></iframe>
</div>
