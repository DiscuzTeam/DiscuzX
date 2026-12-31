<?php exit('Access Denied');?>
<!--{template common/header}-->
<div class="header cl">
	<div class="mz"><a href="javascript:history.back();"><i class="dm-c-left"></i></a></div>
	<h2><!--{if !empty($ctitle)}-->$ctitle<!--{elseif $_GET[action] == 'search'}-->{lang search}<!--{else}-->{lang faq}<!--{/if}--></h2>
	<div class="my"><a href="index.php"><i class="dm-house"></i></a></div>
</div>

<div class="faq-page bodybox cl" id="ct">
	<form method="post" autocomplete="off" action="misc.php?mod=faq&action=search" class="faq-search">
		<input type="hidden" name="formhash" value="{FORMHASH}" />
		<input type="hidden" name="searchtype" value="all" />
		<input type="text" name="keyword" value="$keyword" placeholder="{lang search}" class="faq-search-input" />
		<button type="submit" name="searchsubmit" value="yes" class="faq-search-btn">{lang search}</button>
	</form>

	<div class="dhnav_box">
		<div id="dhnav">
			<div id="dhnav_li">
				<ul class="swiper-wrapper">
					<li class="swiper-slide{if empty($_GET[action])} mon{/if}"><a href="misc.php?mod=faq">{lang all}</a></li>
					<!--{loop $faqparent $fpid $parent}-->
						<li class="swiper-slide{if $_GET[action] == 'faq' && $_GET[id] == $fpid} mon{/if}"><a href="misc.php?mod=faq&action=faq&id=$fpid">$parent[title]</a></li>
					<!--{/loop}-->
					<!--{if !empty($_G['setting']['plugins']['faq'])}-->
						<!--{loop $_G['setting']['plugins']['faq'] $id $module}-->
							<li class="swiper-slide{if $_GET[action] == 'plugin' && $_GET[id] == $id} mon{/if}"><a href="misc.php?mod=faq&action=plugin&id=$id">$module[name]</a></li>
						<!--{/loop}-->
					<!--{/if}-->
				</ul>
			</div>
		</div>
	</div>

	<!--{if empty($_GET[action])}-->
		<div class="faq-section">
			<h2 class="faq-section-title">{lang all}{lang faq}</h2>
			<!--{loop $faqparent $fpid $parent}-->
				<div class="faq-group">
					<h3 class="faq-group-title"><a href="misc.php?mod=faq&action=faq&id=$fpid">$parent[title]</a><i class="dm-c-right"></i></h3>
					<!--{if $faqsub[$parent[id]]}-->
						<ul class="faq-group-list">
							<!--{loop $faqsub[$parent[id]] $sub}-->
								<li><a href="misc.php?mod=faq&action=faq&id=$sub[fpid]&messageid=$sub[id]">$sub[title]</a></li>
							<!--{/loop}-->
						</ul>
					<!--{/if}-->
				</div>
			<!--{/loop}-->
		</div>
	<!--{elseif $_GET[action] == 'faq'}-->
		<div class="faq-section">
			<h2 class="faq-section-title">$ctitle</h2>
			<div class="faq-list">
				<!--{loop $faqlist $faq}-->
					<div class="faq-item">
						<h3 class="faq-item-title" id="faq_title_$faq[id]" data-faq-toggle="$faq[id]"><i class="dm-c-{if $messageid != $faq[id]}right{else}down{/if}"></i>$faq[title]</h3>
						<div class="faq-item-body" id="faq_body_$faq[id]" style="display:{if $messageid != $faq[id]}none{else}block{/if};">$faq[message]</div>
					</div>
				<!--{/loop}-->
			</div>
		</div>
	<!--{elseif $_GET[action] == 'search'}-->
		<div class="faq-section">
			<h2 class="faq-section-title">{lang keyword_faq}</h2>
			<!--{if $faqlist}-->
				<div class="faq-list">
					<!--{loop $faqlist $faq}-->
						<div class="faq-item">
							<h3 class="faq-item-title faq-item-title--static">$faq[title]</h3>
							<div class="faq-item-body">$faq[message]</div>
						</div>
					<!--{/loop}-->
				</div>
			<!--{else}-->
				<p class="emp">{lang faq_search_nomatch}</p>
			<!--{/if}-->
		</div>
	<!--{elseif $_GET[action] == 'plugin' && !empty($_GET['id'])}-->
		<!--{eval include(template($_GET['id']));}-->
	<!--{/if}-->
	<!--{hook/faq_extra}-->
</div>

<script type="text/javascript">
(function() {
	var nav = $('#dhnav_li .mon');
	var idx = nav.length > 0 && nav.offset().left + nav.width() >= $(window).width() ? nav.index() : 0;
	if(typeof Swiper !== 'undefined') {
		new Swiper('#dhnav_li', {
			freeMode : true,
			slidesPerView : 'auto',
			initialSlide : idx,
			onTouchMove: function() {
				Discuz_Touch_on = 0;
			},
			onTouchEnd: function() {
				Discuz_Touch_on = 1;
			}
		});
	}
	$('[data-faq-toggle]').on('click', function() {
		var obj = $(this);
		var body = $('#faq_body_' + obj.attr('data-faq-toggle'));
		if(body.css('display') == 'none') {
			body.show();
			obj.find('i').removeClass().addClass('dm-c-down');
		} else {
			body.hide();
			obj.find('i').removeClass().addClass('dm-c-right');
		}
	});
})();
</script>
<!--{template common/footer}-->