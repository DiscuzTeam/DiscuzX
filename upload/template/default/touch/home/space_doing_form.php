<?php exit('Access Denied');?>
<!--{if $type}-->
<dt>
	<span class="y xg1">{lang share_count}&nbsp;&nbsp;</span>
	<span class="z">{lang share_description}:</span>
</dt>
<!--{/if}-->
<!--{eval $doing_imgmaxnum = max(1, intval($_G['setting']['doingimgmaxnum'] ? $_G['setting']['doingimgmaxnum'] : 9));}-->
<!--{eval $doing_imgmaxsize = max(1, intval($_G['setting']['doingimgmaxsize'] ? $_G['setting']['doingimgmaxsize'] : 2048));}-->
<!--{eval $doing_videoallow = intval($_G['setting']['doingvideoallow'] ? $_G['setting']['doingvideoallow'] : 1);}-->
<!--{eval $doing_videomaxsize = max(1, intval($_G['setting']['doingvideomaxsize'] ? $_G['setting']['doingvideomaxsize'] : 50));}-->
<!--{eval $doing_videoext = !empty($_G['setting']['doingvideoext']) ? strtolower($_G['setting']['doingvideoext']) : 'mp4,webm,mov';}-->
<!--{eval $doing_videoaccept = '.'.implode(',.', array_filter(array_map('trim', explode(',', $doing_videoext)))).',video/*';}-->
<!--{eval $doing_pollmaxopts = max(2, min(10, intval($_G['setting']['doingpollmaxopts'] ? $_G['setting']['doingpollmaxopts'] : 6)));}-->
<!--{eval $doing_polldefaultdays = max(0, intval(isset($_G['setting']['doingpolldefaultdays']) ? $_G['setting']['doingpolldefaultdays'] : 0));}-->
<!--{eval $doing_pollmultiallow = isset($_G['setting']['doingpollmultiallow']) ? intval($_G['setting']['doingpollmultiallow']) : 1;}-->
<!--{eval $doing_debatedefaultdays = max(0, intval(isset($_G['setting']['doingdebatedefaultdays']) ? $_G['setting']['doingdebatedefaultdays'] : 0));}-->
<!--{eval $doing_debatemaxdays = intval(isset($_G['setting']['doingdebatemaxdays']) ? $_G['setting']['doingdebatemaxdays'] : 90);}-->
<!--{eval $doing_debatemaxdays = $doing_debatemaxdays > 0 ? min(3650, $doing_debatemaxdays) : 3650;}-->
<!--{eval $doing_articlecfg = function_exists('doing_article_config') ? doing_article_config() : [];}-->
<div id="moodfm" class="moodfm">
	<form method="post" autocomplete="off" id="mood_addform" action="home.php?mod=spacecp&ac=doing&view=$_GET['view']" enctype="multipart/form-data"<!--{if !$type}--> onsubmit="return mpCheckSubmit();"<!--{/if}-->>
		<div class="moodfm_post">
			<div class="moodfm_text">
				<textarea name="message" id="message" class="xg1" placeholder="{$defaultstr}" rows="3"></textarea>
			</div>
			<!--{if !$type}-->
			<div class="specialpost s_clear">
				<li class="doing-toolrow">
					<a href="javascript:;" class="doing-tool-item doing-tool-media" id="moodfm_pic" title="{lang upload_new_pic}"><i class="fico-image"></i></a>
					<!--{if $_G['setting']['doingpollallow']}-->
					<a href="javascript:;" class="doing-tool-item" id="moodfm_pollnative" title="{lang doing_poll_create}"><i class="fico-vote"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['doingdebateallow']}-->
					<a href="javascript:;" class="doing-tool-item" id="moodfm_debatenative" title="{lang doing_debate_create}"><i class="fico-vs"></i></a>
					<!--{/if}-->
					<!--{if !empty($doing_articlecfg['allow'])}-->
					<a href="javascript:;" class="doing-tool-item" id="moodfm_articlenative" title="{lang doing_article_editor_title}"><i class="fico-edit"></i></a>
					<!--{/if}-->
					<!--{if $doing_videoallow}-->
					<a href="javascript:;" class="doing-tool-item doing-tool-media" id="moodfm_video" title="{lang doing_upload_video}"><i class="fico-camera"></i></a>
					<!--{/if}-->
					<a href="<!--{if $_G['setting']['defaultforumid']}-->forum.php?mod=post&action=newthread&fid={$_G['setting']['defaultforumid']}&adddynamic_doing=1<!--{else}-->forum.php?mod=misc&action=nav<!--{/if}-->" class="doing-tool-item" id="moodfm_thread" title="{lang follow_new_thread}"><i class="fico-thread"></i></a>
					<!--{if $_G['setting']['pollforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['pollforumid']}&special=1&adddynamic_doing=1" class="doing-tool-item" id="moodfm_poll" title="{lang create_new_poll}"><i class="fico-assessment"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['tradeforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['tradeforumid']}&special=2&adddynamic_doing=1" class="doing-tool-item" id="moodfm_trade" title="{lang create_new_trade}"><i class="fico-cart"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['rewardforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['rewardforumid']}&special=3&adddynamic_doing=1" class="doing-tool-item" id="moodfm_reward" title="{lang publish_new_reward}"><i class="fico-help"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['activityforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['activityforumid']}&special=4&adddynamic_doing=1" class="doing-tool-item" id="moodfm_activity" title="{lang create_new_activity}"><i class="fico-interactive"></i></a>
					<!--{/if}-->
					<!--{if $_G['setting']['debateforumid']}-->
					<a href="forum.php?mod=post&action=newthread&fid={$_G['setting']['debateforumid']}&special=5&adddynamic_doing=1" class="doing-tool-item" id="moodfm_debate" title="{lang create_new_debate}"><i class="fico-vs"></i></a>
					<!--{/if}-->
				</li>
				<!-- 已选媒体预览区：选中图片/视频后显示 -->
				<li class="upload-main" id="MultiPicList" style="display:none;">
					<div class="image-main">
						<div id="mp_counter"></div>
						<div id="multipic_img"></div>
					</div>
				</li>
				<!-- 隐藏的文件选择框：由工具行中的图片/视频入口触发。
				     注意：不能用 display:none，部分手机浏览器（iOS / 内置 WebView）会忽略对不可见 file 控件的程序化点击 -->
				<li id="mp_hidden_inputs" style="position:absolute;left:-9999px;top:0;width:1px;height:1px;overflow:hidden;">
					<input name="photos[]" type="file" class="file" id="multipic_sel" multiple="multiple"
					       accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,image/jpeg,image/png">
					<!--{if $doing_videoallow}-->
					<input name="video" type="file" class="file" id="video_sel" accept="$doing_videoaccept">
					<!--{/if}-->
				</li>
			</div>
			<!--{if $_G['setting']['doingpollallow']}-->
			<div class="doing_poll_editor" id="doing_poll_editor" style="display:none;">
				<div class="doing_poll_editor_head">
					<span class="doing_poll_editor_badge"><i class="fico-vote"></i></span>
					<span class="doing_poll_editor_headtext">
						<span class="doing_poll_editor_title">{lang doing_poll_title}</span>
						<span class="doing_poll_editor_tip"><!--{eval echo str_replace('@num@', $doing_pollmaxopts, lang('home/template', 'doing_poll_editor_tip'));}--></span>
					</span>
					<a href="javascript:;" class="doing_poll_editor_close" onclick="mpPollToggle(); return false;">{lang doing_poll_collapse}</a>
				</div>
				<div class="doing_poll_options" id="doing_poll_options"></div>
				<div class="doing_poll_editor_ops">
					<a href="javascript:;" class="doing_poll_addopt" id="doing_poll_addopt" onclick="mpPollAddOption(); return false;">{lang doing_poll_add_option}</a>
					<span class="doing_poll_editor_spacer"></span>
					<!--{if $doing_pollmultiallow}-->
					<label class="doing_poll_switch">
						<input type="checkbox" name="poll[multi]" value="1">
						<span class="doing_poll_switch_track"><i></i></span>
						<span class="doing_poll_switch_text">{lang doing_poll_multi_tip}</span>
					</label>
					<!--{/if}-->
					<label class="doing_poll_days">
						<span class="doing_poll_days_label">{lang doing_poll_days}</span>
						<input type="number" name="poll[days]" min="0" max="3650" value="$doing_polldefaultdays" class="doing_poll_days_input">
						<span class="doing_poll_days_unit">{lang doing_poll_days_unit}</span>
					</label>
				</div>
				<div class="doing_poll_editor_hint">{lang doing_poll_days_tip}</div>
			</div>
			<!--{/if}-->
			<!--{if $_G['setting']['doingdebateallow']}-->
			<div class="doing_debate_editor" id="doing_debate_editor" style="display:none;">
				<div class="doing_debate_editor_head">
					<span class="doing_debate_editor_badge"><i class="fico-vs"></i></span>
					<span class="doing_debate_editor_headtext">
						<span class="doing_debate_editor_title">{lang doing_debate_title}</span>
						<span class="doing_debate_editor_tip">{lang doing_debate_editor_tip}</span>
					</span>
					<a href="javascript:;" class="doing_debate_editor_close" onclick="mpDebateToggle(); return false;">{lang doing_poll_collapse}</a>
				</div>
				<div class="doing_debate_editor_body">
					<label class="doing_debate_editor_rules">
						<span class="doing_debate_editor_label">{lang doing_debate_rules}</span>
						<input type="text" name="debate[rules]" maxlength="200" class="doing_debate_rules_input" placeholder="{lang doing_debate_rules_tip}">
					</label>
					<label class="doing_debate_days">
						<span class="doing_debate_days_label">{lang doing_debate_days}</span>
						<input type="number" name="debate[days]" min="0" max="{$doing_debatemaxdays}" value="$doing_debatedefaultdays" class="doing_debate_days_input">
						<span class="doing_debate_days_unit">{lang doing_poll_days_unit}</span>
					</label>
					<div class="doing_debate_editor_opinions">
						<label class="doing_debate_editor_rules">
							<span class="doing_debate_editor_label">{lang doing_debate_pro_title}</span>
							<input type="text" name="debate[pro]" maxlength="40" class="doing_debate_rules_input" placeholder="{lang doing_debate_pro_tip}">
						</label>
						<label class="doing_debate_editor_rules">
							<span class="doing_debate_editor_label">{lang doing_debate_con_title}</span>
							<input type="text" name="debate[con]" maxlength="40" class="doing_debate_rules_input" placeholder="{lang doing_debate_con_tip}">
						</label>
					</div>
				</div>
				<input type="hidden" name="debate[enable]" id="doing_debate_enable" value="1" disabled="disabled" />
				<div class="doing_debate_editor_hint">{lang doing_debate_days_tip}</div>
			</div>
			<!--{/if}-->
			<!--{if !empty($doing_articlecfg['allow'])}-->
			<div class="doing_article_editor" id="doing_article_editor" style="display:none;">
				<div class="doing_article_editor_head">
					<span class="doing_article_editor_badge"><i class="fico-edit"></i></span>
					<span class="doing_article_editor_headtext">
						<span class="doing_article_editor_title">{lang doing_article_editor_title}</span>
						<span class="doing_article_editor_tip"><!--{eval echo str_replace('@num@', $doing_articlecfg['maxlength'], lang('home/template', 'doing_article_editor_tip'));}--></span>
					</span>
					<a href="javascript:;" class="doing_article_editor_close" onclick="mpArticleToggle(); return false;">{lang doing_poll_collapse}</a>
				</div>
				<div class="doing_article_editor_body">
					<label class="doing_article_field">
						<span class="doing_article_label">{lang doing_article_title_label}</span>
						<input type="text" name="article[title]" maxlength="120" class="doing_article_title_input" placeholder="{lang doing_article_title_tip}">
					</label>
					<div class="doing_editor">
						<div class="doing_editor_toolbar">
							<a href="javascript:;" class="doing_article_tool_bold" title="{lang e_bold}" onclick="mpArticleWrap('[b]', '[/b]');return false;">B</a>
							<a href="javascript:;" title="{lang e_image}" onclick="mpArticleImage();return false;">{lang e_image}</a>
							<a href="javascript:;" title="{lang e_quote}" onclick="mpArticleWrap('[quote]', '[/quote]');return false;">{lang e_quote}</a>
							<a href="javascript:;" title="{lang e_url}" onclick="mpArticleLink();return false;">{lang e_url}</a>
						</div>
						<textarea name="article[body]" id="doingarticlemessage" rows="10" class="doing_article_body_input" placeholder="{lang doing_article_body_tip}"></textarea>
					</div>
					<div class="doing_article_field doing_article_access">
						<span class="doing_article_label">{lang doing_article_access_label}</span>
						<div class="doing_article_access_opts">
							<label class="doing_article_access_opt"><input type="radio" name="article[access]" value="free" class="doing_article_access_input" checked="checked" onclick="mpArticleAccessChange(this);"> {lang doing_article_access_free}</label>
							<!--{if !empty($doing_articlecfg['payallow']) && !empty($doing_articlecfg['creditid'])}-->
							<label class="doing_article_access_opt"><input type="radio" name="article[access]" value="pay" class="doing_article_access_input" onclick="mpArticleAccessChange(this);"> {lang doing_article_access_pay}</label>
							<!--{/if}-->
							<!--{if !empty($doing_articlecfg['fansallow'])}-->
							<label class="doing_article_access_opt"><input type="radio" name="article[access]" value="fans" class="doing_article_access_input" onclick="mpArticleAccessChange(this);"> {lang doing_article_access_fans}</label>
							<!--{/if}-->
						</div>
					</div>
					<!--{if !empty($doing_articlecfg['payallow']) && !empty($doing_articlecfg['creditid'])}-->
					<label class="doing_article_field doing_article_price" id="doing_article_price_row" style="display:none;">
						<span class="doing_article_label">{lang doing_article_price_label}</span>
						<input type="number" name="article[price]" min="0" max="{$doing_articlecfg['maxprice']}" value="0" class="doing_article_price_input">
						<span class="doing_article_price_unit">{$doing_articlecfg['creditunit']}</span>
						<span class="doing_article_price_tip"><!--{eval echo str_replace(['@min@', '@max@'], [$doing_articlecfg['minprice'], $doing_articlecfg['maxprice']], lang('home/template', 'doing_article_price_tip'));}--></span>
					</label>
					<!--{/if}-->
					<!--{if !empty($doing_articlecfg['fansallow'])}-->
					<div class="doing_article_fans_tiprow" id="doing_article_fans_row" style="display:none;">{lang doing_article_fans_tip}</div>
					<!--{/if}-->
				</div>
				<input type="hidden" name="article[enable]" id="doing_article_enable" value="1" disabled="disabled" />
				<div class="doing_article_editor_hint">{lang doing_article_editor_hint}</div>
			</div>
			<!--{/if}-->
			<!--{else}-->
			<ul class="post_box cl">
				<!--{if $commentcable[$type]}-->
				<label><li class="flex-box b0"><div class="flex tit"><!--{if $type == 'thread'}-->{lang post_add_inonetime}<!--{else}-->{lang comment_add_inonetime}<!--{/if}</div><div class="flex"></div><div class="flex y"><input type="checkbox" class="pc" name="iscomment" value="1"/></div></li></label>
				<!--{/if}-->
			</ul>
			<!--{/if}-->
			<div class="moodfm_f">
				<div class="moodfm_btn">
					<button type="submit" name="add" id="add" class="pgsbtn button">{lang publish}</button>
				</div>
			</div>
		</div>
		<!--{if $type}--><input type="hidden" name="type" value="$type" /><!--{/if}-->
		<!--{if $id}--><input type="hidden" name="id" value="$id" /><!--{/if}-->
		<!--{if !$type}--><input type="hidden" name="referer" value="home.php?mod=space&do=doing" /><!--{/if}-->
		<input type="hidden" name="addsubmit" value="true" />
		<input type="hidden" name="videoposter" id="videoposter" value="" />
		<input type="hidden" name="refer" value="$theurl" />
		<input type="hidden" name="topicid" value="$topicid" />
		<input type="hidden" name="formhash" value="{FORMHASH}" />
	</form>
</div>

<script type="text/javascript" reload="1">
	<!--{if !$type}-->
	var mpimgmax = {$doing_imgmaxnum};
	var mpimgmaxsize = {$doing_imgmaxsize} * 1024;
	var mpvideomaxsize = {$doing_videomaxsize} * 1048576;
	var mpvideoexts = '{$doing_videoext}';
	var MultiPicUploaded = 0;
	// 已选择但尚未提交的文件：与 file 控件保持同步，保证预览里的图片能随表单一起上传
	var mpFileStore = [];

	function mpShowError(msg) {
		if (typeof showError === 'function') {
			showError(msg);
		} else {
			alert(msg);
		}
	}

	// 同一元素的同一事件只绑定一次，避免重复绑定导致一次选择生成多份预览
	function mpBind(el, evt, fn) {
		if (!el || el['mpbound_' + evt]) {
			return;
		}
		el['mpbound_' + evt] = true;
		el.addEventListener(evt, fn);
	}

	// 把待上传文件回写到 file 控件，提交表单时才能带上这些文件
	function mpSyncFileInput() {
		var input = document.getElementById('multipic_sel');
		if (!input || typeof DataTransfer === 'undefined') {
			return;
		}
		try {
			var dt = new DataTransfer();
			for (var i = 0; i < mpFileStore.length; i++) {
				dt.items.add(mpFileStore[i]);
			}
			input.files = dt.files;
		} catch (e) {
		}
	}

	listenup();
	function listenup() {
		if (typeof FileReader === 'undefined') {
		} else {
			// 工具行入口：点击图片/视频按钮触发对应的隐藏文件选择框（对齐电脑端交互）
			var moodPicBtn = document.getElementById('moodfm_pic');
			var fileInput = document.getElementById('multipic_sel');
			if (moodPicBtn && fileInput) {
				mpBind(moodPicBtn, 'click', function(e) {
					e.preventDefault();
					fileInput.click();
				});
			}
			var moodVideoBtn = document.getElementById('moodfm_video');
			var videoInput = document.getElementById('video_sel');
			if (moodVideoBtn && videoInput) {
				mpBind(moodVideoBtn, 'click', function(e) {
					e.preventDefault();
					videoInput.click();
				});
				mpBind(videoInput, 'change', function(event) {
					const file = event.target.files && event.target.files[0];
					if (!file) {
						return;
					}
					const ext = (file.name.split('.').pop() || '').toLowerCase();
					if ((',' + mpvideoexts + ',').indexOf(',' + ext + ',') === -1) {
						var extmsg = '{lang doing_upload_video_ext_exceed}';
						mpShowError(extmsg.replace('@ext@', mpvideoexts));
						resetVideoInput();
						return;
					}
					if (file.size > mpvideomaxsize) {
						var sizemsg = '{lang doing_upload_video_size_exceed}';
						mpShowError(sizemsg.replace('@size@', {$doing_videomaxsize}));
						resetVideoInput();
						return;
					}
					// 视频限一个：重复选择时替换旧预览
					const oldPreview = document.getElementById('video_preview_item');
					if (oldPreview) {
						oldPreview.remove();
					}
					const multiPicList = document.getElementById('MultiPicList');
					if (multiPicList) {
						multiPicList.style.display = '';
					}
					const preview = document.createElement('div');
					preview.className = 'previewvideo z';
					preview.id = 'video_preview_item';
					const vthumb = document.createElement('video');
					vthumb.muted = true;
					vthumb.playsInline = true;
					vthumb.preload = 'metadata';
					vthumb.src = URL.createObjectURL(file);
					vthumb.style.width = '100%';
					vthumb.style.height = '100%';
					vthumb.style.objectFit = 'cover';
					// 截取视频首帧作为封面，提交时随表单传给服务端保存为「附件名.thumb.jpg」
					vthumb.addEventListener('loadedmetadata', function() {
						try {
							vthumb.currentTime = Math.min(1, (vthumb.duration || 2) * 0.1);
						} catch (e) {}
					});
					vthumb.addEventListener('seeked', function() {
						try {
							const cv = document.createElement('canvas');
							const vw = vthumb.videoWidth || 1280;
							const vh = vthumb.videoHeight || 720;
							const scale = Math.min(1, 720 / vw);
							cv.width = Math.round(vw * scale);
							cv.height = Math.round(vh * scale);
							cv.getContext('2d').drawImage(vthumb, 0, 0, cv.width, cv.height);
							const posterInput = document.getElementById('videoposter');
							if (posterInput) {
								posterInput.value = cv.toDataURL('image/jpeg', 0.72);
							}
						} catch (e) {}
					}, {once: true});
					const badge = document.createElement('div');
					badge.className = 'video_play_badge';
					const removeDiv = document.createElement('i');
					removeDiv.className = 'fico-error';
					removeDiv.onclick = function(e) {
						e.stopPropagation();
						resetVideoInput();
					};
					preview.onclick = function() {
						if (vthumb.paused) {
							vthumb.muted = false;
							vthumb.setAttribute('controls', 'controls');
							vthumb.play();
							preview.classList.add('playing');
						} else {
							vthumb.pause();
						}
					};
					preview.append(vthumb);
					preview.append(badge);
					preview.append(removeDiv);
					// 视频预览与图片缩略图同尺寸，且始终排在图片列表最前面
					const imgContainer = document.getElementById('multipic_img');
					imgContainer.insertBefore(preview, imgContainer.firstChild);
				});
			}
			mpBind(document.getElementById('multipic_sel'), 'change', function(event) {
				const imgContainer = document.getElementById('multipic_img');
				const multiPicList = document.getElementById('MultiPicList');
				const input = event.target;
				const files = input.files;

				// 先整体校验本次选择的文件：数量是否超限、单张是否超尺寸，未通过的立即提示并告知已选数量
				const accepted = [];
				for (let i = 0; i < files.length; i++) {
					const file = files[i];
					if (!file) {
						continue;
					}
					if (MultiPicUploaded + accepted.length >= mpimgmax) {
						var nummsg = '{lang doing_upload_pic_num_exceed}';
						mpShowError(nummsg.replace('@num@', mpimgmax).replace('@cur@', MultiPicUploaded + accepted.length));
						break;
					}
					if (file.size > mpimgmaxsize) {
						var picsizemsg = '{lang doing_upload_pic_size_exceed}';
						mpShowError(picsizemsg.replace('@size@', {$doing_imgmaxsize}));
						continue;
					}
					accepted.push(file);
				}
				// 把通过校验的文件并入待上传列表并回写到 file 控件：
				// 未通过校验的文件不会进入列表，多次选择也可以累加，提交表单时一起上传
				if (typeof DataTransfer !== 'undefined') {
					mpFileStore = mpFileStore.concat(accepted);
					mpSyncFileInput();
				} else {
					// 不支持 DataTransfer 的旧内核只能保留本次选择，避免预览与实际提交不一致
					mpFileStore = accepted.slice(0);
				}
				MultiPicUploaded = mpFileStore.length;
				if (accepted.length > 0 && multiPicList) {
					multiPicList.style.display = '';
				}
				for (let k = 0; k < accepted.length; k++) {
					(function(currentFile, index) {
						const reader = new FileReader();
						reader.onload = function(e) {
							const img = new Image();
							img.src = e.target.result;
							const imgWrapper = document.createElement('div');
							imgWrapper.className = 'previewbigpic z';
							imgWrapper.setAttribute('data-file-index', index);
							// 记录预览对应的文件，删除预览时据此把它从待上传列表移除
							imgWrapper.mpFile = currentFile;
							const removeDiv = document.createElement('i');
							removeDiv.className = 'fico-error';
							removeDiv.onclick = function() {
								MultiPicDel(this);
							};
							imgWrapper.append(img);
							imgWrapper.append(removeDiv);
							img.style.width = '100%';
							img.style.height = '100%';
							img.style.objectFit = 'cover';
							imgContainer.prepend(imgWrapper);
							updateMpCounter();
						};
						reader.onerror = function() {
						};
						reader.readAsDataURL(currentFile);
					})(accepted[k], k);
				}
			});
		}
	}

	function updateMpCounter() {
		const counter = document.getElementById('mp_counter');
		if (counter) {
			var countmsg = '{lang doing_upload_pic_count}';
			counter.innerHTML = countmsg
				.replace('@cur@', '<span class="mp_count_num">' + MultiPicUploaded + '</span>')
				.replace('@num@', mpimgmax);
			if (MultiPicUploaded >= mpimgmax) {
				counter.classList.add('mp_count_full');
			} else {
				counter.classList.remove('mp_count_full');
			}
		}
	}

	function resetVideoInput() {
		const item = document.getElementById('video_preview_item');
		if (item) {
			item.remove();
		}
		const posterInput = document.getElementById('videoposter');
		if (posterInput) {
			posterInput.value = '';
		}
		// 视频移除且没有图片时，隐藏整个预览区
		if (MultiPicUploaded <= 0) {
			const multiPicList = document.getElementById('MultiPicList');
			if (multiPicList) {
				multiPicList.style.display = 'none';
			}
		}
		const oldInput = document.getElementById('video_sel');
		if (oldInput) {
			const newInput = oldInput.cloneNode(true);
			newInput.value = '';
			oldInput.parentNode.replaceChild(newInput, oldInput);
			listenup();
		}
	}

	function MultiPicDel(obj) {
		var wrapper = obj.parentNode;
		// 从待上传列表中移除被删除的图片，并同步回 file 控件，避免删除后仍被提交
		if (wrapper && wrapper.mpFile) {
			for (var i = 0; i < mpFileStore.length; i++) {
				if (mpFileStore[i] === wrapper.mpFile) {
					mpFileStore.splice(i, 1);
					break;
				}
			}
			mpSyncFileInput();
		}
		MultiPicUploaded = mpFileStore.length;
		if (wrapper) {
			wrapper.remove();
		}
		updateMpCounter();

		if (MultiPicUploaded <= 0) {
			MultiPicUploaded = 0;
			// 图片删光且无视频预览时，隐藏整个预览区
			const videoItem = document.getElementById('video_preview_item');
			const multiPicList = document.getElementById('MultiPicList');
			if (!videoItem && multiPicList) {
				multiPicList.style.display = 'none';
			}
		}
	}

	function preview_pic(obj) {
		var hlthumb = obj.parentNode.childNodes[0];
		zoom(hlthumb, hlthumb.src);
	}

	var mpPollMaxOpts = {$doing_pollmaxopts};
	var mpPollLangOption = '{lang doing_poll_option}';
	var mpPollLangDelete = '{lang delete}';
	var mpPollLangNeed = '{lang doing_poll_need_options}';

	function mpPollEditorOpen() {
		var editor = document.getElementById('doing_poll_editor');
		return editor && editor.style.display !== 'none';
	}

	function mpPollRefreshAddBtn() {
		var box = document.getElementById('doing_poll_options');
		var btn = document.getElementById('doing_poll_addopt');
		if (box && btn) {
			btn.style.display = box.children.length >= mpPollMaxOpts ? 'none' : '';
		}
	}

	function mpPollRenumber() {
		var box = document.getElementById('doing_poll_options');
		if (!box) {
			return;
		}
		var rows = box.querySelectorAll('.doing_poll_option_row');
		for (var i = 0; i < rows.length; i++) {
			var no = rows[i].querySelector('.doing_poll_opt_no');
			if (no) {
				no.textContent = i + 1;
			}
		}
		mpPollRefreshAddBtn();
	}

	function mpPollAddOption() {
		var box = document.getElementById('doing_poll_options');
		if (!box || box.children.length >= mpPollMaxOpts) {
			return;
		}
		var row = document.createElement('div');
		row.className = 'doing_poll_option_row';
		var no = document.createElement('span');
		no.className = 'doing_poll_opt_no';
		row.appendChild(no);
		var input = document.createElement('input');
		input.type = 'text';
		input.name = 'poll[opts][]';
		input.maxLength = 40;
		input.className = 'doing_poll_opt_input';
		input.placeholder = mpPollLangOption + ' ' + (box.children.length + 1);
		row.appendChild(input);
		var del = document.createElement('a');
		del.href = 'javascript:;';
		del.className = 'doing_poll_delopt';
		del.title = mpPollLangDelete;
		del.setAttribute('aria-label', mpPollLangDelete);
		del.innerHTML = '&times;';
		del.onclick = function() {
			row.remove();
			mpPollRenumber();
		};
		row.appendChild(del);
		box.appendChild(row);
		mpPollRenumber();
	}

	function mpCheckSubmit() {
		if (mpPollEditorOpen()) {
			var opts = document.querySelectorAll('#doing_poll_options input[name="poll[opts][]"]');
			var filled = 0;
			for (var i = 0; i < opts.length; i++) {
				if (opts[i].value.replace(/\s/g, '') !== '') {
					filled++;
				}
			}
			if (filled < 2) {
				mpShowError(mpPollLangNeed);
				return false;
			}
		}
		if (mpArticleEditorOpen()) {
			var atinput = document.querySelector('input[name="article[title]"]');
			var abinput = document.querySelector('textarea[name="article[body]"]');
			if (!atinput || atinput.value.replace(/\s/g, '') === '') {
				mpShowError('{lang doing_article_title_required}');
				return false;
			}
			if (!abinput || abinput.value.replace(/\s/g, '') === '') {
				mpShowError('{lang doing_article_body_required}');
				return false;
			}
		}
		return true;
	}

	function mpPollToggle() {
		var editor = document.getElementById('doing_poll_editor');
		if (!editor) {
			return;
		}
		if (mpPollEditorOpen()) {
			editor.style.display = 'none';
			// 折叠时清空已填选项，避免隐藏状态下仍随表单提交
			var box = document.getElementById('doing_poll_options');
			if (box) {
				box.innerHTML = '';
			}
		} else {
			// 与辩论、长文互斥：同一记录只承载一种互动
			if (typeof mpDebateClose === 'function') {
				mpDebateClose();
			}
			if (typeof mpArticleClose === 'function') {
				mpArticleClose();
			}
			editor.style.display = '';
			var box = document.getElementById('doing_poll_options');
			if (box && !box.children.length) {
				mpPollAddOption();
				mpPollAddOption();
			}
		}
		var btn = document.getElementById('moodfm_pollnative');
		if (btn) {
			btn.classList.toggle('active', mpPollEditorOpen());
		}
	}

	(function() {
		var btn = document.getElementById('moodfm_pollnative');
		if (!btn) {
			return;
		}
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			mpPollToggle();
		});
	})();

	var mpDebateMaxDays = {$doing_debatemaxdays};

	function mpDebateEditorOpen() {
		var editor = document.getElementById('doing_debate_editor');
		return editor && editor.style.display !== 'none';
	}

	function mpDebateClose() {
		var editor = document.getElementById('doing_debate_editor');
		if (editor) {
			editor.style.display = 'none';
		}
		var enable = document.getElementById('doing_debate_enable');
		if (enable) {
			enable.disabled = true;
		}
		var btn = document.getElementById('moodfm_debatenative');
		if (btn) {
			btn.classList.remove('active');
		}
	}

	function mpDebateToggle() {
		var editor = document.getElementById('doing_debate_editor');
		if (!editor) {
			return;
		}
		if (mpDebateEditorOpen()) {
			mpDebateClose();
			return;
		}
		if (typeof mpPollEditorOpen === 'function' && mpPollEditorOpen()) {
			mpPollToggle();
		}
		if (typeof mpArticleClose === 'function') {
			mpArticleClose();
		}
		editor.style.display = '';
		var enable = document.getElementById('doing_debate_enable');
		if (enable) {
			enable.disabled = false;
		}
		var btn = document.getElementById('moodfm_debatenative');
		if (btn) {
			btn.classList.add('active');
		}
	}

	(function() {
		var btn = document.getElementById('moodfm_debatenative');
		if (!btn) {
			return;
		}
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			mpDebateToggle();
		});
	})();

	function mpArticleEditorOpen() {
		var editor = document.getElementById('doing_article_editor');
		return editor && editor.style.display !== 'none';
	}

	// 长文正文简易 BBCode 编辑：在光标处插入，选中文本则包裹
	function mpArticleInsert(text, cursorOffset) {
		var box = document.getElementById('doingarticlemessage');
		if (!box) {
			return;
		}
		var start = box.selectionStart || 0;
		var end = box.selectionEnd || 0;
		var value = box.value;
		box.value = value.substring(0, start) + text + value.substring(end);
		var caret = typeof cursorOffset === 'number' ? start + cursorOffset : start + text.length;
		box.selectionStart = box.selectionEnd = caret;
		box.focus();
	}

	function mpArticleWrap(open, close) {
		var box = document.getElementById('doingarticlemessage');
		if (!box) {
			return;
		}
		var start = box.selectionStart || 0;
		var end = box.selectionEnd || 0;
		var selected = box.value.substring(start, end);
		// 未选中时把光标停在标签中间，方便直接输入
		mpArticleInsert(open + selected + close, selected ? open.length + selected.length + close.length : open.length);
	}

	function mpArticleLink() {
		var box = document.getElementById('doingarticlemessage');
		var selected = '';
		if (box) {
			selected = box.value.substring(box.selectionStart || 0, box.selectionEnd || 0);
		}
		var url = window.prompt('{lang e_url}');
		if (!url) {
			return;
		}
		var label = selected || url;
		mpArticleInsert('[url=' + url + ']' + label + '[/url]');
	}

	function mpArticleImage() {
		var url = window.prompt('{lang e_image}');
		if (!url) {
			return;
		}
		mpArticleInsert('[img]' + url + '[/img]');
	}

	function mpArticleClose() {
		var editor = document.getElementById('doing_article_editor');
		if (editor) {
			editor.style.display = 'none';
		}
		var enable = document.getElementById('doing_article_enable');
		if (enable) {
			enable.disabled = true;
		}
		var btn = document.getElementById('moodfm_articlenative');
		if (btn) {
			btn.classList.remove('active');
		}
	}

	function mpArticleToggle() {
		var editor = document.getElementById('doing_article_editor');
		if (!editor) {
			return;
		}
		if (mpArticleEditorOpen()) {
			mpArticleClose();
			return;
		}
		// 与投票、辩论互斥：同一记录只承载一种互动
		if (typeof mpPollEditorOpen === 'function' && mpPollEditorOpen()) {
			mpPollToggle();
		}
		if (typeof mpDebateEditorOpen === 'function' && mpDebateEditorOpen()) {
			mpDebateToggle();
		}
		editor.style.display = '';
		var enable = document.getElementById('doing_article_enable');
		if (enable) {
			enable.disabled = false;
		}
		var btn = document.getElementById('moodfm_articlenative');
		if (btn) {
			btn.classList.add('active');
		}
	}

	(function() {
		var btn = document.getElementById('moodfm_articlenative');
		if (!btn) {
			return;
		}
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			mpArticleToggle();
		});
	})();

	// 阅读权限三选一：公开 / 付费 / 仅粉丝，付费与粉丝互斥
	function mpArticleAccessChange(input) {
		var mode = input && input.value ? input.value : 'free';
		var priceRow = document.getElementById('doing_article_price_row');
		var fansRow = document.getElementById('doing_article_fans_row');
		if (priceRow) {
			priceRow.style.display = mode === 'pay' ? '' : 'none';
		}
		if (fansRow) {
			fansRow.style.display = mode === 'fans' ? '' : 'none';
		}
		if (mode !== 'pay') {
			var priceInput = document.querySelector('input[name="article[price]"]');
			if (priceInput) {
				priceInput.value = 0;
			}
		}
	}

	(function() {
		var checked = document.querySelector('input[name="article[access]"]:checked');
		if (checked) {
			mpArticleAccessChange(checked);
		}
	})();
<!--{/if}-->
</script>
