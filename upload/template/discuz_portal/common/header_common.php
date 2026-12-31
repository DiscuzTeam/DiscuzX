<?php exit('Access Denied');?>
<!DOCTYPE html>
<html>
	<head>
	<style>:root{
		--pt-176: '{lang pt_176}';
	}</style>
	<title><!--{if !empty($navtitle)}-->$navtitle - <!--{/if}--><!--{if empty($nobbname)}--> $_G['setting']['bbname'] - <!--{/if}--> Powered by Discuz!</title>
	$_G['setting']['seohead']
	{cells common/header/meta}
	<!--{hook/global_meta}-->
	<base href="{$_G['siteurl']}" />
	<!--{csstemplate}-->
	<link rel="stylesheet" type="text/css" href="template/discuz_portal/common/pt_common.css?v=20261127a" />
	<link rel="stylesheet" type="text/css" href="template/discuz_portal/common/pt_module.css?v=20261127a" />
	<script type="text/javascript">var STYLEID = '{STYLEID}', STATICURL = '{STATICURL}', IMGDIR = '{IMGDIR}', VERHASH = '{VERHASH}', charset = '{CHARSET}', discuz_uid = '$_G[uid]', cookiepre = '{$_G[config][cookie][cookiepre]}', cookiedomain = '{$_G[config][cookie][cookiedomain]}', cookiepath = '{$_G[config][cookie][cookiepath]}', showusercard = '{$_G[setting][showusercard]}', attackevasive = '{$_G[config][security][attackevasive]}', disallowfloat = '{$_G[setting][disallowfloat]}', creditnotice = '<!--{if $_G['setting']['creditnotice']}-->$_G['setting']['creditnames']<!--{/if}-->', defaultstyle = '$_G[style][defaultextstyle]', REPORTURL = '$_G[currenturl_encode]', SITEURL = '$_G[siteurl]', JSPATH = '$_G[setting][jspath]', CSSPATH = '$_G[setting][csspath]', DYNAMICURL = '{$_G[dynamicurl] or ''}', DEFAULTAVATAR = '$_G[setting][defaultavatar]';</script>
	<script type="text/javascript" src="{$_G[setting][jspath]}common.js?{VERHASH}"></script>
	<!--{if empty($_GET['diy'])}--><!--{eval $_GET['diy'] = '';}--><!--{/if}-->
	<!--{if !isset($topic)}--><!--{eval $topic = array();}--><!--{/if}-->
	<!--{eval require_once DISCUZ_ROOT.'./template/discuz_portal/common/pt_config.php';}-->
	<style type="text/css">$ptc[rootvars]</style>
	<!--{if $ptc['customcss']}--><style type="text/css">$ptc[customcss]</style><!--{/if}-->
