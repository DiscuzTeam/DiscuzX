<?php exit('Access Denied');?>
<!DOCTYPE html>
<html>
<head>
	<style>:root{
		--nb-247: '{lang nb_247}';
		--nb-248: '{lang nb_248}';
		--nb-249: '{lang nb_249}';
		--nb-250: '{lang nb_250}';
		--nb-251: '{lang nb_251}';
		--nb-252: '{lang nb_252}';
		--nb-253: '{lang nb_253}';
		--nb-254: '{lang nb_254}';
		--nb-255: '{lang nb_255}';
		--nb-256: '{lang nb_256}';
		--nb-257: '{lang nb_257}';
		--nb-258: '{lang nb_258}';
		--nb-259: '{lang nb_259}';
		--nb-260: '{lang nb_260}';
		--nb-261: '{lang nb_261}';
	}</style>
	<title><!--{if !empty($navtitle)}-->$navtitle - <!--{/if}--><!--{if empty($nobbname)}--> $_G['setting']['bbname'] - <!--{/if}--> {lang waptitle} - Powered by Discuz!</title>
	$_G['setting']['seohead_mobile']
	{cells common/header/meta}
	<!--{hook/global_meta_mobile}-->
	<base href="{$_G['siteurl']}" />
	<meta name="theme-color" content="#f7f4ee" />
	<meta name="format-detection" content="telephone=no" />
	{csstemplate}
	<link rel="stylesheet" type="text/css" href="template/discuz_note/static/css/note-core.css?v=20261124v" />
	<link rel="stylesheet" type="text/css" href="template/discuz_note/static/css/note-blog.css?v=20261124v" />
	<link rel="stylesheet" type="text/css" href="template/discuz_note/static/css/note-touch.css?v=20261124v" />
	<script type="text/javascript">var STYLEID = '{STYLEID}', STATICURL = '{STATICURL}', IMGDIR = '{IMGDIR}', VERHASH = '{VERHASH}', charset = '{CHARSET}', discuz_uid = '{$_G['uid']}', cookiepre = '{$_G['config']['cookie']['cookiepre']}', cookiedomain = '{$_G['config']['cookie']['cookiedomain']}', cookiepath = '{$_G['config']['cookie']['cookiepath']}', showusercard = '{$_G['setting']['showusercard']}', attackevasive = '{$_G['config']['security']['attackevasive']}', disallowfloat = '{$_G['setting']['disallowfloat']}', creditnotice = '<!--{if $_G['setting']['creditnotice']}-->$_G['setting']['creditnames']<!--{/if}-->', defaultstyle = '$_G['style']['defaultextstyle']', REPORTURL = '$_G['currenturl_encode']', SITEURL = '$_G['siteurl']', JSPATH = '$_G['setting']['jspath']', DEFAULTAVATAR = '$_G[setting][defaultavatar]';;</script>
