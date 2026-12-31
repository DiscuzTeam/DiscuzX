<?php exit('Access Denied');?>
<!--{eval $doid = $dv['doid'];}-->
<!--{eval $_GET['key'] = $key = random(8);}-->
<!--{eval $lc_single = $count == 1;}-->
<article id="{$key}dl{$doid}" class="lc-post<!--{if $lc_single}--> lc-post--detail<!--{/if}-->" data-doid="{$doid}">
	<header class="lc-post-head">
		<a class="lc-post-avatar" href="home.php?mod=space&uid=$dv[uid]" c="1"><!--{avatar($dv['uid'], 'middle')}--></a>
		<div class="lc-post-who">
			<div class="lc-post-name-line">
				<a class="lc-post-name" href="home.php?mod=space&uid=$dv[uid]">$dv[username]</a>
				<!--{if $dv[status] == 1}--><span class="lc-tag lc-tag--warn">{lang moderate_need}</span><!--{/if}-->
			</div>
			<div class="lc-post-meta">
				<time datetime="{$dv[dateline]}"><a href="home.php?mod=space&do=doing&doid=$doid"><!--{date($dv['dateline'], 'u')}--></a></time>
				<!--{if $_G['setting']['showiplocation']}--><span class="lc-dot"></span><span>$dv['iplocation']</span><!--{/if}-->
				<!--{if checkperm('managedoing')}--><span class="lc-dot"></span><span>IP $dv[ip]:$dv[port]</span><!--{/if}-->
			</div>
		</div>
	</header>

	<div class="lc-post-body item_content">
		<!--{if $dv['message'] && empty($dv['article'])}-->
		<div class="lc-post-text">$dv[message]</div>
		<!--{/if}-->

		<!--{if !empty($dv['article'])}-->
		<div class="doing_article lc-article{if $dv['article']['price']} doing_article_paid{/if}" data-doid="{$doid}">
			<div class="doing_article_head">
				<i class="fico-doing" aria-hidden="true"></i>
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
				<i class="fico-lock" aria-hidden="true"></i>
				<span class="doing_article_paytip">{lang doing_article_fans_only}</span>
				<!--{if $dv['article']['canfollow']}-->
				<a href="javascript:;" class="doing_article_paybtn doing_article_followbtn" onclick="doingArticleFollow(this, {$dv[uid]});">{lang doing_article_follow_author}</a>
				<!--{elseif !$_G['uid']}-->
				<a href="javascript:;" class="doing_article_paybtn doing_article_followbtn" onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(location.href));">{lang doing_article_fanslogin}</a>
				<!--{else}-->
				<span class="xg1">{lang doing_article_fans_unavailable}</span>
				<!--{/if}-->
			</div>
			<!--{/if}-->
			<!--{if $dv['article']['canpay']}-->
			<div class="doing_article_paywall">
				<i class="fico-lock" aria-hidden="true"></i>
				<span class="doing_article_paytip">{lang doing_article_paytip} {$dv['article']['price']} {$dv['article']['creditunit']}</span>
				<a href="javascript:;" class="doing_article_paybtn" data-price="{$dv['article']['price']}" data-unit="{$dv['article']['creditunit']}" onclick="doingArticlePay(this, {$doid});">{lang doing_article_pay}</a>
			</div>
			<!--{elseif $dv['article']['paypaused'] && !$dv['article']['needfan']}-->
			<div class="doing_article_paywall"><i class="fico-lock" aria-hidden="true"></i><span class="xg1">{lang doing_article_paypaused}</span></div>
			<!--{elseif !$dv['article']['needfan'] && !$_G['uid']}-->
			<div class="doing_article_paywall">
				<i class="fico-lock" aria-hidden="true"></i>
				<a href="javascript:;" onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(location.href));">{lang doing_article_paylogin}</a>
			</div>
			<!--{/if}-->
			<!--{/if}-->
			<div class="doing_article_foot">
				<!--{if $dv['article']['paycount']}--><span class="doing_article_paycount"><!--{eval echo str_replace('@num@', $dv['article']['paycount'], lang('home/template', 'doing_article_paycount'));}--></span><!--{/if}-->
				<!--{if $dv['article']['author']}--><a href="javascript:;" class="doing_article_payers_btn" onclick="doingArticlePayers({$doid});">{lang doing_article_payers_title}</a><!--{/if}-->
				<!--{if !$lc_is_detail}--><a href="home.php?mod=space&do=doing&doid={$doid}" class="doing_article_more">{lang doing_article_readmore}</a><!--{/if}-->
			</div>
		</div>
		<!--{/if}-->

		<!--{if !empty($dv['poll'])}-->
		<div class="doing_poll lc-poll" data-doid="{$doid}" data-multi="{$dv['poll']['multi']}" data-canvote="{$dv['poll']['canvote']}" data-showresult="{$dv['poll']['showresult']}" data-expire="{$dv['poll']['expire']}">
			<div class="doing_poll_head">
				<i class="fico-vote" aria-hidden="true"></i>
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
				<a href="javascript:;" class="doing_poll_login" onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(location.href));">{lang doing_poll_login}</a>
				<!--{/if}-->
			</div>
		</div>
		<!--{/if}-->

		<!--{if !empty($dv['debate'])}-->
		<div class="doing_debate lc-debate" data-doid="{$doid}" data-closed="{$dv['debate']['closed']}" data-showscore="{$dv['debate']['showscore']}">
			<div class="doing_debate_head">
				<i class="fico-vs" aria-hidden="true"></i>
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
			<div class="doing_debate_rules"><i class="fico-info" aria-hidden="true"></i>{lang doing_debate_rules}: {$dv['debate']['rules']}</div>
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
				<a href="javascript:;" class="doing_debate_login" onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(location.href));">{lang doing_debate_login}</a>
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
		<!--{eval}
		$lc_media_img_total = 0;
		foreach($dv['attachments'] as $lc_media_att) {
			if(!empty($lc_media_att['isimage'])) {
				$lc_media_img_total++;
			}
		}
		$lc_media_grid_n = $lc_media_img_total > 9 ? 9 : $lc_media_img_total;
		{/eval}-->
		<div class="lc-media lc-media--{$lc_media_grid_n}<!--{if $lc_media_img_total > 9}--> lc-media--many<!--{/if}--> doing_images">
			<!--{eval $lc_media_img_index = 0;}-->
			<!--{loop $dv['attachments'] $attach}-->
			<!--{if $attach['isimage']}-->
			<!--{eval $lc_media_img_index++;}-->
			<a class="lc-media-item doing_image_item<!--{if $lc_media_img_index > 9}--> lc-media-item--extra<!--{/if}-->" href="javascript:;" onclick="return false;">
				<img src="{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/{$attach['attachment']}"
					zoomfile="{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/{$attach['attachment']}"
					file="{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/{$attach['attachment']}"
					onclick="zoom(this, this.getAttribute('zoomfile'), 0, 0, 0)"
					alt=""
					loading="lazy"
					decoding="async"
					class="doing_image zoom"
					id="aimg_$attach[aid]"
					aid="$attach[aid]" />
				<!--{if $lc_media_img_index == 9 && $lc_media_img_total > 9}--><span class="lc-media-plus">+<!--{eval echo $lc_media_img_total - 9;}--></span><!--{/if}-->
			</a>
			<!--{/if}-->
			<!--{/loop}-->
			<!--{loop $dv['attachments'] $attach}-->
			<!--{if !$attach['isimage']}-->
			<!--{eval $doing_videoext = strtolower(pathinfo($attach['attachment'], PATHINFO_EXTENSION));}-->
			<!--{eval $lc_is_audio = in_array($doing_videoext, array('aac', 'flac', 'mp3', 'm4a', 'wav', 'ogg'));}-->
			<div class="lc-video<!--{if $lc_is_audio}--> lc-video--audio<!--{/if}-->">
				<div id="doingvideo_$attach[aid]" class="doingvideo_box"><div id="doingvideo_$attach[aid]_container"></div></div>
			</div>
			<script type="text/javascript">html5Player('doingvideo_$attach[aid]', '$doing_videoext', '{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/$attach[attachment]', '100%', '100%');</script>
			<!--{/if}-->
			<!--{/loop}-->
		</div>
		<!--{/if}-->

		<!--{if !empty($dv['body_template'])}-->
		<div class="lc-share share_card_box mbm {$dv['type']} cl">
			<!--{if !empty($dv['image'])}-->
			<div class="share_card_img">
				<a href="$dv[image_link]" target="_blank" style="background: url($dv[image]) 50% 50%;background-size: cover;" aria-label="$dv[image_link]"></a>
			</div>
			<!--{/if}-->
			<div class="share_card_imnfo">$dv[body_template]</div>
		</div>
		<!--{/if}-->

		<!--{if $lc_cfg['feed_hot'] && !empty($dv['hotcomments'])}-->
		<div class="lc-hot doing_hotcomments">
			<div class="lc-hot-head"><i class="fico-comment" aria-hidden="true"></i><span>{lang lc_217}</span></div>
			<!--{loop $dv['hotcomments'] $cm}-->
			<div class="lc-hot-item doing_hotcomment">
				<div class="lc-hot-avatar"><a href="home.php?mod=space&uid=$cm['uid']" target="_blank"><!--{avatar($cm['uid'], 'small')}--></a></div>
				<div class="lc-hot-body">
					<a class="lc-hot-name" href="home.php?mod=space&uid=$cm['uid']" target="_blank">$cm['username']</a>
					<span class="lc-hot-text">：$cm['message']</span>
					<div class="lc-hot-meta">
						<time class="lc-hot-time"><!--{date($cm['dateline'], 'u')}--></time>
						<!--{if $_G['uid']}--><a href="javascript:;" class="docomment_recommend_btn lc-comment-like" data-docid="{$cm['id']}" data-status="{$cm['recommendstatus']}" data-label="{lang doing_comment_recommend}" data-formhash="{FORMHASH}" onclick="docomment_recommend({$cm['id']}, this);return false;"><i class="fico-thumbup <!--{if !empty($cm['recommendstatus'])}-->fc-i<!--{else}-->fc-s<!--{/if}-->" aria-hidden="true"></i> <span><!--{if !empty($cm['recomends'])}-->$cm[recomends]<!--{else}-->{lang doing_comment_recommend}<!--{/if}--></span></a><!--{/if}-->
					</div>
				</div>
			</div>
			<!--{/loop}-->
			<!--{if !empty($hotcomment_count[$doid]) && $hotcomment_count[$doid] > count($dv['hotcomments'])}-->
			<a href="home.php?mod=space&do=doing&doid=$doid" class="lc-hot-more"><!--{eval echo str_replace('@num@', $hotcomment_count[$doid], lang('home/template', 'doing_hotcomment_more'));}--><i class="fico-right" aria-hidden="true"></i></a>
			<!--{/if}-->
		</div>
		<!--{/if}-->
	</div>

	<footer class="lc-post-actions">
		<div class="lc-action-left">
			<!--{if $lc_single}-->
			<a href="javascript:;" class="lc-act doing_comment_btn" onclick="lcOpenComments($doid, '$key');return false;" data-doid="$doid" data-key="$key" title="{lang reply}"><i class="fico-comment" aria-hidden="true"></i><span><!--{if $dv['replynum']}-->$dv['replynum']<!--{else}-->{lang lc_218}<!--{/if}--></span></a>
			<!--{else}-->
			<a href="home.php?mod=space&do=doing&doid=$doid" class="lc-act doing_comment_btn" data-doid="$doid" title="{lang reply}"><i class="fico-comment" aria-hidden="true"></i><span><!--{if $dv['replynum']}-->$dv['replynum']<!--{else}-->{lang lc_218}<!--{/if}--></span></a>
			<!--{/if}-->
			<!--{if $lc_cfg['feed_like']}-->
			<a href="javascript:;" class="lc-act doing_recommend_btn<!--{if $dv['recommendstatus']}--> is-liked<!--{/if}-->" data-doid="{$doid}" data-status="<!--{if $dv['recommendstatus']}-->1<!--{else}-->0<!--{/if}-->" aria-pressed="<!--{if $dv['recommendstatus']}-->true<!--{else}-->false<!--{/if}-->">
				<i class="<!--{if $dv['recommendstatus']}-->fico-thumbup fc-i<!--{else}-->fico-thumbup fc-s<!--{/if}-->" aria-hidden="true"></i>
				<span class="recommend_count"><!--{if $dv['recomends']}-->$dv['recomends']<!--{else}-->{lang lc_210}<!--{/if}--></span>
			</a>
			<!--{/if}-->
			<!--{if $lc_cfg['feed_share']}-->
			<a href="javascript:;" class="lc-act doing_share_btn" data-doid="$doid" onclick="showWindow('sharedoing', 'home.php?mod=spacecp&ac=doing&type=doing&id={$doid}', 'get', 0);return false;" title="{lang share}">
				<i class="fico-launch" aria-hidden="true"></i>
				<span><!--{if $dv['sharetimes']}-->$dv['sharetimes']<!--{else}-->{lang share}<!--{/if}--></span>
			</a>
			<!--{/if}-->
		</div>
		<div class="lc-action-right">
			<!--{if $lc_cfg['feed_delete'] && ($dv[uid]==$_G[uid] || checkperm('managedoing'))}-->
			<a href="home.php?mod=spacecp&ac=doing&op=delete&doid={$doid}&handlekey=doinghk_{$doid}" id="{$key}_doing_delete_{$doid}_btn" onclick="showWindow(this.id, this.href, 'get', 0);return false;" class="lc-act"><i class="fico-delete" aria-hidden="true"></i><span>{lang delete}</span></a>
			<!--{/if}-->
			<!--{hook/space_doing_content_toolbar $doid}-->
		</div>
	</footer>
	<!--{hook/space_doing_content_bottom $doid}-->

	<!--{if $lc_single}-->
	<section class="lc-comments" id="lc-comments">
		<header class="lc-comments-head">
			<h2>{lang lc_218}</h2>
			<span><!--{if $dv['replynum']}-->$dv['replynum']<!--{else}-->0<!--{/if}--> {lang lc_219}</span>
		</header>
		<div class="lc-comments-slot">
			<div id="{$key}_$doid" style="display:none;"></div>
		</div>
	</section>
	<!--{else}-->
	<div id="{$key}_$doid" style="display:none;"></div>
	<!--{/if}-->
</article>
