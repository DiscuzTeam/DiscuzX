<?php exit('Access Denied');?>
<!--{template common/header_ajax}-->
<div id="{$_GET['key']}_form_{$doid}_0" class="doing_form"></div>

<!--{if $list}-->
<div class="lc-comment-list">
	<!--{loop $list $value}-->
	<!--{if $value['is_toggle']}-->
	<div class="lc-comment-toggle" id="comment_{$value['id']}_li" data-root-id="{$value['root_id']}">
		<a href="javascript:;" class="lc-toggle-btn" data-root-id="{$value['root_id']}" data-count="{$value['hide_count']}" onclick="toggle_child_comments({$value['root_id']});return false;">
			<span class="lc-toggle-icon">+</span><span class="lc-toggle-label">{lang lc_211}{$value['hide_count']}{lang lc_212}</span>
		</a>
	</div>
	<!--{else}-->
	<div id="comment_{$value['id']}_li" class="lc-comment<!--{if !empty($value['is_child'])}--> lc-comment--child<!--{/if}--><!--{if !empty($value['is_hidden'])}--> is-hidden<!--{/if}-->"<!--{if !empty($value['root_id'])}--> data-root-id="{$value['root_id']}"<!--{/if}--><!--{if !empty($value['is_hidden'])}--> data-lc-hidden="1"<!--{/if}-->>
		<div class="lc-comment-avatar"><a href="home.php?mod=space&uid={$value['uid']}" c="1"><!--{avatar($value['uid'], 'small')}--></a></div>
		<div class="lc-comment-main">
			<div class="lc-comment-head">
				<a class="lc-comment-name" href="home.php?mod=space&uid={$value['uid']}" c="1">{$value['username']}</a>
				<!--{if !empty($value['side']) && $value['side'] == 'pro'}--><em class="doing_cm_side pro lc-comment-side lc-comment-side--pro">{lang doing_debate_pro}</em><!--{elseif !empty($value['side']) && $value['side'] == 'con'}--><em class="doing_cm_side con lc-comment-side lc-comment-side--con">{lang doing_debate_con}</em><!--{/if}-->
				<!--{if $value['reply_to_user']}--><span class="lc-comment-reply">{lang lc_215} <a href="home.php?mod=space&uid={$value['reply_uid']}" c="1">{$value['reply_to_user']}</a></span><!--{/if}-->
				<time class="lc-comment-time"><!--{date($value['dateline'], 'Y-n-j H:i')}--></time>
			</div>
			<div class="lc-comment-text">$value['message']</div>
			<div class="lc-comment-acts">
				<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
				<a href="javascript:;" class="docomment_recommend_btn lc-comment-like" data-docid="{$value['id']}" data-status="{$value['recommendstatus']}" data-label="{lang doing_comment_recommend}" data-formhash="{FORMHASH}" onclick="docomment_recommend({$value['id']}, this);return false;"><i class="fico-thumbup <!--{if !empty($value['recommendstatus'])}-->fc-i<!--{else}-->fc-s<!--{/if}-->" aria-hidden="true"></i> <span><!--{if !empty($value['recomends'])}-->$value[recomends]<!--{else}-->{lang doing_comment_recommend}<!--{/if}--></span></a>
				<a href="javascript:;" onclick="docomment_form({$value['doid']}, {$value['id']}, '{$_GET['key']}');return false;">{lang reply}</a>
				<!--{/if}-->
				<!--{if !empty($value['can_delete'])}-->
				<a href="home.php?mod=spacecp&ac=doing&op=delete&doid={$value['doid']}&docid={$value['id']}&handlekey=doinghk_{$value['doid']}_{$value['id']}" id="{$_GET['key']}_doing_delete_{$value['doid']}_{$value['id']}" onclick="showWindow(this.id, this.href, 'get', 0);return false;">{lang delete}</a>
				<!--{/if}-->
			</div>
			<div class="lc-comment-form" id="{$_GET['key']}_form_{$value['doid']}_{$value['id']}"></div>
		</div>
	</div>
	<!--{/if}-->
	<!--{/loop}-->
</div>
<!--{if $has_more}-->
<div class="lc-comment-more"><a href="home.php?mod=space&do=doing&doid={$doid}">{lang click_view_all}</a></div>
<!--{/if}-->
<!--{else}-->
<div class="lc-comment-empty">{lang lc_216}</div>
<!--{/if}-->

<!--{if $comment_multi[$doid] && empty($is_ajax_list)}-->
<div class="lc-pager pgs cl mtm">{$comment_multi[$doid]}</div>
<!--{/if}-->

<!--{template common/footer_ajax}-->
