<?php exit('Access Denied'); ?>
<!--{template common/header}-->

<div class="header cl">
	<div class="mz"><a href="javascript:history.back();"><i class="dm-c-left"></i></a></div>
	<h2>{lang doing}</h2>
	<div class="my"><a href="home.php?mod=spacecp&ac=doing"><i class="dm-edit"></i></a></div>
</div>
<div class="dhnav_box">
	<div class="dhnv cl">
		<div id="dhnav_li">
			<ul class="swiper-wrapper">
				<li class="swiper-slide{if $_GET['view'] == 'all'} mon{/if}"><a href="home.php?mod=space&do=$do&view=all">{lang view_all}</a></li>
				<li class="swiper-slide{if $_GET['view'] == 'me'} mon{/if}"><a href="home.php?mod=space&do=$do&view=me">{lang doing_view_me}</a></li>
				<!--{if helper_access::check_module('follower')}-->
				<li class="swiper-slide{if $_GET['view'] == 'follow'} mon{/if}"><a href="home.php?mod=space&do=$do&view=follow">{lang me_follow_doing}</a></li>
				<!--{/if}-->
				<!--{if helper_access::check_module('friend')}-->
				<li class="swiper-slide{if $_GET['view'] == 'we'} mon{/if}"><a href="home.php?mod=space&do=$do&view=we">{lang me_friend_doing}</a></li>
				<!--{/if}-->
			</ul>
		</div>
	</div>
</div>
<script type="text/javascript">
	initdhnav("#dhnav_li");
</script>
<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
<!-- 微博式顶部内嵌发布框：登录用户直接在当前页发布记录 -->
<div class="doing_quickpost">
	<!--{template home/space_doing_form}-->
</div>
<!--{/if}-->
<script type="text/javascript">
// DPlayer 资源加载状态（移动端 common.js 无 html5Player，需自行加载）
// 注意：必须定义在记录列表之前，视频项的内联脚本在解析时就会调用
var doingDpLoaded = false;
var doingDpLoading = false;
var doingDpCallbacks = [];
function doingVideoPlayer(id, src) {
	var box = document.getElementById(id);
	if (!box) {
		return;
	}
	var start = function() {
		box.innerHTML = '';
		new DPlayer({
			container: box,
			autoplay: false,
			preload: 'none',
			mutex: true,
			video: {
				url: src,
				pic: src + '.thumb.jpg'
			}
		});
	};
	if (typeof DPlayer !== 'undefined') {
		start();
		return;
	}
	doingDpCallbacks.push(start);
	if (!doingDpLoaded && !doingDpLoading) {
		doingDpLoading = true;
		var css = document.createElement('link');
		css.rel = 'stylesheet';
		css.href = STATICURL + 'js/player/dplayer.min.css';
		document.head.appendChild(css);
		var js = document.createElement('script');
		js.src = STATICURL + 'js/player/dplayer.min.js';
		js.onload = function() {
			doingDpLoaded = true;
			var cbs = doingDpCallbacks;
			doingDpCallbacks = [];
			for (var i = 0; i < cbs.length; i++) {
				cbs[i]();
			}
		};
		document.body.appendChild(js);
	}
	var timer = setInterval(function() {
		if (typeof DPlayer !== 'undefined') {
			clearInterval(timer);
			var cbs = doingDpCallbacks;
			doingDpCallbacks = [];
			for (var i = 0; i < cbs.length; i++) {
				cbs[i]();
			}
		}
	}, 100);
	setTimeout(function() {
		clearInterval(timer);
	}, 10000);
}
</script>
<div class="doing_list threadlist_box cl">
	<div class="doing_list_box threadlist cl">
		<!--{if $tagname}-->
		<p class="p10 tbmu cl">{lang doing_tag_record} <span style="color: red; font-weight: 700;">#{$tag['tagname']}#</span> {lang doing_record_list}</p>
		<!--{/if}-->
		<!--{if $dolist}-->
		<!--{loop $dolist $dv}-->
		<!--{eval $doid = $dv['doid'];}-->
		<!--{eval $_GET['key'] = $key = random(8);}-->
		<div class="doing_card">
			<div class="doing_card_content">
				<div class="doing_card_top">
					<div class="doing_card_top_left">
						<div class="hl-author-icon">
							<span class="mio-avatar-badge">
								<a href="home.php?mod=space&uid=$dv['uid']&do=profile" class="mio-avatar">
									<!--{avatar($dv['uid'],'small')}-->
								</a>
							</span>
						</div>
						<div class="doing_card_info">
							<div class="doing_card_info_top">
								<a href="home.php?mod=space&uid=$dv['uid']&do=profile" id="author_$value['cid']" class="doing_card_info_name">$dv['username']</a>
							</div>
							<div class="doing_card_info_top">
								<span class="xg1"><!--{date($dv['dateline'], 'u')}--></span>
								<!--{if $_G['setting']['showiplocation']}--><span class="pl15 xg1">$dv['iplocation']</span><!--{/if}-->
							</div>
						</div>

					</div>
				</div>
				<div class="doing_card_text">
					<div class="doing_card_text_textcontent">
						<!--{if !$dv['article']}-->
						<div id="comment_$doid" class="newmessage{if $value['magicflicker']} magicflicker{/if}">$dv[message]<!--{if $dv['status'] == 1}--> <span style="font-weight: bold;">({lang moderate_need})</span><!--{/if}--></div>
						<!--{/if}-->
						<!--{if $dv['article']}-->
						<div class="doing_article{if $dv['article']['price']} doing_article_paid{/if}" data-doid="{$doid}">
							<div class="doing_article_head">
								<i class="fico-doing"></i>
								<span class="doing_article_title">{$dv['article']['title']}</span>
								<!--{if $dv['article']['fansonly']}--><em class="doing_article_badge">{lang doing_article_badge_fans}</em><!--{/if}-->
								<!--{if $dv['article']['price']}--><em class="doing_article_badge"><!--{if $dv['article']['paid']}-->{lang doing_article_badge_paid}<!--{else}-->{lang doing_article_badge_price} {$dv['article']['price']} {$dv['article']['creditunit']}<!--{/if}--></em><!--{/if}-->
							</div>
							<!--{if $dv['article']['content']}-->
							<div class="doing_article_body">{$dv['article']['content']}</div>
							<!--{else}-->
							<div class="doing_article_excerpt">{$dv['article']['excerpt']}</div>
							<!--{if $dv['article']['needfan']}-->
							<div class="doing_article_paywall doing_article_fanswall">
								<i class="fico-lock"></i>
								<span class="doing_article_paytip">{lang doing_article_fans_only}</span>
								<!--{if $dv['article']['canfollow']}-->
								<a href="javascript:;" class="doing_article_paybtn doing_article_followbtn" onclick="doingArticleFollow(this, {$dv[uid]});">{lang doing_article_follow_author}</a>
								<!--{elseif !$_G['uid']}-->
								<a href="member.php?mod=logging&action=login" class="doing_article_paybtn doing_article_followbtn">{lang doing_article_fanslogin}</a>
								<!--{else}-->
								<span class="xg1">{lang doing_article_fans_unavailable}</span>
								<!--{/if}-->
							</div>
							<!--{/if}-->
							<!--{if $dv['article']['canpay']}-->
							<div class="doing_article_paywall">
								<i class="fico-lock"></i>
								<span class="doing_article_paytip">{lang doing_article_paytip} {$dv['article']['price']} {$dv['article']['creditunit']}</span>
								<a href="javascript:;" class="doing_article_paybtn" data-price="{$dv['article']['price']}" data-unit="{$dv['article']['creditunit']}" onclick="doingArticlePay(this, {$doid});">{lang doing_article_pay}</a>
							</div>
							<!--{elseif $dv['article']['paypaused'] && !$dv['article']['needfan']}-->
							<div class="doing_article_paywall"><i class="fico-lock"></i><span class="xg1">{lang doing_article_paypaused}</span></div>
							<!--{elseif !$dv['article']['needfan'] && !$_G['uid']}-->
							<div class="doing_article_paywall">
								<i class="fico-lock"></i>
								<a href="member.php?mod=logging&action=login">{lang doing_article_paylogin}</a>
							</div>
							<!--{/if}-->
							<!--{/if}-->
							<div class="doing_article_foot">
								<!--{if $dv['article']['paycount']}--><span class="doing_article_paycount"><!--{eval echo str_replace('@num@', $dv['article']['paycount'], lang('home/template', 'doing_article_paycount'));}--></span><!--{/if}-->
								<!--{if $dv['article']['author']}--><a href="javascript:;" class="doing_article_payers_btn" onclick="doingArticlePayers({$doid});">{lang doing_article_payers_title}</a><!--{/if}-->
								<!--{if !$isdoingdetail}--><a href="home.php?mod=space&do=doing&doid={$doid}" class="doing_article_more">{lang doing_article_readmore}</a><!--{/if}-->
							</div>
						</div>
						<!--{/if}-->
						<!--{if $dv['poll']}-->
						<div class="doing_poll doing_poll_touch" data-doid="{$doid}" data-multi="{$dv['poll']['multi']}" data-canvote="{$dv['poll']['canvote']}" data-showresult="{$dv['poll']['showresult']}" data-expire="{$dv['poll']['expire']}">
							<div class="doing_poll_head">
								<i class="fico-vote"></i>
								<span class="doing_poll_title">{lang doing_poll_title}</span>
								<!--{if $dv['poll']['multi']}--><em class="doing_poll_badge">{lang doing_poll_multi_tip}</em><!--{/if}-->
							</div>
							<div class="doing_poll_opts">
								<!--{loop $dv['poll']['opts'] $opt}-->
								<label class="doing_poll_opt{if $opt['voted']} voted{/if}" data-optid="{$opt['id']}">
									<input type="<!--{if $dv['poll']['multi']}-->checkbox<!--{else}-->radio<!--{/if}-->" name="poll_opt_{$doid}" value="{$opt['id']}"{if $opt['voted']} checked{/if}{if !$dv['poll']['canvote']} disabled{/if}>
									<span class="doing_poll_label">{$opt['label']}</span>
									<span class="doing_poll_bar"><i style="width:{$opt['percent']}%"></i></span>
									<span class="doing_poll_count">{$opt['count']}</span>
								</label>
								<!--{/loop}-->
							</div>
							<div class="doing_poll_foot">
								<span class="doing_poll_stat">{$dv['poll']['voters']} {lang doing_poll_voters}</span>
								<!--{if $dv['poll']['expire']}--><span class="doing_poll_deadline">{lang doing_poll_deadline} <!--{date($dv['poll']['expire'], 'u')}--></span><!--{/if}-->
								<!--{if $dv['poll']['canvote']}-->
								<a href="javascript:;" class="doing_poll_submit" onclick="doingPollVote(this, {$doid});">{lang doing_poll_vote}</a>
								<!--{elseif $dv['poll']['hasvoted']}-->
								<span class="doing_poll_voted">{lang doing_poll_voted}</span>
								<!--{elseif $dv['poll']['expired']}-->
								<span class="doing_poll_expired">{lang doing_poll_expired}</span>
								<!--{elseif !$_G['uid']}-->
								<a href="javascript:;" class="doing_poll_login" onclick="location.href='member.php?mod=logging&action=login';">{lang doing_poll_login}</a>
								<!--{/if}-->
							</div>
						</div>
						<!--{/if}-->
						<!--{if $dv['debate']}-->
						<div class="doing_debate doing_debate_touch" data-doid="{$doid}" data-closed="{$dv['debate']['closed']}" data-showscore="{$dv['debate']['showscore']}">
							<div class="doing_debate_head">
								<i class="fico-vs"></i>
								<span class="doing_debate_title">{lang doing_debate_title}</span>
								<em class="doing_debate_state doing_debate_badge{if $dv['debate']['closed']} closed{/if}">{if $dv['debate']['closed']}{lang doing_debate_closed}{else}{lang doing_debate_open}{/if}</em>
								<em class="doing_debate_winner doing_debate_badge winner"{if !$dv['debate']['winner']} style="display:none;"{/if}>{lang doing_debate_winner}: {if $dv['debate']['winner'] == 'pro'}{$dv['debate']['pro']['title']}{elseif $dv['debate']['winner'] == 'con'}{$dv['debate']['con']['title']}{/if}</em>
							</div>
							<div class="doing_debate_sides">
								<div class="doing_debate_side doing_debate_pro{if $dv['debate']['pro']['winner']} winner{/if}">
									<div class="doing_debate_side_head">
										<span class="doing_debate_side_name">{$dv['debate']['pro']['title']}</span>
										<span class="doing_debate_side_count">{$dv['debate']['pro']['count']} {lang doing_debate_points}</span>
									</div>
									<div class="doing_debate_side_score"><!--{if $dv['debate']['showscore']}-->{$dv['debate']['pro']['score']}<!--{else}-->--<!--{/if}--></div>
									<div class="doing_debate_bar"><i style="width:{$dv['debate']['pro']['percent']}%"></i></div>
								</div>
								<div class="doing_debate_side doing_debate_con{if $dv['debate']['con']['winner']} winner{/if}">
									<div class="doing_debate_side_head">
										<span class="doing_debate_side_name">{$dv['debate']['con']['title']}</span>
										<span class="doing_debate_side_count">{$dv['debate']['con']['count']} {lang doing_debate_points}</span>
									</div>
									<div class="doing_debate_side_score"><!--{if $dv['debate']['showscore']}-->{$dv['debate']['con']['score']}<!--{else}-->--<!--{/if}--></div>
									<div class="doing_debate_bar"><i style="width:{$dv['debate']['con']['percent']}%"></i></div>
								</div>
							</div>
							<!--{if $dv['debate']['rules']}-->
							<div class="doing_debate_rules"><i class="fico-info"></i>{lang doing_debate_rules}: {$dv['debate']['rules']}</div>
							<!--{/if}-->
							<div class="doing_debate_foot">
								<!--{if $dv['debate']['mystance']}--><span class="doing_debate_my">{lang doing_debate_my_side}: <!--{if $dv['debate']['mystance'] == 'pro'}-->{lang doing_debate_pro}<!--{else}-->{lang doing_debate_con}<!--{/if}--></span><!--{/if}-->
								<!--{if $dv['debate']['deadline']}--><span class="doing_debate_deadline">{lang doing_debate_deadline} <!--{date($dv['debate']['deadline'], 'u')}--></span><!--{/if}-->
								<!--{if $dv['debate']['canjoin'] && !$dv['debate']['mystance']}-->
								<span class="doing_debate_join">
									<a href="javascript:;" class="doing_debate_join_btn pro" title="{$dv['debate']['pro']['title']}" onclick="doingDebateJoin({$doid}, 'pro');">{lang doing_debate_join_pro}</a>
									<a href="javascript:;" class="doing_debate_join_btn con" title="{$dv['debate']['con']['title']}" onclick="doingDebateJoin({$doid}, 'con');">{lang doing_debate_join_con}</a>
								</span>
								<!--{elseif !$_G['uid'] && !$dv['debate']['closed']}-->
								<a href="javascript:;" class="doing_debate_login" onclick="location.href='member.php?mod=logging&action=login';">{lang doing_debate_login}</a>
								<!--{/if}-->
								<span class="doing_debate_judge"{if !$dv['debate']['canjudge'] || $dv['debate']['closed']} style="display:none;"{/if}>
									<a href="javascript:;" class="doing_debate_judge_btn" onclick="doingDebateJudge(this, {$doid}, 'close', '');">{lang doing_debate_close}</a>
									<a href="javascript:;" class="doing_debate_judge_btn" title="{$dv['debate']['pro']['title']}" onclick="doingDebateJudge(this, {$doid}, 'winner', 'pro');">{lang doing_debate_judge_pro}</a>
									<a href="javascript:;" class="doing_debate_judge_btn" title="{$dv['debate']['con']['title']}" onclick="doingDebateJudge(this, {$doid}, 'winner', 'con');">{lang doing_debate_judge_con}</a>
								</span>
							</div>
						</div>
						<!--{/if}-->
						<!--{if $dv['attachments']}-->
						<div class="doing_card_piclistbox">
							<div class="doing_card_piclist">
								<!--{loop $dv['attachments'] $attach}-->
								<!--{if $attach['isimage']}-->
								<div class="doing_card_piclist_item "><img lass="hl_noloadimage lazy lazy-fade-in" width="300" height="300" src="{$attach['thumb']}" data-src="{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/{$attach['attachment']}" zoomfile="{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/{$attach['attachment']}"></div>
								<!--{else}-->
								<div class="doing_card_video_item"><div id="doingvideo_$attach[aid]"></div></div>
								<script type="text/javascript">doingVideoPlayer('doingvideo_$attach[aid]', '{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/$attach[attachment]');</script>
								<!--{/if}-->
								<!--{/loop}-->
							</div>
						</div>
						<!--{/if}-->
					</div>
				</div>
				<!--{if $dv['body_template']}-->
					<div class="share_card_box mbm {$dv['type']} cl">
						<!--{if $dv['image']}-->
						<div class="share_card_img">
							<a href="$dv[image_link]" target="_blank" style="background: url($dv[image]) 50% 50%;background-size: cover;" ></a>
						</div>
						<!--{/if}-->
						<div class="share_card_imnfo">
							$dv[body_template]
						</div>
					</div>
				<!--{/if}-->
				<div class="doing_card_bottom">
					<div class="doing_card_bottom_left">
						<span class="doing_card_info-bottom-info"></span>
					</div>
					<div class="doing_card_bottom_right">
						<!--{if helper_access::check_module('doing')}-->
						<!--{if $isdoingdetail}-->
						<!-- 单条记录详情页：弹出评论框 -->
						<a href="home.php?mod=spacecp&ac=doing&op=docomment&handlekey=msg_0&doid=$doid&docid=0&key=$key" class="doing_action_btn recommend{if $_G['uid']} dialog{/if}" data-doid="$doid">
							<i class="fico-comment"></i>
							<span class="bottom_num"><!--{if $dv['replynum']}-->$dv['replynum']<!--{else}-->{lang reply}<!--{/if}--></span>
						</a>
						<!--{else}-->
						<!-- 列表页面：跳转详情页 -->
						<a href="home.php?mod=space&do=doing&doid=$doid" class="doing_action_btn recommend doing_comment_btn" data-doid="$doid">
							<i class="fico-comment"></i>
							<span class="bottom_num"><!--{if $dv['replynum']}-->$dv['replynum']<!--{else}-->{lang reply}<!--{/if}--></span>
						</a>
						<!--{/if}-->
						<!--{/if}-->
						<a href="javascript:;" class="doing_action_btn recommend doing_recommend_btn" data-doid="$doid" data-status="<!--{if $dv['recommendstatus']}-->1<!--{else}-->0<!--{/if}-->">
							<i class="<!--{if $dv['recommendstatus']}-->fico-thumbup fc-i<!--{else}-->fico-thumbup fc-s<!--{/if}-->"></i>
							<span class="bottom_num recommend_count"><!--{if $dv['recomends']}-->$dv['recomends']<!--{else}-->{$_G['setting']['recommendthread']['addtext']}<!--{/if}--></span>
						</a>
						<a href="home.php?mod=spacecp&ac=doing&type=doing&id={$doid}" class="doing_action_btn doing_share_btn {if $_G['uid']} dialog{/if}" data-doid="$doid" title="{lang share}">
							<i class="fico-launch fc-s"></i>
							<span class="bottom_num"><!--{if $dv['sharetimes']}-->$dv['sharetimes']<!--{else}-->{lang share}<!--{/if}--></span>
						</a>
						<!--{if $dv['uid']==$_G['uid'] || checkperm('managedoing')}-->
						<a href="home.php?mod=spacecp&ac=doing&op=delete&doid=$doid&docid=$dv['id']&handlekey=doinghk_{$doid}_$dv['id']" id="{$key}_doing_delete_{$doid}_{$dv['id']}" class="doing_action_btn recommend{if $_G['uid']} dialog{/if}">
							<i class="fico-delete"></i>
							<span class="bottom_num">{lang delete}</span>
						</a>
						<!--{/if}-->
					</div>
				</div>
				<!--{if $dv['hotcomments']}-->
				<div class="doing_hotcomments">
					<!--{loop $dv['hotcomments'] $cm}-->
					<div class="doing_hotcomment">
						<div class="doing_hotcomment_avt"><a href="home.php?mod=space&uid=$cm['uid']"><!--{avatar($cm['uid'],'small')}--></a></div>
						<div class="doing_hotcomment_body">
							<p class="doing_hotcomment_text">
								<a href="home.php?mod=space&uid=$cm['uid']" class="doing_hotcomment_author">$cm['username']</a>
								<span class="doing_hotcomment_msg">：$cm['message']</span>
							</p>
							<p class="doing_hotcomment_meta"><span><!--{date($cm['dateline'], 'u')}--></span>
								<!--{if $_G['uid']}--><a href="javascript:;" class="doing_action_btn docomment_recommend_btn" data-docid="{$cm['id']}" data-status="{$cm['recommendstatus']}" onclick="docomment_recommend({$cm['id']}, this);"><i class="fico-thumbup <!--{if !empty($cm['recommendstatus'])}-->fc-i<!--{else}-->fc-s<!--{/if}-->"></i> <span><!--{if !empty($cm['recomends'])}-->$cm[recomends]<!--{else}-->{lang doing_comment_recommend}<!--{/if}--></span></a><!--{/if}-->
							</p>
						</div>
					</div>
					<!--{/loop}-->
					<!--{if $hotcomment_count[$doid] > count($dv['hotcomments'])}-->
					<a href="home.php?mod=space&do=doing&doid=$doid" class="doing_hotcomments_more"><!--{eval echo str_replace('@num@', $hotcomment_count[$doid], lang('home/template', 'doing_hotcomment_more'));}--><i class="dm-c-right"></i></a>
					<!--{/if}-->
				</div>
				<!--{/if}-->
			</div>
			<!--{if $isdoingdetail && $_G['uid']}-->
			<!-- 详情页：评论标题与计数静态输出，完整列表由 docomment_get 异步填充到 doing_comment_body -->
			<div class="doing_card_comment">
				<div class="doing_comment_head">
					<span class="doing_comment_title">{lang comment}</span>
					<!--{if $dv['replynum']}--><span class="doing_comment_count">$dv['replynum']</span><!--{/if}-->
				</div>
				<div id="{$key}dl{$doid}" class="doing_comment_body"></div>
			</div>
			<!--{/if}-->
		</div>
	<!--{/loop}-->

	<!--{if $multi}-->
	<div class="pgs cl mtm">$multi</div>
	<!--{/if}-->

	<!--{else}-->
	<div class="threadlist_box mt10 cl">
		<h4>{lang doing_no_replay}</h4>
	</div>
	<!--{/if}-->
</div>
</div>
<script type="html" id="commentItemTemplate">
	<!-- 完整的评论项模板 -->
	<div id="comment_{:id:}_li" class="{:comment_class:}" data-root-id="{:root_id:}">
		<!--{:avatar_html:}-->
		<div class="comment-content">
			<div class="comment-header">
				<a href="home.php?mod=space&uid={:uid:}" class="comment-author">{:username:}</a>
				<!--{:side_badge:}-->
				<!--{:reply_to_user:}-->
			</div>
			<div class="comment-body">{:message:}</div>
			<div class="comment-footer">
				<span class="comment-time">{:dateline_formatted:}</span>
				<div class="comment-actions">
					<!--{:recommend_btn:}-->
					<a href="home.php?mod=spacecp&ac=doing&op=docomment&handlekey=msg_{:doid:}&doid={:doid:}&docid={:docid:}&key={:key:}" class="doing_action_btn doing_action_reply dialog" onclick="return false;"><i class="fico-comment"></i><span>回复</span></a>
					<!--{:delete_btn:}-->
				</div>
			</div>
			<div id="{:key:}_form_{:doid:}_{:docid:}" class="comment-form-container"></div>
		</div>
	</div>
</script>

<script type="html" id="commentToggleTemplate">
	<!-- 评论展开/折叠按钮模板 -->
	<div class="comment-toggle" data-root-id="{:root_id:}">
		<a href="javascript:;" class="toggle-comment-btn" data-root-id="{:root_id:}" data-count="{:hide_count:}" data-expanded="0" aria-expanded="false" data-text-more="{:text_more:}" data-text-less="{:text_less:}" onclick="toggle_child_comments({:root_id:}, this);">
			<i class="dm-c-right toggle-icon"></i><span class="toggle-text">{:text_label:}</span>
		</a>
	</div>
</script>

<script type="html" id="commentListTemplate">
	<!-- 评论列表模板 -->
	<span id="{:key:}_form_{:doid:}_0"></span>
	<div class="doing-card-comments">
		{:comment_items:}
	</div>
	<!--{:load_more_html:}-->
	<div class="comment-triangle"></div>
</script>

<script type="html" id="noCommentsTemplate">
	<!-- 简化的无评论模板 -->
	<span id="{:key:}_form_{:doid:}_0"></span>
	<div class="no-comments">暂无评论，快来抢沙发吧！</div>
	<div class="comment-triangle"></div>
</script>

<script type="html" id="loadMoreBtnTemplate">
	<!-- 加载更多按钮模板 -->
	<a href="javascript:;" onclick="loadMoreComments({:doid:}, '{:key:}', {:next_page:});">加载更多评论...</a>
</script>

<script type="text/javascript">
// 保存当前页码的全局变量，与电脑版保持一致
var current_comment_pages = {};
var docomment_formhash = '{FORMHASH}';
var docomment_recommend_label = '{lang doing_comment_recommend}';
var docomment_text_more = '{lang doing_comment_viewmore}';
var docomment_text_less = '{lang doing_comment_collapse}';
var doingDebateLang = {
	open: '{lang doing_debate_open}',
	closed: '{lang doing_debate_closed}',
	winner: '{lang doing_debate_winner}',
	pro: '{lang doing_debate_pro}',
	con: '{lang doing_debate_con}',
	points: '{lang doing_debate_points}',
	failed: '{lang doing_debate_failed}'
};

// 生成单个评论项HTML - 使用<script type="html">模板
function generateCommentItemHTML(comment, doid, key) {
	// 如果是展开/折叠按钮，使用toggle模板
	if (comment.is_toggle) {
		var template = document.getElementById('commentToggleTemplate').innerHTML;
		var data = {
			root_id: comment.root_id || 0,
			hide_count: comment.hide_count || 0
		};
		var moreLabel = docomment_text_more.replace('@num@', data.hide_count);
		return template.replace(/{:root_id:}/g, data.root_id)
			.replace(/{:hide_count:}/g, data.hide_count)
			.replace(/{:text_more:}/g, docomment_text_more)
			.replace(/{:text_less:}/g, docomment_text_less)
			.replace(/{:text_label:}/g, moreLabel);
	}
	
	// 普通评论，使用commentItem模板
	var template = document.getElementById('commentItemTemplate').innerHTML;
	var commentClass = 'comment-item';
	if (comment.layer > 0) commentClass += ' comment-item-child';
	if (comment.is_hidden) commentClass += ' comment-item-hidden';
	
	// 生成头像HTML（一级、二级评论都显示头像，二级评论头像更小）
	var avatarHtml = '';
	{
		var avatarSize = comment.layer == 0 ? 34 : 24;
		avatarHtml = '<div class="comment-avatar"><a href="home.php?mod=space&uid=' + comment.uid + '"><img src="' + comment.avatar + '" alt="' + comment.username + '" class="avatar-small" style="width:' + avatarSize + 'px;height:' + avatarSize + 'px;"></a></div>';
	}
	
	// 生成辩论立场徽章HTML
	var sideBadgeHtml = '';
	if (comment.side === 'pro') {
		sideBadgeHtml = '<em class="doing_cm_side pro">' + doingDebateLang.pro + '</em>';
	} else if (comment.side === 'con') {
		sideBadgeHtml = '<em class="doing_cm_side con">' + doingDebateLang.con + '</em>';
	}

	// 生成回复信息HTML
	var replyToUserHtml = '';
	if (comment.reply_to_user) {
		replyToUserHtml = '<span class="comment-reply-to">回复 <a href="home.php?mod=space&uid=' + comment.reply_uid + '">' + comment.reply_to_user + '</a></span>';
	}
	
	// 生成删除按钮HTML
	var deleteBtnHtml = '';
	if (comment.can_delete) {
		deleteBtnHtml = '<a href="home.php?mod=spacecp&ac=doing&op=delete&doid=' + comment.doid + '&docid=' + comment.id + '&handlekey=doinghk_' + comment.doid + '_' + comment.id + '" id="' + key + '_doing_delete_' + comment.doid + '_' + comment.id + '" class="doing_action_btn doing_action_delete dialog"><i class="fico-delete"></i><span>删除</span></a>';
	}
	
	// 生成点赞按钮HTML
	var recommendBtnHtml = '';
	if (comment.id && parseInt(discuz_uid) && !comment.is_toggle) {
		var recommendActive = parseInt(comment.recommendstatus) ? 'fc-i' : 'fc-s';
		var recommendCount = parseInt(comment.recomends) || 0;
		var recommendText = recommendCount > 0 ? recommendCount : docomment_recommend_label;
		recommendBtnHtml = '<a href="javascript:;" class="doing_action_btn docomment_recommend_btn" data-docid="' + comment.id + '" data-status="' + (parseInt(comment.recommendstatus) ? 1 : 0) + '" onclick="docomment_recommend(' + comment.id + ', this);"><i class="fico-thumbup ' + recommendActive + '"></i> <span>' + recommendText + '</span></a>';
	} else if (comment.id && !comment.is_toggle && parseInt(comment.recomends) > 0) {
		recommendBtnHtml = '<span class="doing_action_btn docomment_recommend_btn is-static"><i class="fico-thumbup fc-s"></i> <span>' + parseInt(comment.recomends) + '</span></span>';
	}

	// 替换模板变量
	var html = template;
	html = html.replace(/{:id:}/g, comment.id);
	html = html.replace(/{:uid:}/g, comment.uid);
	html = html.replace(/{:username:}/g, comment.username);
	html = html.replace(/{:avatar:}/g, comment.avatar);
	html = html.replace(/{:message:}/g, comment.message);
	html = html.replace(/{:dateline_formatted:}/g, comment.dateline_formatted);
	html = html.replace(/{:doid:}/g, comment.doid);
	html = html.replace(/{:docid:}/g, comment.id);
	html = html.replace(/{:key:}/g, key);
	html = html.replace(/{:root_id:}/g, comment.root_id || 0);
	html = html.replace(/{:layer:}/g, comment.layer);
	html = html.replace(/{:comment_class:}/g, commentClass);
	html = html.replace(/{:avatar_html:}/g, avatarHtml);
	html = html.replace(/{:side_badge:}/g, sideBadgeHtml);
	html = html.replace(/{:reply_to_user:}/g, replyToUserHtml);
	html = html.replace(/{:delete_btn:}/g, deleteBtnHtml);
	html = html.replace(/{:recommend_btn:}/g, recommendBtnHtml);
	
	// 移除所有没有内容的注释标签
	html = html.replace(/<!--\s*-->\s*/g, '');
	
	return html;
}

// 生成评论列表HTML - 使用<script type="html">模板
function generateCommentHTML(data, doid, key) {
	// 如果没有评论，使用noComments模板
	if (!data.list || data.list.length === 0) {
		var template = document.getElementById('noCommentsTemplate').innerHTML;
		return template.replace(/{:key:}/g, key)
			.replace(/{:doid:}/g, doid);
	}
	
	// 有评论，使用commentList模板
	var template = document.getElementById('commentListTemplate').innerHTML;
	
	// 生成所有评论项的HTML
	var commentItemsHTML = '';
	for (var i = 0; i < data.list.length; i++) {
		commentItemsHTML += generateCommentItemHTML(data.list[i], doid, key);
	}
	
	// 生成加载更多按钮HTML
	var loadMoreHtml = '';
	var hasMore = data.total_pages > 1 && data.page < data.total_pages;
	if (hasMore) {
		var nextPage = data.page + 1;
		loadMoreHtml = '<div class="comment-load-more" data-doid="' + doid + '" data-key="' + key + '" data-next-page="' + nextPage + '">';
		loadMoreHtml += '<a href="javascript:;" onclick="loadMoreComments(' + doid + ', \'' + key + '\', ' + nextPage + ');">加载更多评论...</a>';
		loadMoreHtml += '</div>';
	}
	
	// 替换模板变量
	var html = template;
	html = html.replace(/{:key:}/g, key);
	html = html.replace(/{:doid:}/g, doid);
	html = html.replace(/{:comment_items:}/g, commentItemsHTML);
	html = html.replace(/{:load_more_html:}/g, loadMoreHtml);
	
	// 移除所有没有内容的注释标签
	html = html.replace(/<!--\s*-->/g, '');
	
	return html;
}

function toggle_child_comments(root_id, trigger) {
	var btn = trigger || document.querySelector('.toggle-comment-btn[data-root-id="' + root_id + '"]');
	if (!btn) {
		return;
	}
	var expanded = btn.getAttribute('data-expanded') === '1';
	var count = parseInt(btn.getAttribute('data-count'), 10) || 0;
	var hiddenComments = document.querySelectorAll('.comment-item-hidden[data-root-id="' + root_id + '"]');
	for (var i = 0; i < hiddenComments.length; i++) {
		hiddenComments[i].classList.toggle('comment-shown', !expanded);
	}
	btn.setAttribute('data-expanded', expanded ? '0' : '1');
	btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
	var text = btn.querySelector('.toggle-text');
	if (!text) {
		return;
	}
	if (expanded) {
		text.textContent = docomment_text_more.replace('@num@', count);
	} else {
		text.textContent = docomment_text_less;
	}
}

	function docomment_form(doid, docid, key) {
		var formId = key + '_form_' + doid + '_' + docid;
		var formContainer = document.getElementById(formId);
		
		if (formContainer && formContainer.innerHTML === '') {
			// 如果表单不存在，加载表单
			var url = 'home.php?mod=spacecp&ac=doing&op=docomment&handlekey=msg_' + doid + '&doid=' + doid + '&docid=' + docid + '&key=' + key + '&fragment=1';
			var xhr = new XMLHttpRequest();
			xhr.onreadystatechange = function() {
				if (xhr.readyState === 4 && xhr.status === 200) {
					formContainer.innerHTML = xhr.responseText;
				}
			};
			xhr.open('GET', url, true);
			xhr.send();
		} else if (formContainer) {
			// 如果表单已存在，切换显示/隐藏
			if (formContainer.style.display === 'none') {
				formContainer.style.display = '';
			} else {
				formContainer.style.display = 'none';
			}
		}
	}

	// 评论点赞 / 取消点赞
	function docomment_recommend(docid, obj) {
		if (!obj || obj.classList.contains('disabled')) {
			return;
		}
		if (!parseInt(discuz_uid)) {
			location.href = 'member.php?mod=logging&action=login&referer=' + encodeURIComponent(location.href);
			return;
		}
		var countElem = obj.querySelector('span');
		var iconElem = obj.querySelector('i');
		obj.classList.add('disabled');
		fetch('home.php?mod=spacecp&ac=doing&op=recommendcomment&docid=' + docid + '&docrecommend=1&formhash=' + encodeURIComponent(docomment_formhash))
			.then(function(response) {
				return response.json();
			})
			.then(function(data) {
				obj.classList.remove('disabled');
				if (data && data.message === 'docomment_recommend_success') {
					obj.setAttribute('data-status', data.status);
					if (countElem) {
						countElem.innerHTML = data.count > 0 ? data.count : docomment_recommend_label;
					}
					if (iconElem) {
						iconElem.className = data.status ? 'fico-thumbup fc-i' : 'fico-thumbup fc-s';
					}
					obj.classList.add('like-bump');
					setTimeout(function() {
						obj.classList.remove('like-bump');
					}, 360);
					// 记录辩论：论点点赞变化后同步刷新正反得分
					if (data.debate && data.doid && typeof doingDebateRender === 'function') {
						doingDebateRender(data.doid, data.debate);
					}
				}
			})
			.catch(function() {
				obj.classList.remove('disabled');
			});
	}

	// 移动端专用的评论加载函数，请求JSON数据并解析插入 - 定义在全局作用域
	function docomment_get(doid, key, page, append, callback) {
		var showid = key + '_' + doid;
		var opid = key + '_do_a_op_' + doid;
		var commentContainerId = key + 'dl' + doid;
		
		// 构建请求URL，Discuz!会自动判断移动端并返回JSON数据
		var url = 'home.php?mod=spacecp&ac=doing&op=getcomment&handlekey=msg_' + doid + '&doid=' + doid + '&key=' + key;
		
		// 处理页码逻辑
		var current_page = page || current_comment_pages[doid] || 1;
		current_comment_pages[doid] = current_page;
		
		// 检查当前页面URL是否包含doid参数（单条动态详情页）或是否已经保存了页码
		var currentUrl = window.location.href;
		if (currentUrl.indexOf('doid=') > -1 || typeof current_comment_pages[doid] !== 'undefined') {
			// 单条动态详情页或已经保存过页码，添加page_c参数
			url += '&page_c=' + current_page;
		}
		
		// 异步请求评论列表（JSON格式）
		var xhr = new XMLHttpRequest();
		xhr.onreadystatechange = function() {
			if (xhr.readyState === 4 && xhr.status === 200) {
				try {
					// 解析JSON数据
					var response = JSON.parse(xhr.responseText);
					
					// 将结果插入到 {$key}dl{$doid} 容器中
					var commentContainer = document.getElementById(commentContainerId);
					if (commentContainer) {
						if (append && response.list.length > 0) {
							// 追加评论到现有列表
							var commentsHtml = '';
							for (var i = 0; i < response.list.length; i++) {
								commentsHtml += generateCommentItemHTML(response.list[i], doid, key);
							}
							
							// 找到评论列表容器
							var commentList = commentContainer.querySelector('.doing-card-comments');
							if (commentList) {
								// 找到加载更多按钮，插入到其前面
								var loadMoreBtn = commentContainer.querySelector('.comment-load-more');
								if (loadMoreBtn) {
									loadMoreBtn.insertAdjacentHTML('beforebegin', commentsHtml);
								} else {
									// 如果没有加载更多按钮，直接添加到列表末尾
									commentList.insertAdjacentHTML('beforeend', commentsHtml);
								}
								
								// 更新加载更多按钮
			if (loadMoreBtn) {
				if (response.page < response.total_pages) {
					var nextPage = response.page + 1;
					loadMoreBtn.setAttribute('data-next-page', nextPage);
					var template = document.getElementById('loadMoreBtnTemplate').innerHTML;
					var data = {
						doid: doid,
						key: key,
						next_page: nextPage
					};
					var html = template.replace(/{:doid:}/g, data.doid)
						.replace(/{:key:}/g, data.key)
						.replace(/{:next_page:}/g, data.next_page);
					loadMoreBtn.innerHTML = html;
				} else {
					// 没有更多评论，移除加载更多按钮
					loadMoreBtn.remove();
				}
			}
							}
						} else {
							// 生成评论列表HTML并替换现有内容
							var html = generateCommentHTML(response, doid, key);
							commentContainer.innerHTML = html;
							// 显示评论容器
							commentContainer.style.display = '';
						}
					}
					// 评论渲染完成后触发回调（如单条详情页自动拉起回复框）
					if (typeof callback === 'function') {
						try {
							callback(response);
						} catch (e) {
							console.error('docomment_get callback error:', e);
						}
					}
				} catch (error) {
					console.error('JSON parse error:', error);
				}
			}
		};
		xhr.open('GET', url, true);
		xhr.send();
	}

	// 加载更多评论函数
	function loadMoreComments(doid, key, page) {
		docomment_get(doid, key, page, true);
	}

	// 使用Discuz原生样式，几乎不使用自定义CSS
var style = document.createElement('style');
style.textContent = `		/* 评论列表容器 */
		.doing-card-comments {
			padding: 2px 2px 0;
		}

		/* 一级评论：微博式 头像 + 昵称 + 内容 + 底部操作栏 */
		.comment-item {
			display: flex;
			padding: 14px 0;
			border-bottom: 1px solid var(--dz-BOR-ed);
		}
		.comment-item:last-child {
			border-bottom: none;
		}
		.comment-avatar {
			flex-shrink: 0;
			margin-right: 10px;
		}
		.comment-avatar img {
			width: 34px;
			height: 34px;
			border-radius: 50%;
			display: block;
		}
		.comment-content {
			flex: 1;
			min-width: 0;
		}
		.comment-header {
			display: flex;
			align-items: baseline;
			gap: 6px;
			margin-bottom: 5px;
		}
		.comment-author {
			font-size: 14px;
			font-weight: 600;
			color: var(--dz-BG-color);
			text-decoration: none;
		}
		.comment-reply-to {
			font-size: 12px;
			color: var(--dz-FC-999);
		}
		.comment-reply-to a {
			color: var(--dz-BG-color);
		}
		.comment-body {
			font-size: 14px;
			line-height: 21px;
			color: var(--dz-FC-333);
			word-break: break-all;
			overflow-wrap: break-word;
		}
		.comment-footer {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-top: 8px;
		}
		.comment-time {
			font-size: 12px;
			color: var(--dz-FC-999);
		}
		.comment-actions {
			display: flex;
			align-items: center;
			gap: 10px;
			font-size: 12px;
		}

		/* 二级评论：左侧竖线引导，24px 小头像，缩进对齐一级评论正文 */
		.comment-item-child {
			display: flex;
			margin: 0 0 0 44px;
			padding: 6px 0 6px 10px;
			background: transparent;
			border-left: 2px solid var(--dz-BOR-ed);
			border-radius: 0;
			border-bottom: none;
		}
		.comment-item-child .comment-avatar {
			flex-shrink: 0;
			margin-right: 8px;
		}
		.comment-item-child .comment-avatar img {
			width: 24px;
			height: 24px;
			border-radius: 50%;
			display: block;
		}
		.comment-item-child .comment-header {
			margin-bottom: 3px;
		}
		.comment-item-child .comment-author {
			font-size: 13px;
		}
		.comment-item-child .comment-body {
			font-size: 13px;
			line-height: 20px;
		}
		.comment-item-child .comment-footer {
			justify-content: flex-start;
			gap: 10px;
			margin-top: 4px;
		}
		.comment-item-child .comment-time {
			font-size: 12px;
		}
		.comment-item-child .comment-actions {
			gap: 8px;
		}
		.doing-card-comments .comment-item-child .doing_action_btn {
			height: 22px;
			line-height: 22px;
			padding: 0 8px;
			border-radius: 11px;
			background: var(--dz-BG-5);
		}
		.doing-card-comments .comment-item-child .doing_action_btn[data-status="1"] {
			background: rgba(255, 81, 44, .1);
		}
		.comment-item-child .doing_action_btn i,
		.comment-item-child .doing_action_btn span {
			font-size: 12px;
		}

		/* 隐藏的评论：靠 class 控制显隐，收起/展开只切换 comment-shown */
		.comment-item-hidden {
			display: none;
		}
		.comment-item-hidden.comment-shown {
			display: flex;
		}

		/* 展开/收起更多二级评论：与二级评论正文左对齐 */
		.comment-toggle {
			text-align: left;
			margin: 0 0 0 88px;
			padding: 0;
			font-size: 12px;
			line-height: 16px;
		}
		.comment-toggle .toggle-comment-btn {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			min-height: 32px;
			color: #7f8b96;
			text-decoration: none;
		}
		.comment-toggle .toggle-comment-btn:active {
			opacity: .6;
		}
		.comment-toggle .toggle-icon {
			display: inline-block;
			font-size: 12px;
			line-height: 1;
			transition: transform .2s ease;
		}
		.comment-toggle .toggle-comment-btn[data-expanded="1"] .toggle-icon {
			transform: rotate(90deg);
		}
		.comment-toggle .toggle-text {
			white-space: nowrap;
		}

		/* 加载更多评论：整块灰色按钮 */
		.comment-load-more {
			margin-top: 12px;
		}
		.comment-load-more a {
			display: block;
			text-align: center;
			padding: 10px 0;
			font-size: 13px;
			color: var(--dz-FC-999);
			background: var(--dz-BG-5);
			border-radius: 8px;
			text-decoration: none;
		}

		/* 无评论提示 */
		.no-comments {
			text-align: center;
			color: var(--dz-FC-999);
			padding: 20px;
			font-size: 13px;
		}
	`;
document.head.appendChild(style);
	document.addEventListener('DOMContentLoaded', function() {
		// 点赞功能
		var recommendBtns = document.querySelectorAll('.doing_recommend_btn');
		for (let i = 0; i < recommendBtns.length; i++) {
			recommendBtns[i].addEventListener('click', function() {
				if (this.classList.contains('disabled')) {
					return;
				}

				var doid = this.getAttribute('data-doid');
				var btn = this;
				var countElem = this.querySelector('.recommend_count');
				var iconElem = this.querySelector('i');

				btn.classList.add('disabled');
				fetch('home.php?mod=spacecp&ac=doing&op=recommend&doid=' + doid)
					.then(function(response) {
						return response.json();
					})
					.then(function(data) {
						btn.classList.remove('disabled');

						if (data && data.message === 'doing_recommend_success') {
							btn.setAttribute('data-status', data.status);
							countElem.innerHTML = data.count;

							if (parseInt(data.status) === 1) {
								iconElem.className = 'fico-thumbup fc-i';
							} else {
								iconElem.className = 'fico-thumbup fc-s';
							}
						} else {
							console.error('error:', data);
						}
					})
					.catch(function(error) {
								btn.classList.remove('disabled');
								console.error('error:', error);
						});
			});
		}

		// 仅单条记录详情页异步加载完整评论列表；列表页只外透热门评论
		<!--{if $isdoingdetail && !empty($dolist) && $_G['uid']}-->
		var doid = '<!--{$doid}-->';
		var key = '<!--{$key}-->';

		// 调用与电脑版一致的docomment_get函数
		// 评论列表渲染完成后自动拉起顶部回复框，对齐电脑端单条详情页交互
		docomment_get(doid, key, 1, false, function() {
			docomment_form(doid, 0, key);
		});

		// 自动加载更多评论功能
		var autoLoadEnabled = true;
		var isLoading = false;

		// 监听滚动事件，实现滑动到底部自动加载
		window.addEventListener('scroll', function() {
			if (!autoLoadEnabled || isLoading) {
				return;
			}

			// 计算滚动位置
			var scrollTop = window.scrollY || document.documentElement.scrollTop;
			var scrollHeight = document.body.scrollHeight || document.documentElement.scrollHeight;
			var clientHeight = window.innerHeight || document.documentElement.clientHeight;
			var distanceToBottom = scrollHeight - (scrollTop + clientHeight);

			// 检查是否滚动到底部（距离底部100px以内）
			if (distanceToBottom <= 100) {
				// 获取所有加载更多按钮
				var loadMoreBtns = document.querySelectorAll('.comment-load-more');
				if (loadMoreBtns.length > 0) {
					isLoading = true;
					// 触发最后一个加载更多按钮的点击事件（处理可能存在的多个动态）
					var lastLoadMoreBtn = loadMoreBtns[loadMoreBtns.length - 1];
					// 直接调用loadMoreComments函数，而不是依赖按钮点击
					var doid = lastLoadMoreBtn.getAttribute('data-doid');
					var key = lastLoadMoreBtn.getAttribute('data-key');
					var nextPage = lastLoadMoreBtn.getAttribute('data-next-page');
					if (doid && key && nextPage) {
						loadMoreComments(doid, key, nextPage);
					}
					// 设置加载状态，防止重复触发
					setTimeout(function() {
						isLoading = false;
					}, 1500); // 1.5秒后恢复加载状态，给足够的时间完成请求
				} else {
					// 没有更多评论，禁用自动加载
					autoLoadEnabled = false;
				}
			}
		});
		<!--{/if}-->
	});
</script>
<!--{if $_G['setting']['doingpollallow']}-->
<script type="text/javascript">
	var doingPollLang = {
		vote: '{lang doing_poll_vote}',
		voted: '{lang doing_poll_voted}',
		expired: '{lang doing_poll_expired}',
		voters: '{lang doing_poll_voters}',
		deadline: '{lang doing_poll_deadline}',
		choose: '{lang doing_poll_choose}'
	};
	var doingPollFormhash = '{FORMHASH}';

	function doingPollDate(ts) {
		var d = new Date(ts * 1000);
		var p = function(n) { return n < 10 ? '0' + n : n; };
		return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate()) + ' ' + p(d.getHours()) + ':' + p(d.getMinutes());
	}

	function doingPollError(msg) {
		if (typeof showError === 'function') {
			showError(msg);
		} else {
			alert(msg);
		}
	}

	function doingPollVote(btn, doid) {
		var box = btn.closest('.doing_poll');
		if (!box || box.getAttribute('data-canvote') !== '1') {
			return;
		}
		var checked = box.querySelectorAll('input:checked');
		if (!checked.length) {
			doingPollError(doingPollLang.choose);
			return;
		}
		var body = new URLSearchParams();
		body.append('formhash', doingPollFormhash);
		for (var i = 0; i < checked.length; i++) {
			body.append('opt[]', checked[i].value);
		}
		btn.classList.add('disabled');
		fetch('home.php?mod=spacecp&ac=doing&op=vote&doid=' + doid, {
			method: 'POST',
			headers: {'Content-Type': 'application/x-www-form-urlencoded'},
			body: body.toString()
		}).then(function(r) {
			return r.json();
		}).then(function(data) {
			btn.classList.remove('disabled');
			if (data && data.poll) {
				doingPollRender(box, data.poll);
			} else {
				doingPollError(data && data.message ? data.message : doingPollLang.choose);
			}
		}).catch(function() {
			btn.classList.remove('disabled');
			doingPollError(doingPollLang.choose);
		});
	}

	function doingPollRender(box, poll) {
		var doid = box.getAttribute('data-doid');
		box.setAttribute('data-canvote', poll.canvote);
		box.setAttribute('data-showresult', poll.showresult);
		box.setAttribute('data-expire', poll.expire);
		var optsHtml = '';
		for (var i = 0; i < poll.opts.length; i++) {
			var o = poll.opts[i];
			optsHtml += '<label class="doing_poll_opt' + (o.voted ? ' voted' : '') + '" data-optid="' + o.id + '">'
				+ '<input type="' + (poll.multi ? 'checkbox' : 'radio') + '" name="poll_opt_' + doid + '" value="' + o.id + '"'
				+ (o.voted ? ' checked' : '') + (poll.canvote ? '' : ' disabled') + '>'
				+ '<span class="doing_poll_label">' + o.label + '</span>'
				+ '<span class="doing_poll_bar"><i style="width:' + o.percent + '%"></i></span>'
				+ '<span class="doing_poll_count">' + o.count + '</span>'
				+ '</label>';
		}
		var foot = '<span class="doing_poll_stat">' + poll.voters + ' ' + doingPollLang.voters + '</span>';
		if (poll.expire) {
			foot += '<span class="doing_poll_deadline">' + doingPollLang.deadline + ' ' + doingPollDate(poll.expire) + '</span>';
		}
		if (poll.canvote) {
			foot += '<a href="javascript:;" class="doing_poll_submit" onclick="doingPollVote(this, ' + doid + ');">' + doingPollLang.vote + '</a>';
		} else if (poll.hasvoted) {
			foot += '<span class="doing_poll_voted">' + doingPollLang.voted + '</span>';
		} else if (poll.expired) {
			foot += '<span class="doing_poll_expired">' + doingPollLang.expired + '</span>';
		}
		box.querySelector('.doing_poll_opts').innerHTML = optsHtml;
		box.querySelector('.doing_poll_foot').innerHTML = foot;
	}
</script>
<!--{/if}-->
<!--{if $_G['setting']['doingdebateallow']}-->
<script type="text/javascript">
	var doingDebateFormhash = '{FORMHASH}';

	function doingDebateBox(doid) {
		return document.querySelector('.doing_debate[data-doid="' + doid + '"]');
	}

	function doingDebateJoin(doid, side) {
		var url = 'home.php?mod=space&do=doing&doid=' + doid;
		var trySelect = function() {
			var boxes = document.querySelectorAll('[id$="_form_' + doid + '_0"]');
			for (var i = 0; i < boxes.length; i++) {
				var radio = boxes[i].querySelector('input[name="side"][value="' + side + '"]');
				if (radio) {
					radio.checked = true;
					var ta = boxes[i].querySelector('textarea');
					if (ta) {
						ta.focus();
					}
					boxes[i].scrollIntoView({behavior: 'smooth', block: 'center'});
					return true;
				}
			}
			return false;
		};
		if (trySelect()) {
			return;
		}
		if (!new RegExp('[?&]doid=' + doid + '([&#]|$)').test(location.search)) {
			location.href = url;
			return;
		}
		// 详情页评论表单可能仍在异步加载，稍后重试一次
		setTimeout(function() {
			if (!trySelect()) {
				location.href = url;
			}
		}, 1200);
	}

	function doingDebateJudge(btn, doid, action, winner) {
		if (btn && btn.classList.contains('disabled')) {
			return;
		}
		var body = new URLSearchParams();
		body.append('formhash', doingDebateFormhash);
		if (winner) {
			body.append('winner', winner);
		}
		if (btn) {
			btn.classList.add('disabled');
		}
		fetch('home.php?mod=spacecp&ac=doing&op=debate&doid=' + doid + '&action=' + action, {
			method: 'POST',
			headers: {'Content-Type': 'application/x-www-form-urlencoded'},
			body: body.toString()
		}).then(function(r) {
			return r.json();
		}).then(function(data) {
			if (btn) {
				btn.classList.remove('disabled');
			}
			if (data && data.debate) {
				doingDebateRender(doid, data.debate);
			} else {
				alert(data && data.message ? data.message : doingDebateLang.failed);
			}
		}).catch(function() {
			if (btn) {
				btn.classList.remove('disabled');
			}
			alert(doingDebateLang.failed);
		});
	}

	function doingDebateRender(doid, d) {
		var box = doingDebateBox(doid);
		if (!box || !d) {
			return;
		}
		box.setAttribute('data-closed', d.closed);
		box.setAttribute('data-showscore', d.showscore);
		var sides = ['pro', 'con'];
		for (var i = 0; i < sides.length; i++) {
			var side = sides[i];
			var card = box.querySelector('.doing_debate_' + side);
			if (!card) {
				continue;
			}
			var item = d[side] || {};
			var score = card.querySelector('.doing_debate_side_score');
			if (score) {
				score.innerHTML = d.showscore ? item.score : '--';
			}
			var count = card.querySelector('.doing_debate_side_count');
			if (count) {
				count.innerHTML = item.count + ' ' + doingDebateLang.points;
			}
			var bar = card.querySelector('.doing_debate_bar i');
			if (bar) {
				bar.style.width = (item.percent || 0) + '%';
			}
			if (item.winner) {
				card.classList.add('winner');
			} else {
				card.classList.remove('winner');
			}
		}
		var state = box.querySelector('.doing_debate_state');
		if (state) {
			state.innerHTML = d.closed ? doingDebateLang.closed : doingDebateLang.open;
			if (d.closed) {
				state.classList.add('closed');
			} else {
				state.classList.remove('closed');
			}
		}
		var winnerElem = box.querySelector('.doing_debate_winner');
		if (winnerElem) {
			if (d.winner) {
				winnerElem.style.display = '';
				winnerElem.innerHTML = doingDebateLang.winner + ': ' + (d.winner === 'pro' ? ((d.pro && d.pro.title) || doingDebateLang.pro) : ((d.con && d.con.title) || doingDebateLang.con));
			} else {
				winnerElem.style.display = 'none';
			}
		}
		var judge = box.querySelector('.doing_debate_judge');
		if (judge) {
			judge.style.display = (d.canjudge && !d.closed) ? '' : 'none';
		}
		var join = box.querySelector('.doing_debate_join');
		if (join) {
			join.style.display = (d.canjoin && !d.mystance) ? '' : 'none';
		}
	}
</script>
<!--{/if}-->
<script type="text/javascript">
	var doingArticleFormhash = '{FORMHASH}';
	var doingArticleLang = {
		failed: '{lang doing_article_pay_failed}',
		empty: '{lang doing_article_payers_empty}',
		income: '{lang doing_article_income}',
		title: '{lang doing_article_payers_title}',
		pay: '{lang doing_article_pay}',
		confirm: '{lang doing_article_pay_confirm}',
		follow: '{lang doing_article_follow_author}'
	};

	function doingArticleFollow(btn, uid) {
		if (!btn || btn.getAttribute('data-loading') === '1') {
			return;
		}
		btn.setAttribute('data-loading', '1');
		btn.classList.add('disabled');
		fetch('home.php?mod=spacecp&ac=follow&op=add&hash=' + doingArticleFormhash + '&fuid=' + uid + '&from=doing&inajax=1', {
			credentials: 'same-origin'
		}).then(function(r) {
			return r.text();
		}).then(function(html) {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			if (html.indexOf('alert_error') !== -1) {
				var box = document.createElement('div');
				box.innerHTML = html;
				var tip = box.querySelector('#messagetext');
				showDialog(tip ? tip.textContent : doingArticleLang.failed, 'alert', doingArticleLang.follow);
			} else {
				location.reload();
			}
		}).catch(function() {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			showDialog(doingArticleLang.failed, 'alert');
		});
	}

	function doingArticlePay(btn, doid) {
		if (!btn || btn.getAttribute('data-loading') === '1') {
			return;
		}
		var price = btn.getAttribute('data-price') || '';
		var unit = btn.getAttribute('data-unit') || '';
		var amount = unit ? price + ' ' + unit : price;
		var msg = doingArticleLang.confirm.replace('@amount@', function() {
			return amount;
		});
		if (typeof showDialog === 'function') {
			showDialog(msg, 'confirm', doingArticleLang.pay, function() {
				doingArticlePaySubmit(btn, doid);
			});
		} else if (window.confirm(msg)) {
			doingArticlePaySubmit(btn, doid);
		}
	}

	function doingArticlePaySubmit(btn, doid) {
		if (!btn || btn.getAttribute('data-loading') === '1') {
			return;
		}
		btn.setAttribute('data-loading', '1');
		btn.classList.add('disabled');
		var body = new URLSearchParams();
		body.append('formhash', doingArticleFormhash);
		fetch('home.php?mod=spacecp&ac=doing&op=pay&doid=' + doid, {
			method: 'POST',
			headers: {'Content-Type': 'application/x-www-form-urlencoded'},
			body: body.toString()
		}).then(function(r) {
			return r.json();
		}).then(function(data) {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			if (data && data.error === 0) {
				location.reload();
			} else if (data && data.login) {
				location.href = 'member.php?mod=logging&action=login';
			} else {
				showDialog(data && data.message ? data.message : doingArticleLang.failed, 'alert');
			}
		}).catch(function() {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			showDialog(doingArticleLang.failed, 'alert');
		});
	}

	function doingArticlePayers(doid) {
		fetch('home.php?mod=spacecp&ac=doing&op=payers&doid=' + doid)
			.then(function(r) {
				return r.json();
			}).then(function(data) {
				if (!data || data.error) {
					showDialog(data && data.message ? data.message : doingArticleLang.failed, 'alert');
					return;
				}
				var html = '';
				if (data.payers && data.payers.length) {
					html += '<div class="doing_payers">';
					for (var i = 0; i < data.payers.length; i++) {
						var p = data.payers[i];
						html += '<div class="doing_payer"><a href="home.php?mod=space&uid=' + p.uid + '">'
							+ (p.username || ('UID ' + p.uid)) + '</a><span class="xg1">' + p.dateline + '</span></div>';
					}
					html += '</div>';
				} else {
					html += '<p class="xg1">' + doingArticleLang.empty + '</p>';
				}
				if (data.income) {
					html += '<p class="doing_payer_income">' + doingArticleLang.income + ' <em>' + data.income + '</em> ' + (data.creditunit || '') + '</p>';
				}
				showDialog(html, 'notice', doingArticleLang.title);
			}).catch(function() {
				showDialog(doingArticleLang.failed, 'alert');
			});
	}
</script>
<!--{template common/footer}-->