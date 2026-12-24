<?php exit('Access Denied');?>
<!--{if $list}-->
<ul class="doing_cm_list">
<!--{loop $list $value}-->
	<li id="comment_{$value['id']}_li" class="doing_cm_item cl{$value['class']}" style="$value['style']">
		<div class="doing_cm_row{if $value['layer'] > 0} doing_cm_child{/if}">
			<!--{if $value['layer'] == 0}-->
			<div class="doing_cm_avt"><a href="home.php?mod=space&uid={$value['uid']}" c="1"><!--{avatar($value['uid'], 'small')}--></a></div>
			<!--{/if}-->
			<div class="doing_cm_body">
				<p class="doing_cm_text">
					<a href="home.php?mod=space&uid={$value['uid']}" class="doing_cm_author">{$value['username']}</a>
					<!--{if !empty($value['side']) && $value['side'] == 'pro'}--><em class="doing_cm_side pro">{lang doing_debate_pro}</em><!--{elseif !empty($value['side']) && $value['side'] == 'con'}--><em class="doing_cm_side con">{lang doing_debate_con}</em><!--{/if}-->
					<!--{if $value['reply_to_user']}-->
					<span class="doing_cm_replyto">{lang reply} <a href="home.php?mod=space&uid={$value['reply_uid']}">{$value['reply_to_user']}</a></span>
					<!--{/if}-->
					<span class="doing_cm_msg">：{$value['message']}</span>
				</p>
				<p class="doing_cm_meta">
					<span class="xg1"><!--{date($value['dateline'], 'u')}--></span>
					<span class="doing_cm_ops">
					<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
					<a href="javascript:;" class="doing_action_btn docomment_recommend_btn" data-docid="{$value['id']}" data-status="{$value['recommendstatus']}" data-label="{lang doing_comment_recommend}" data-formhash="{FORMHASH}" onclick="docomment_recommend({$value['id']}, this);"><i class="fico-thumbup <!--{if !empty($value['recommendstatus'])}-->fc-i<!--{else}-->fc-s<!--{/if}-->"></i> <span><!--{if !empty($value['recomends'])}-->$value[recomends]<!--{else}-->{lang doing_comment_recommend}<!--{/if}--></span></a>
					<a href="javascript:;" class="doing_action_btn" onclick="docomment_form({$value['doid']}, {$value['id']}, '{$_GET['key']}');"><i class="fico-comment"></i><span>{lang reply}</span></a>
					<!--{/if}-->
					<!--{if $value['uid'] == $_G['uid'] || $dv['uid'] == $_G['uid'] || checkperm('managedoing')}-->
					<a href="home.php?mod=spacecp&ac=doing&op=delete&doid={$value['doid']}&docid={$value['id']}&handlekey=doinghk_{$value['doid']}_{$value['id']}" id="{$_GET['key']}_doing_delete_{$value['doid']}_{$value['id']}" class="doing_action_btn" onclick="showWindow(this.id, this.href, 'get', 0);"><i class="fico-delete"></i><span>{lang delete}</span></a>
					<!--{/if}-->
					</span>
				</p>
				<div id="{$_GET['key']}_form_{$value['doid']}_{$value['id']}"></div>
			</div>
		</div>
	</li>
<!--{/loop}-->
</ul>
<!--{else}-->
<p>没有评论数据</p>
<!--{/if}-->
<div class="tri"></div>
