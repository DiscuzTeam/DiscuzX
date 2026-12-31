<?php echo ''; ?>
<!--{template common/header_ajax}-->
<div class="doing_form" id="{$_GET['key']}_form_{$doid}_0"></div>
<!--{if $comment_multi[$doid]}-->
<script reload="1">docomment_form({$doid}, 0, '{$_GET['key']}');</script>
<!--{/if}-->

<!--{if $list}-->

<!--{loop $list $value}-->
	<!--{if $value['is_toggle']}-->
	<!-- 展开/折叠按钮 -->
	<div id="comment_{$value['id']}_li" class="doing_comment_list cl{$value['class']}" style="{$value['style']}">
		<a href="javascript:;" class="toggle-comment-btn" data-root-id="{$value['root_id']}" data-count="{$value['hide_count']}" data-expanded="0" aria-expanded="false" data-text-more="{lang doing_comment_viewmore}" data-text-less="{lang doing_comment_collapse}" onclick="toggle_child_comments({$value['root_id']}, this);"><i class="fico-right toggle-icon"></i><span class="toggle-text"><!--{eval echo str_replace('@num@', $value['hide_count'], lang('home/template', 'doing_comment_viewmore'));}--></span></a>
	</div>
	<!--{else}-->
	<!-- 普通评论 -->
	 <div id="comment_{$value['id']}_li" class="doing_list cl cl{$value['class']} <!--{if $value['is_hidden']}--> hidden-comment <!--{/if}-->" style="{$value['style']}" <!--{if $value['root_id']}--> data-root-id="{$value['root_id']}" <!--{/if}--> >
		<div class="doing_list_item">
			<div class="doing_avatar">
				<a href="home.php?mod=space&uid=$value[uid]" c="1"><!--{avatar($value['uid'], 'small')}--></a>
			</div>
			<div class="item_right">
				<div class="item_author_box">
					<!--{if $value['username']}-->
					<a href="home.php?mod=space&uid={$value['uid']}" c="1" class="author_name">{$value['username']}</a>
					<!--{/if}-->
					<!--{if $value['side'] == 'pro'}--><em class="doing_cm_side pro">{lang doing_debate_pro}</em><!--{elseif $value['side'] == 'con'}--><em class="doing_cm_side con">{lang doing_debate_con}</em><!--{/if}-->
				</div>
				<div class="item_info_date">
					<span ><!--{date($value['dateline'], 'Y-n-j H:i')}--></span>
					<span >{lang comefrom} {$value['iplocation']}</span>
				</div>
				<div class="item_content">
					<div class="item_content_box mbm">
						<!--{if $value['reply_to_user']}-->
						<span class="">{lang reply} <a href="home.php?mod=space&uid=$value['reply_uid']" c="1" class="author_name">$value['reply_to_user']</a>: </span>
						<!--{/if}-->
						$value['message']
					</div>
				</div>
				<div class="item_info">
					<div class="item_info_interactions">
						<div class="interactions_left">
							<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
							<a href="javascript:;" class="doing_action_btn docomment_recommend_btn" data-docid="{$value['id']}" data-status="{$value['recommendstatus']}" data-label="{lang doing_comment_recommend}" data-formhash="{FORMHASH}" onclick="docomment_recommend({$value['id']}, this);"><i class="fico-thumbup <!--{if $value['recommendstatus']}-->fc-i<!--{else}-->fc-s<!--{/if}-->"></i><span><!--{if $value['recomends']}-->$value[recomends]<!--{else}-->{lang doing_comment_recommend}<!--{/if}--></span></a>
							<a href="javascript:;" onclick="docomment_form($value['doid'], $value['id'], '$_GET['key']');" class="doing_action_btn"><i class="fico-comment"></i><span>{lang reply}</span></a>
							<!--{elseif $value['recomends']}-->
							<span class="doing_action_btn docomment_recommend_btn is-static" data-status="0"><i class="fico-thumbup fc-s"></i><span>$value[recomends]</span></span>
							<!--{/if}-->
							<!--{if $value['uid'] == $_G['uid'] || $dv['uid'] == $_G['uid'] || checkperm('managedoing')}-->
							<a href="home.php?mod=spacecp&ac=doing&op=delete&doid=$value['doid']&docid=$value['id']&handlekey=doinghk_{$value['doid']}_$value['id']" id="{$_GET['key']}_doing_delete_{$value['doid']}_{$value['id']}" onclick="showWindow(this.id, this.href, 'get', 0);" class="doing_action_btn"><i class="fico-delete"></i><span>{lang delete}</span></a>
							<!--{/if}-->
						</div>
					</div>
				</div>
				<div class="doingreply_form" id="{$_GET['key']}_form_{$value['doid']}_{$value['id']}"></div>
			</div>
		</div>
	</div>

	<!--{/if}-->
<!--{/loop}-->
<!--{if $has_more}-->
<div class="more_comments xg1">
	<a href="home.php?mod=space&do=doing&doid={$doid}">{lang click_view_all}</a>
</div>
<!--{/if}-->

<script>
// 评论分页加载功能
function docomment_get_page(doid, key, page) {
	var showid = key + '_' + doid;
	var url = 'home.php?mod=spacecp&ac=doing&op=getcomment&handlekey=msg_'+doid+'&doid='+doid+'&key='+key+'&page_c='+page;
	if (typeof current_comment_pages === 'undefined') {
		current_comment_pages = {};
	}
	current_comment_pages[doid] = page;
	ajaxget(url, showid);
}
</script>
<!--{else}-->
<div class="doing_empty">{lang doing_no_replay}</div>
<!--{/if}-->
<!--{if $comment_multi[$doid] && !$is_ajax_list}-->
<div class="pgs cl mtm">{$comment_multi[$doid]}</div>
<!--{/if}-->

<!--{template common/footer_ajax}-->