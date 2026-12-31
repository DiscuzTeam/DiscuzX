<?php exit('Access Denied');?>
<!--{if $diymode}-->
	<!--{if $_G[setting][homepagestyle]}-->
		<!--{subtemplate home/space_header}-->
		<div id="ct" class="ct2 wp cl">
			<div class="mn">
				<div class="bm">
					<div class="bm_h">
						<h1 class="mt">{lang doing}</h1>
					</div>
				<div class="bm_c">
	<!--{else}-->
		<!--{template common/header}-->
		<div id="pt" class="bm cl">
			<div class="z">
				<a href="./" class="nvhm" title="{lang homepage}">$_G[setting][bbname]</a> <em>&rsaquo;</em>
				<a href="home.php?mod=space&uid=$space[uid]">{$space[username]}</a> <em>&rsaquo;</em>
				<a href="home.php?mod=space&uid=$space[uid]&do=doing&view=me&from=space">{lang doing}</a>
			</div>
		</div>
		<style id="diy_style" type="text/css"></style>
		<div class="wp">
			<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->
		</div>
		<!--{template home/space_menu}-->
		<div id="ct" class="ct1 wp cl">
			<div class="mn">
				<!--[diy=diycontenttop]--><div id="diycontenttop" class="area"></div><!--[/diy]-->
				<div class="bm bw0">
					<div class="bm_c">
	<!--{/if}-->
	<!--{if $space[self] && helper_access::check_module('doing')}--><!--{template home/space_doing_form}--><!--{/if}-->
<!--{else}-->
	<!--{template common/header}-->
	<div id="pt" class="bm cl">
		<div class="z">
			<a href="./" class="nvhm" title="{lang homepage}">$_G[setting][bbname]</a> <em>&rsaquo;</em>
			<a href="home.php?mod=space&do=doing">{lang doing}</a>
		</div>
	</div>
	<style id="diy_style" type="text/css"></style>
	<div class="wp">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->
	</div>
	<div id="ct" class="ct2_a wp cl">
		<!--{if $_G[setting][homestyle]}-->
			<div class="appl">
				<!--{subtemplate common/userabout}-->
			</div>
			<div class="mn pbm">
				<!--{hook/space_doing_top}-->
				<!--[diy=diycontenttop]--><div id="diycontenttop" class="area"></div><!--[/diy]-->
				<div class="bm bw0">
					<!--{if $space[self] && helper_access::check_module('doing')}-->
					<!--{template home/space_doing_form}-->
					<!--{/if}-->
					<!--{hook/space_doing_bottom}-->
					<ul class="tb cl">
						<li$actives[all]><a href="home.php?mod=space&do=$do&view=all">{lang view_all}</a></li>
						<li$actives[me]><a href="home.php?mod=space&do=$do&view=me"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href))"{/if}>{lang doing_view_me}</a></li>
						<!--{if helper_access::check_module('follower')}-->
						<li$actives[follow]><a href="home.php?mod=space&do=$do&view=follow"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href))"{/if}>{lang me_follow_doing}</a></li>
						<!--{/if}-->
						<!--{if helper_access::check_module('friend')}-->
						<li$actives[we]><a href="home.php?mod=space&do=$do&view=we"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href))"{/if}>{lang me_friend_doing}</a></li>
						<!--{/if}-->
					</ul>
				</div>
		<!--{else}-->
			<div class="appl">
				<div class="tbn">
					<h2 class="mt bbda">{lang doing}</h2>
					<ul>
						<li$actives[all]><a href="home.php?mod=space&do=$do&view=all">{lang view_all}</a></li>
						<li$actives[me]><a href="home.php?mod=space&do=$do&view=me"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href))"{/if}>{lang doing_view_me}</a></li>
						<!--{if helper_access::check_module('follower')}-->
						<li$actives[follow]><a href="home.php?mod=space&do=$do&view=follow"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href))"{/if}>{lang me_follow_doing}</a></li>
						<!--{/if}-->
						<!--{if helper_access::check_module('friend')}-->
						<li$actives[we]><a href="home.php?mod=space&do=$do&view=we"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href))"{/if}>{lang me_friend_doing}</a></li>
						<!--{/if}-->
					</ul>
				</div>
			</div>
			<div class="mn pbm">
			<!--[diy=diycontenttop]--><div id="diycontenttop" class="area"></div><!--[/diy]-->
			<!--{if $space[self] && helper_access::check_module('doing')}--><!--{template home/space_doing_form}--><!--{/if}-->
		<!--{/if}-->
		
<!--{/if}-->
		<!--{if $tagname}-->
				<p class="tbmu">{lang doing_tag_record} <span style="color: red; font-weight: 700;">#{$tag['tagname']}# </span> {lang doing_record_list}</p>
		<!--{/if}-->
		<!--{if $searchkey}-->
			<p class="tbmu">{lang doing_search_record} <span style="color: red; font-weight: 700;">$searchkey</span> {lang doing_record_list}</p>
		<!--{/if}-->
		<!--{if $dolist}-->
			<div class="xld {if empty($diymode)}xlda{/if}">
			<!--{loop $dolist $dv}-->
			<!--{eval $doid = $dv['doid'];}-->
			<!--{eval $_GET['key'] = $key = random(8);}-->
				<div id="{$key}dl{$doid}" class="doing_list cl">
					<div class="doing_list_item">
						<div class="doing_avatar">
							<a href="home.php?mod=space&uid=$dv[uid]" c="1"><!--{avatar($dv['uid'], 'small')}--></a>
						</div>
						<div class="item_right">
							<div class="item_author_box">
								<!--{if empty($diymode)}--><a href="home.php?mod=space&uid=$dv[uid]" class="author_name">$dv[username]</a><!--{/if}-->
							</div>
							<div class="item_info_date">
								<span ><!--{date($dv['dateline'], 'u')}--></span>
								<!--{if $_G['setting']['showiplocation']}--><span>$dv['iplocation']</span><!--{/if}-->
								<!--{if $dv[status] == 1}--> <span style="font-weight: bold;">({lang moderate_need})</span><!--{/if}-->
								<!--{if checkperm('managedoing')}-->
								<span >IP: $dv[ip]:$dv[port]</span>
								<!--{/if}-->
							</div>
							<div class="item_content">
								<!--{if !$dv['article']}-->
								<div class="mbm">
								$dv[message]
								</div>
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
										<a href="javascript:;" class="doing_article_paybtn doing_article_followbtn" onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(location.href));">{lang doing_article_fanslogin}</a>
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
										<a href="javascript:;" onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(location.href));">{lang doing_article_paylogin}</a>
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
								<div class="doing_poll" data-doid="{$doid}" data-multi="{$dv['poll']['multi']}" data-canvote="{$dv['poll']['canvote']}" data-showresult="{$dv['poll']['showresult']}" data-expire="{$dv['poll']['expire']}">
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
										<a href="javascript:;" class="doing_poll_login" onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(location.href));">{lang doing_poll_login}</a>
										<!--{/if}-->
									</div>
								</div>
								<!--{/if}-->
								<!--{if $dv['debate']}-->
								<div class="doing_debate" data-doid="{$doid}" data-closed="{$dv['debate']['closed']}" data-showscore="{$dv['debate']['showscore']}">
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
									<div class="doing_images">
										<!--{loop $dv['attachments'] $attach}-->
										<!--{if $attach['isimage']}-->
										<div class="doing_image_item">
											<a href="javascript:;" class="doing_image_link ">
												<img src="{$attach['thumb']}"
													zoomfile="{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/{$attach['attachment']}"
													file="{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/{$attach['attachment']}"
													onclick="zoom(this, this.getAttribute('zoomfile'), 0, 0, 0)"
													alt=""
													class="doing_image zoom"
													id="aimg_$attach[aid]"
													aid="$attach[aid]" />
											</a>
										</div>
										<!--{/if}-->
										<!--{/loop}-->
									</div>
									<!--{loop $dv['attachments'] $attach}-->
									<!--{if !$attach['isimage']}-->
									<!--{eval $doing_videoext = strtolower(pathinfo($attach['attachment'], PATHINFO_EXTENSION));}-->
									<div class="doing_video_item mbm">
										<div id="doingvideo_$attach[aid]" class="doingvideo_box"><div id="doingvideo_$attach[aid]_container"></div></div>
									</div>
									<script type="text/javascript">html5Player('doingvideo_$attach[aid]', '$doing_videoext', '{if $attach['remote']}{$_G['setting']['ftp']['attachurl']}{else}{$_G['setting']['attachurl']}{/if}doing/$attach[attachment]', '100%', '405px');</script>
									<!--{/if}-->
									<!--{/loop}-->
								<!--{/if}-->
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
							</div>
							<div class="item_info">
								<div class="item_info_interactions">
									<div class="interactions_left">
										<!--{if $isdoingdetail}-->
										<a href="javascript:;" class="doing_action_btn doing_comment_btn" onclick="docomment_get($doid, '$key', 1)" data-doid="$doid" data-key="$key" title="{lang reply}"><i class="fico-comment"></i><span><!--{if $dv['replynum']}-->$dv['replynum']<!--{else}-->{lang reply}<!--{/if}--></span></a>
										<!--{else}-->
										<!-- 列表页采用微博式逻辑：热门评论已外透，点击评论数直接进入单条详情页查看/参与全部评论 -->
										<a href="home.php?mod=space&do=doing&doid=$doid" class="doing_action_btn doing_comment_btn" data-doid="$doid" title="{lang reply}"><i class="fico-comment"></i><span><!--{if $dv['replynum']}-->$dv['replynum']<!--{else}-->{lang reply}<!--{/if}--></span></a>
										<!--{/if}-->
										<a href="javascript:;" class="doing_action_btn doing_recommend_btn" data-doid="{$doid}" data-status="<!--{if $dv['recommendstatus']}-->1<!--{else}-->0<!--{/if}-->">
											<i class="<!--{if $dv['recommendstatus']}-->fico-thumbup fc-i<!--{else}-->fico-thumbup fc-s<!--{/if}-->"></i> 
											<span class="recommend_count"><!--{if $dv['recomends']}-->$dv['recomends']<!--{else}-->{$_G['setting']['recommendthread']['addtext']}<!--{/if}--></span>
										</a>
										<a href="javascript:;" class="doing_action_btn doing_share_btn" data-doid="$doid" onclick="showWindow('sharedoing', 'home.php?mod=spacecp&ac=doing&type=doing&id={$doid}', 'get', 0);" title="{lang share}">
											<i class="fico-launch fc-s"></i>
											<span><!--{if $dv['sharetimes']}-->$dv['sharetimes']<!--{else}-->{lang share}<!--{/if}--></span>
										</a>
										<!--{if $dv[uid]==$_G[uid] || checkperm('managedoing')}--><a href="home.php?mod=spacecp&ac=doing&op=delete&doid={$doid}&handlekey=doinghk_{$doid}" id="{$key}_doing_delete_{$doid}" onclick="showWindow(this.id, this.href, 'get', 0);" class="doing_action_btn"><i class="fico-delete"></i><span>{lang delete}</span></a><!--{/if}-->
										<!--{hook/space_doing_content_toolbar $doid}-->
									</div>
									<div class="interactions_right"></div>
								</div>
								<!--{hook/space_doing_content_bottom $doid}-->
								<dd class=" brm" id="{$key}_$doid" style="display:none;"></dd>
							</div>
							<!--{if $dv['hotcomments']}-->
							<div class="doing_hotcomments">
								<div class="doing_hotcomments_list">
									<!--{loop $dv['hotcomments'] $cm}-->
									<div class="doing_hotcomment cl">
										<div class="doing_hotcomment_avt"><a href="home.php?mod=space&uid=$cm['uid']" target="_blank"><!--{avatar($cm['uid'],'small')}--></a></div>
										<div class="doing_hotcomment_body">
											<p class="doing_hotcomment_text">
												<a href="home.php?mod=space&uid=$cm['uid']" class="doing_hotcomment_author" target="_blank">$cm['username']</a>
												<span class="doing_hotcomment_msg">：$cm['message']</span>
											</p>
											<p class="doing_hotcomment_meta"><span class="xg1"><!--{date($cm['dateline'], 'u')}--></span>
												<!--{if $_G['uid']}--><a href="javascript:;" class="doing_action_btn docomment_recommend_btn" data-docid="{$cm['id']}" data-status="{$cm['recommendstatus']}" data-label="{lang doing_comment_recommend}" data-formhash="{FORMHASH}" onclick="docomment_recommend({$cm['id']}, this);"><i class="fico-thumbup <!--{if !empty($cm['recommendstatus'])}-->fc-i<!--{else}-->fc-s<!--{/if}-->"></i> <span><!--{if !empty($cm['recomends'])}-->$cm[recomends]<!--{else}-->{lang doing_comment_recommend}<!--{/if}--></span></a><!--{/if}-->
											</p>
										</div>
									</div>
									<!--{/loop}-->
								</div>
								<!--{if $hotcomment_count[$doid] > count($dv['hotcomments'])}-->
								<a href="home.php?mod=space&do=doing&doid=$doid" class="doing_hotcomments_more"><!--{eval echo str_replace('@num@', $hotcomment_count[$doid], lang('home/template', 'doing_hotcomment_more'));}--><i class="fico-right"></i></a>
								<!--{/if}-->
							</div>
							<!--{/if}-->
						</div>
					</div>
				</div>
			<!--{/loop}-->
			<!--{if $pricount}-->
				<p class="mtm">{lang hide_doing}</p>
			<!--{/if}-->
			</div>
			<!--{if $multi}-->
			<div class="pgs cl mtm">$multi</div>
			<!--{elseif $_GET[highlight]}-->
			<div class="pgs cl mtm"><div class="pg"><a href="home.php?mod=space&do=doing&view=me">{lang viewmore}</a></div></div>
			<!--{/if}-->
		<!--{else}-->
			<p class="emp">{lang doing_no_replay}<!--{if $space[self]}-->{lang doing_now}<!--{/if}--></p>
		<!--{/if}-->
		
		<!--{if !$_G[setting][homepagestyle]}--><!--[diy=diycontentbottom]--><div id="diycontentbottom" class="area"></div><!--[/diy]--><!--{/if}-->

		<!--{if $diymode}-->
					</div>
				</div>
			<!--{if $_G[setting][homepagestyle]}-->
			</div>
			<div class="sd">
				<!--{subtemplate home/space_userabout}-->
			<!--{/if}-->
		<!--{/if}-->
		</div>
	</div>

<!--{if !$_G[setting][homepagestyle]}-->
	<div class="wp mtn">
		<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
	</div>
<!--{/if}-->
<script type="text/javascript">
    window.onload = function() {
        var doingList = document.querySelectorAll('.doing_images');
        for (var i = 0; i < doingList.length; i++) {
            var images = doingList[i].querySelectorAll('.doing_image');
            if (images.length > 1) {
                var groupId = 'doing_group_' + i;
                if (typeof zoomgroup === 'undefined') {
                    zoomgroup = {};
                }
                if (typeof aimgcount === 'undefined') {
                    aimgcount = {};
                }
                aimgcount[groupId] = [];
                for (var j = 0; j < images.length; j++) {
                    var imgId = images[j].id;
                    if (imgId) {
                        zoomgroup[imgId] = groupId;
                        aimgcount[groupId].push(imgId.replace('aimg_', ''));
                    }
                }
            }
        }
        
        var recommendBtns = document.querySelectorAll('.doing_recommend_btn');
        for (let k = 0; k < recommendBtns.length; k++) {
            recommendBtns[k].addEventListener('click', function() {
                if (this.classList.contains('disabled')) {
                    return;
                }
                
                var doid = this.getAttribute('data-doid');
                var btn = this;
                var countElem = this.querySelector('.recommend_count');
                var iconElem = this.querySelector('i');
                btn.classList.add('disabled');
                
                fetch('home.php?mod=spacecp&ac=doing&op=recommend&doid=' + doid)
                    .then(response => response.json())
                    .then(data => {
                        btn.classList.remove('disabled');
                        
                        if (data && data.message === 'doing_recommend_success') {
                            btn.setAttribute('data-status', data.status);
                            countElem.innerHTML = data.count;
                            if (data.status === 1) {
                                iconElem.className = 'fico-thumbup fc-i';
                            } else {
                                iconElem.className = 'fico-thumbup fc-s';
                            }
                        } else {
                            console.error('error:', data);
                        }
                    })
                    .catch(error => {
                        btn.classList.remove('disabled');
                        console.error('error:', error);
                    });
            });
        }
        // 仅单条动态详情页自动加载评论和评论发布框；列表页只外透热门评论
        <!--{if $isdoingdetail && !empty($dolist) && $_G['uid']}-->
        var commentLinks = document.querySelectorAll('.doing_comment_btn');
        if (commentLinks.length > 0) {
            // 获取第一个评论按钮的点击事件中的参数
                var doid = {$doid};
                var key = '{$key}';
                // 自动加载评论列表
                docomment_get(doid, key);
                // 自动加载评论发布框
                setTimeout(function() {
                    docomment_form(doid, 0, key);
                }, 100);
        }
        <!--{/if}-->
    };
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
	var doingDebateLang = {
		open: '{lang doing_debate_open}',
		closed: '{lang doing_debate_closed}',
		winner: '{lang doing_debate_winner}',
		pro: '{lang doing_debate_pro}',
		con: '{lang doing_debate_con}',
		points: '{lang doing_debate_points}',
		failed: '{lang doing_debate_failed}'
	};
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
		}, 800);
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
				showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer=' + encodeURIComponent(location.href));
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
					showDialog(data && data.message ? data.message : doingArticleLang.failed, 'notice');
					return;
				}
				var html = '';
				if (data.payers && data.payers.length) {
					html += '<div class="doing_payers">';
					for (var i = 0; i < data.payers.length; i++) {
						var p = data.payers[i];
						html += '<div class="doing_payer"><a href="home.php?mod=space&uid=' + p.uid + '" target="_blank">'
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
				showDialog(doingArticleLang.failed, 'notice');
			});
	}
</script>
<!--{template common/footer}-->
