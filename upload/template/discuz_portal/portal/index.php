<?php exit('Access Denied');?>
<!--{template common/header}-->
<!--{eval require_once DISCUZ_ROOT.'./template/discuz_portal/common/pt_home.php';}-->

<div class="pt-home">
	<div class="wp">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->
	</div>

	<!--{if $pt_cats}-->
	<nav class="pt-channels">
		<span class="pt-channels__label">{lang portal}</span>
		<!--{loop $pt_cats $pt_cat}-->
		<a href="{echo getportalcategoryurl($pt_cat[catid])}">$pt_cat[catname]</a>
		<!--{/loop}-->
	</nav>
	<!--{/if}-->

	<!--{if $ptc['hero'] && $pt_lead}-->
	<section class="pt-hero pt-hero--style$pt_herostyle">
		<article class="pt-hero__lead">
			<!--{if $ptc['pic'] && $pt_lead['pic']}-->
			<a class="pt-hero__media" href="{echo fetch_article_url($pt_lead)}">
				<img src="{$pt_lead['pic']}" alt="{$pt_lead['title']}" loading="lazy" />
			</a>
			<!--{/if}-->
			<div class="pt-hero__body">
				<!--{if $pt_lead['catname']}--><a class="pt-kicker" href="{echo getportalcategoryurl($pt_lead[catid])}">$pt_lead[catname]</a><!--{/if}-->
				<h1 class="pt-hero__title"><a href="{echo fetch_article_url($pt_lead)}" {echo article_title_style($pt_lead)}>{$pt_lead['title']}</a></h1>
				<!--{if $ptc['summary'] && $pt_lead['summary']}--><p class="pt-hero__desc">{$pt_lead['summary']}</p><!--{/if}-->
				<div class="pt-meta">
					<span>{$pt_lead['dateline']}</span>
					<!--{if !empty($pt_lead['viewnum'])}--><span class="pipe">/</span><span>{$pt_lead['viewnum']} {lang view_views}</span><!--{/if}-->
				</div>
			</div>
		</article>

		<!--{if $pt_side}-->
		<div class="pt-hero__side">
			<!--{loop $pt_side $pt_item}-->
			<article class="pt-hero__side-item">
				<!--{if $ptc['pic'] && $pt_item['pic']}-->
				<a class="pt-hero__side-media" href="{echo fetch_article_url($pt_item)}"><img src="{$pt_item['pic']}" alt="{$pt_item['title']}" loading="lazy" /></a>
				<!--{/if}-->
				<div>
					<!--{if $pt_item['catname']}--><span class="pt-kicker pt-kicker--plain">$pt_item[catname]</span><!--{/if}-->
					<h2><a href="{echo fetch_article_url($pt_item)}" {echo article_title_style($pt_item)}>{$pt_item['title']}</a></h2>
					<div class="pt-meta"><span>{$pt_item['dateline']}</span></div>
				</div>
			</article>
			<!--{/loop}-->
		</div>
		<!--{/if}-->
	</section>
	<!--{/if}-->

	<div class="pt-home__layout{if $ptc['homeside']} pt-home__layout--side{/if}">
		<div class="pt-home__main">
			<!--{if $pt_lead || $pt_grid}-->
			<!--{if $pt_grid}-->
			<section class="pt-grid pt-grid--{$ptc['grid']}">
				<!--{loop $pt_grid $pt_article}-->
				<article class="pt-card">
					<!--{if $ptc['pic'] && $pt_article['pic']}-->
					<a class="pt-card__media" href="{echo fetch_article_url($pt_article)}"><img src="{$pt_article['pic']}" alt="{$pt_article['title']}" loading="lazy" /></a>
					<!--{/if}-->
					<div class="pt-card__body">
						<div class="pt-meta">
							<!--{if $pt_article['catname']}--><span>$pt_article[catname]</span><span class="pipe">/</span><!--{/if}-->
							<span>{$pt_article['dateline']}</span>
						</div>
						<h3 class="pt-card__title"><a href="{echo fetch_article_url($pt_article)}" {echo article_title_style($pt_article)}>{$pt_article['title']}</a></h3>
						<!--{if $ptc['summary'] && $pt_article['summary']}--><p class="pt-card__desc">{$pt_article['summary']}</p><!--{/if}-->
					</div>
				</article>
				<!--{/loop}-->
			</section>
			<!--{/if}-->
			<!--{else}-->
			<div class="pt-empty">
				<h3>还没有已发布的文章</h3>
				<p>在门户后台创建频道并发布第一篇内容，这里会自动聚合展示。</p>
				<!--{if $_G['group']['allowpostarticle'] || $_G['group']['allowmanagearticle']}-->
				<p><a class="pt-btn" href="portal.php?mod=portalcp&ac=article">{lang article_publish}</a></p>
				<!--{/if}-->
			</div>
			<!--{/if}-->

			<!--{loop $pt_sections $pt_section}-->
			<section class="pt-section">
				<div class="pt-section__head">
					<div>
						<h2 class="pt-section__title"><a href="{echo getportalcategoryurl($pt_section[cat][catid])}">$pt_section[cat][catname]</a></h2>
						<!--{if !empty($pt_section['cat']['description'])}--><p class="pt-section__desc">{$pt_section['cat']['description']}</p><!--{/if}-->
					</div>
					<a class="pt-section__more" href="{echo getportalcategoryurl($pt_section[cat][catid])}">$ptc[moretext]<span aria-hidden="true">›</span></a>
				</div>
				<div class="pt-section__body">
					<!--{loop $pt_section['list'] $pt_si $pt_sarticle}-->
					<article class="pt-row{if $pt_si == 0} pt-row--lead{/if}">
						<!--{if $ptc['pic'] && $pt_sarticle['pic']}-->
						<a class="pt-row__media" href="{echo fetch_article_url($pt_sarticle)}"><img src="{$pt_sarticle['pic']}" alt="{$pt_sarticle['title']}" loading="lazy" /></a>
						<!--{/if}-->
						<div class="pt-row__body">
							<h3 class="pt-row__title"><a href="{echo fetch_article_url($pt_sarticle)}" {echo article_title_style($pt_sarticle)}>{$pt_sarticle['title']}</a></h3>
							<!--{if $ptc['summary'] && $pt_sarticle['summary']}--><p class="pt-row__desc">{$pt_sarticle['summary']}</p><!--{/if}-->
							<div class="pt-meta"><span>{$pt_sarticle['dateline']}</span></div>
						</div>
					</article>
					<!--{/loop}-->
				</div>
			</section>
			<!--{/loop}-->
		</div>

		<!--{if $ptc['homeside']}-->
		<aside class="pt-home__side">
			<!--{if $pt_cats}-->
			<div class="pt-side__box">
				<h2 class="pt-side__title">频道</h2>
				<ul class="pt-side__links">
					<!--{loop $pt_cats $pt_cat}-->
					<li><a href="{echo getportalcategoryurl($pt_cat[catid])}">$pt_cat[catname]</a></li>
					<!--{/loop}-->
				</ul>
			</div>
			<!--{/if}-->
			<div class="pt-side__box">
				<h2 class="pt-side__title">{lang article_last}</h2>
				<ol class="pt-side__ranks">
					<!--{loop $pt_side $pt_ri $pt_ritem}-->
					<li><a href="{echo fetch_article_url($pt_ritem)}">{$pt_ritem['title']}</a></li>
					<!--{/loop}-->
					<!--{loop $pt_grid $pt_gi $pt_gitem}-->
					<!--{if $pt_gi < 5}--><li><a href="{echo fetch_article_url($pt_gitem)}">{$pt_gitem['title']}</a></li><!--{/if}-->
					<!--{/loop}-->
				</ol>
			</div>
			<div class="wp">
				<!--[diy=diy2]--><div id="diy2" class="area"></div><!--[/diy]-->
			</div>
		</aside>
		<!--{/if}-->
	</div>

	<!--{if !$ptc['homeside']}-->
	<div class="wp mtn">
		<!--[diy=diy2]--><div id="diy2" class="area"></div><!--[/diy]-->
	</div>
	<!--{/if}-->
</div>

<!--{template common/footer}-->
