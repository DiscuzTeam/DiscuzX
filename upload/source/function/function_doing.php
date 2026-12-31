<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/**
 * @param mixed $value
 * @param array $recommend_status
 * @return array
 */
function domessageformat(array $value, array $recommend_status): array {
	global $_G;
	$value['fields'] = json_decode($value['fields'] ?? '', true) ?: [];
	if(!empty($value['ip'])) {
		$value['ip'] = ip::to_display($value['ip']);
		$value['iplocation'] = $_G['setting']['showiplocation'] ? ip::convert($value['ip'], true) : '';
	}

	// 处理记录内容，确保链接和媒体正确显示
	require_once libfile('function/discuzcode');
	$value['message'] = preg_replace_callback('/<a\b[^>]*>.*?<\/a>|<[^>]*>|http[s]?:\/\/[a-zA-Z0-9\-\._~:\/?#[\]@!\$&\'\(\)\*\+,;=.]+/is', function($matches) {
		if($matches[0][0] === '<') {
			return $matches[0];
		}
		$url = $matches[0];
		$url = preg_replace('/(&nbsp;)+$/', '', $url);
		$url = trim($url);
		if(isVideoUrl($url) || parseflv($url)) {
			$media = parsemedia('x,500,373', $url);
			return '<br />'.$media.'<br />';
		} elseif(isAudioUrl($url)) {
			$audio = parseaudio($url);
			return '<br />'.$audio.'<br />';
		} else {
			return '<a href="'.dhtmlspecialchars($url).'" target="_blank" rel="nofollow">'.dhtmlspecialchars($url).'</a>';
		}
	}, $value['message']);
	// 解析标签并转换为链接
	if(!empty($value['fields']['tags']) && is_array($value['fields']['tags'])) {
		foreach($value['fields']['tags'] as $tagid => $tag) {
			if(!empty($tag) && !empty($tagid)) {
				// 构建标签链接
				$tag_url = "home.php?mod=space&do=doing&tagid={$tagid}";
				$tag_link = "<a href=\"{$tag_url}\" class=\"tag doing_tag\" target=\"_blank\">#{$tag}#</a>";
				// 将message中的#标签名替换为链接
				$value['message'] = preg_replace("/#{$tag}#/i", $tag_link, $value['message']);
				$value['message'] = preg_replace("/#{$tag}(?=\s|$)/i", $tag_link, $value['message'].' ');
			}
		}
	}
	$value['body_data'] = dunserialize($value['body_data']);
	$searchs = $replaces = [];
	if($value['body_data']) {
		foreach(array_keys($value['body_data']) as $key) {
			$searchs[] = '{'.$key.'}';
			$replaces[] = $value['body_data'][$key];
		}
		if($value['body_data']['image']) $value['image'] = $value['body_data']['image'];
		if($value['body_data']['image_link']) $value['image_link'] = $value['body_data']['image_link'];
	}
	$value['body_template'] = str_replace($searchs, $replaces, $value['body_template']);
	// 使用预查询的点赞状态，避免循环内查询
	$value['recomends'] = $value['recomends'] ? $value['recomends'] : 0;
	$value['recommendstatus'] = isset($recommend_status[$value['doid']]) ? $recommend_status[$value['doid']] : 0;
	// 记录内原生投票：选项与票数全部存放在 fields.poll 中，只读格式化，不回写
	// 待审核记录不展示投票卡，避免出现无法参与投票的状态
	$value['poll'] = !empty($value['status']) ? [] : doing_poll_format(isset($value['fields']['poll']) ? $value['fields']['poll'] : [], $_G['uid']);
	// 记录内原生辩论：正反得分由论点点赞在列表层批量聚合后覆盖，这里先给出无统计的基础赛况
	$value['debate'] = !empty($value['status']) ? [] : doing_debate_format(isset($value['fields']['debate']) ? $value['fields']['debate'] : [], $_G['uid'], [], $value['uid']);

	return $value;
}

/**
 * 记录内原生投票：读取站点设置（后台 -> 记录设置）
 *
 * 该功能为轻互动实验项，默认关闭；票数与投票人全部存放在 home_doing.fields.poll，
 * 不新增数据表，因此仅适合选项少、参与人数有限的表态型投票。
 */
function doing_poll_config(): array {
	$setting = getglobal('setting');
	$maxopts = intval(isset($setting['doingpollmaxopts']) ? $setting['doingpollmaxopts'] : 6);
	if($maxopts < 2) {
		$maxopts = 2;
	} elseif($maxopts > 10) {
		$maxopts = 10;
	}
	return [
		'allow' => !empty($setting['doingpollallow']),
		'maxopts' => $maxopts,
		'multiallow' => !isset($setting['doingpollmultiallow']) || intval($setting['doingpollmultiallow']),
		'defaultdays' => max(0, intval(isset($setting['doingpolldefaultdays']) ? $setting['doingpolldefaultdays'] : 0)),
		'showresult' => !isset($setting['doingpollshowresult']) ? 1 : intval($setting['doingpollshowresult']),
	];
}

/**
 * 规范化 fields.poll 结构，非法或缺项时返回空数组
 *
 * 结构：opts[{id,label,count}], multi, expire, v, voters{u<uid>: optid|[optid]}
 * label 在写入时已做过 HTML 转义，输出侧不再重复转义。
 */
function doing_poll_raw($value): array {
	if(empty($value) || !is_array($value) || empty($value['opts']) || !is_array($value['opts'])) {
		return [];
	}
	$opts = $seen = [];
	foreach($value['opts'] as $k => $opt) {
		if(!is_array($opt) || !isset($opt['label']) || !is_scalar($opt['label'])) {
			continue;
		}
		$id = intval(isset($opt['id']) ? $opt['id'] : ($k + 1));
		if($id <= 0 || isset($seen[$id])) {
			continue;
		}
		$seen[$id] = 1;
		$opts[] = [
			'id' => $id,
			'label' => trim(strip_tags((string)$opt['label'])),
			'count' => max(0, intval(isset($opt['count']) ? $opt['count'] : 0)),
		];
	}
	if(count($opts) < 2) {
		return [];
	}
	return [
		'opts' => $opts,
		'multi' => !empty($value['multi']) ? 1 : 0,
		'expire' => max(0, intval(isset($value['expire']) ? $value['expire'] : 0)),
		'v' => max(0, intval(isset($value['v']) ? $value['v'] : 0)),
		'voters' => isset($value['voters']) && is_array($value['voters']) ? $value['voters'] : [],
	];
}

/**
 * 把 fields.poll 格式化为模板可直接使用的结构
 *
 * @param array $value 原始 fields.poll
 * @param int $uid 当前用户，0 表示游客
 */
function doing_poll_format($value, $uid = 0): array {
	$raw = doing_poll_raw($value);
	if(!$raw) {
		return [];
	}
	$config = doing_poll_config();
	// 站点关闭记录投票后，历史投票卡一并停止展示，避免出现无法参与的死投票
	if(!$config['allow']) {
		return [];
	}
	$uid = intval($uid);

	$total = 0;
	foreach($raw['opts'] as $opt) {
		$total += $opt['count'];
	}
	$voters = count($raw['voters']);
	$hasvoted = false;
	$myvote = [];
	if($uid) {
		// 兼容 u<uid> 与旧版纯 uid 两种键名
		if(isset($raw['voters']['u'.$uid])) {
			$myvote = $raw['voters']['u'.$uid];
		} elseif(isset($raw['voters'][$uid])) {
			$myvote = $raw['voters'][$uid];
		}
		$myvote = is_array($myvote) ? array_map('intval', $myvote) : [intval($myvote)];
		$myvote = array_values(array_unique(array_filter($myvote)));
		$hasvoted = !empty($myvote);
	}
	$expired = $raw['expire'] > 0 && $raw['expire'] < TIMESTAMP;
	$showresult = !$config['showresult'] || $hasvoted || $expired;
	$base = $voters > 0 ? $voters : max(1, $total);

	$opts = [];
	foreach($raw['opts'] as $opt) {
		$percent = $showresult && $base > 0 ? (int)round($opt['count'] * 100 / $base) : 0;
		if($percent > 100) {
			$percent = 100;
		}
		$opts[] = [
			'id' => $opt['id'],
			'label' => $opt['label'],
			'count' => $showresult ? $opt['count'] : 0,
			'percent' => $percent,
			'voted' => in_array($opt['id'], $myvote) ? 1 : 0,
		];
	}

	return [
		'opts' => $opts,
		'total' => $showresult ? $total : 0,
		'voters' => $showresult ? $voters : 0,
		'multi' => $raw['multi'],
		'expire' => $raw['expire'],
		'expired' => $expired ? 1 : 0,
		'hasvoted' => $hasvoted ? 1 : 0,
		'showresult' => $showresult ? 1 : 0,
		'canvote' => (!$hasvoted && !$expired && $uid && $config['allow']) ? 1 : 0,
	];
}

/**
 * 解析发布表单中的投票数据，返回可直接写入 fields.poll 的结构
 *
 * 选项文案在此处统一转义（与记录正文一致），模板输出时不再二次转义。
 */
function doing_poll_build($input): array {
	$config = doing_poll_config();
	if(!$config['allow'] || !is_array($input) || empty($input['opts']) || !is_array($input['opts'])) {
		return [];
	}
	$labels = [];
	foreach($input['opts'] as $label) {
		if(!is_scalar($label)) {
			continue;
		}
		$label = getstr((string)$label, 40, 0, 0, 0);
		$label = preg_replace('/\s+/u', ' ', $label);
		if($label === '' || isset($labels[$label])) {
			continue;
		}
		$labels[$label] = 1;
	}
	if(count($labels) < 2) {
		return [];
	}
	$opts = [];
	$id = 0;
	foreach(array_keys($labels) as $label) {
		if($id >= $config['maxopts']) {
			break;
		}
		$opts[] = ['id' => ++$id, 'label' => (string)$label, 'count' => 0];
	}
	if(count($opts) < 2) {
		return [];
	}

	$days = max(0, intval(isset($input['days']) ? $input['days'] : 0));
	if(!$days && $config['defaultdays'] > 0) {
		$days = $config['defaultdays'];
	}
	$days = min($days, 3650);

	return [
		'opts' => $opts,
		'multi' => !empty($input['multi']) && $config['multiallow'] ? 1 : 0,
		'expire' => $days > 0 ? TIMESTAMP + $days * 86400 : 0,
		'v' => 1,
		'voters' => [],
	];
}

/**
 * 计算一次投票结果（不做落库），调用方负责按版本号乐观锁写回
 *
 * @param array $fields 记录完整的 fields 数组
 * @param int $uid 投票用户
 * @param array $optids 提交的选项 ID
 * @return array error 为空表示成功；成功时 fields/poll/oldv 有效
 */
function doing_poll_vote(array $fields, $uid, $optids): array {
	$config = doing_poll_config();
	if(!$config['allow']) {
		return ['error' => 'doing_poll_disabled'];
	}
	$uid = intval($uid);
	if(!$uid) {
		return ['error' => 'to_login'];
	}
	$raw = doing_poll_raw(isset($fields['poll']) ? $fields['poll'] : []);
	if(!$raw) {
		return ['error' => 'doing_poll_invalid'];
	}
	if($raw['expire'] > 0 && $raw['expire'] < TIMESTAMP) {
		return ['error' => 'doing_poll_closed'];
	}
	$vkey = 'u'.$uid;
	if(isset($raw['voters'][$vkey]) || isset($raw['voters'][$uid])) {
		return ['error' => 'doing_poll_voted'];
	}

	$validids = [];
	foreach($raw['opts'] as $opt) {
		$validids[$opt['id']] = 1;
	}
	$chosen = [];
	foreach((array)$optids as $optid) {
		$optid = intval($optid);
		if(isset($validids[$optid]) && !in_array($optid, $chosen)) {
			$chosen[] = $optid;
		}
	}
	if(empty($chosen)) {
		return ['error' => 'doing_poll_invalid'];
	}
	if(!$raw['multi']) {
		$chosen = [$chosen[0]];
	}

	foreach($raw['opts'] as &$opt) {
		if(in_array($opt['id'], $chosen)) {
			$opt['count']++;
		}
	}
	unset($opt);

	unset($raw['voters'][$uid]);
	$raw['voters'][$vkey] = $raw['multi'] ? $chosen : $chosen[0];
	$raw['v']++;

	$oldv = isset($fields['poll']['v']) ? (string)max(0, intval($fields['poll']['v'])) : '';
	$fields['poll'] = $raw;

	return ['error' => '', 'fields' => $fields, 'poll' => $raw, 'oldv' => $oldv];
}

/**
 * 记录内原生辩论：读取站点设置（后台 -> 记录设置 -> 辩论）
 *
 * 与记录投票一致，赛况与规则保存在 home_doing.fields.debate，立场标记保存在
 * home_docomment.fields.side；正反得分由各立场的论点点赞数在读取时聚合，
 * 不写回任何计数列，也不新增数据表。
 */
function doing_debate_config(): array {
	$setting = getglobal('setting');
	$maxdays = intval(isset($setting['doingdebatemaxdays']) ? $setting['doingdebatemaxdays'] : 90);
	if($maxdays <= 0) {
		$maxdays = 3650;
	} elseif($maxdays > 3650) {
		$maxdays = 3650;
	}
	return [
		'allow' => !empty($setting['doingdebateallow']),
		'defaultdays' => max(0, min(3650, intval(isset($setting['doingdebatedefaultdays']) ? $setting['doingdebatedefaultdays'] : 0))),
		'maxdays' => $maxdays,
		'showscore' => !isset($setting['doingdebateshowscore']) ? 1 : intval($setting['doingdebateshowscore']),
	];
}

/**
 * 规范化 fields.debate 结构，非法或缺项时返回空数组
 *
 * 结构：status(open|closed), rules, deadline, winner(pro|con|''), judge, v
 */
function doing_debate_raw($value): array {
	if(empty($value) || !is_array($value)) {
		return [];
	}
	$status = isset($value['status']) && $value['status'] === 'closed' ? 'closed' : 'open';
	$winner = isset($value['winner']) && in_array($value['winner'], ['pro', 'con'], true) ? $value['winner'] : '';
	$pro = isset($value['pro']) && is_scalar($value['pro']) ? trim((string)$value['pro']) : '';
	$con = isset($value['con']) && is_scalar($value['con']) ? trim((string)$value['con']) : '';
	return [
		'status' => $status,
		'rules' => isset($value['rules']) && is_scalar($value['rules']) ? (string)$value['rules'] : '',
		'pro' => $pro !== '' ? cutstr($pro, 300, '') : '',
		'con' => $con !== '' ? cutstr($con, 300, '') : '',
		'deadline' => max(0, intval(isset($value['deadline']) ? $value['deadline'] : 0)),
		'winner' => $winner,
		'judge' => max(0, intval(isset($value['judge']) ? $value['judge'] : 0)),
		'v' => max(0, intval(isset($value['v']) ? $value['v'] : 0)),
	];
}

/**
 * 把 fields.debate 格式化为模板可直接使用的赛况
 *
 * @param array $value   原始 fields.debate
 * @param int   $uid     当前用户，0 表示游客
 * @param array $stat    读取时聚合的得分与立场：pro/con.score|count，mystance
 * @param int   $authorUid 辩论发起人，用于判定裁定权限
 */
function doing_debate_format($value, $uid = 0, $stat = [], $authorUid = 0): array {
	global $_G;
	$raw = doing_debate_raw($value);
	if(!$raw) {
		return [];
	}
	$config = doing_debate_config();
	// 站点关闭记录辩论后，历史辩论卡一并停止展示
	if(!$config['allow']) {
		return [];
	}
	$uid = intval($uid);
	$authorUid = intval($authorUid);
	$expired = $raw['deadline'] > 0 && $raw['deadline'] < TIMESTAMP;
	$closed = $raw['status'] === 'closed' || $expired;
	$canjudge = $uid && ($uid === $authorUid || $uid === $raw['judge']
		|| $_G['adminid'] == 1 || checkperm('managedoing'));
	$mystance = isset($stat['mystance']) && in_array($stat['mystance'], ['pro', 'con'], true) ? $stat['mystance'] : '';

	$proscore = max(0, intval(isset($stat['pro']['score']) ? $stat['pro']['score'] : 0));
	$conscore = max(0, intval(isset($stat['con']['score']) ? $stat['con']['score'] : 0));
	$procount = max(0, intval(isset($stat['pro']['count']) ? $stat['pro']['count'] : 0));
	$concount = max(0, intval(isset($stat['con']['count']) ? $stat['con']['count'] : 0));
	$total = $proscore + $conscore;

	// 正反方名称：发布时填写观点则使用观点，否则回落为「正方 / 反方」
	$protopic = $raw['pro'] !== '' ? $raw['pro'] : lang('home/template', 'doing_debate_pro');
	$contopic = $raw['con'] !== '' ? $raw['con'] : lang('home/template', 'doing_debate_con');

	// 与投票的「结果仅投票后可见」对齐：进行中默认不公开得分，结束后或已表态可见
	$showscore = !$config['showscore'] || $closed || $mystance || $canjudge;
	$propercent = $conpercent = 0;
	if($total > 0) {
		$propercent = (int)round($proscore * 100 / $total);
		$propercent = max(0, min(100, $propercent));
		$conpercent = 100 - $propercent;
	} elseif($proscore === $conscore) {
		$propercent = $conpercent = 50;
	}

	return [
		'rules' => $raw['rules'],
		'deadline' => $raw['deadline'],
		'closed' => $closed ? 1 : 0,
		'expired' => $expired ? 1 : 0,
		'winner' => $closed ? $raw['winner'] : '',
		'status' => $closed ? 'closed' : 'open',
		'mystance' => $mystance,
		'canjoin' => (!$closed && $uid && checkperm('allowdoing')) ? 1 : 0,
		'canjudge' => $canjudge ? 1 : 0,
		'showscore' => $showscore ? 1 : 0,
		'pro' => [
			'title' => $protopic,
			'score' => $showscore ? $proscore : 0,
			'count' => $procount,
			'percent' => $showscore ? $propercent : 0,
			'winner' => $closed && $raw['winner'] === 'pro' ? 1 : 0,
		],
		'con' => [
			'title' => $contopic,
			'score' => $showscore ? $conscore : 0,
			'count' => $concount,
			'percent' => $showscore ? $conpercent : 0,
			'winner' => $closed && $raw['winner'] === 'con' ? 1 : 0,
		],
	];
}

/**
 * 判断记录当前是否处于可辩论状态（存在辩论、未结束、未过期、站点开启）
 */
function doing_debate_open($value): bool {
	if(!doing_debate_config()['allow']) {
		return false;
	}
	$raw = doing_debate_raw($value);
	if(!$raw || $raw['status'] === 'closed') {
		return false;
	}
	if($raw['deadline'] > 0 && $raw['deadline'] < TIMESTAMP) {
		return false;
	}
	return true;
}

/**
 * 立场白名单：只接受 pro / con，其余一律视为未表态
 */
function doing_debate_side($side): string {
	return in_array($side, ['pro', 'con'], true) ? $side : '';
}

/**
 * 解析发布表单中的辩论数据，返回可直接写入 fields.debate 的结构
 *
 * 议题使用记录正文，这里只收规则与有效期；未勾选且未填写时返回空数组。
 * 规则文案在此处统一转义（与记录正文一致），模板输出时不再二次转义。
 */
function doing_debate_build($input): array {
	$config = doing_debate_config();
	if(!$config['allow'] || !is_array($input) || empty($input['enable'])) {
		return [];
	}
	$rules = '';
	if(isset($input['rules']) && is_scalar($input['rules'])) {
		$rules = getstr((string)$input['rules'], 200, 0, 0, 1);
		$rules = preg_replace('/\s+/u', ' ', $rules);
	}
	$pro = '';
	if(isset($input['pro']) && is_scalar($input['pro'])) {
		$pro = trim((string)$input['pro']);
		$pro = $pro !== '' ? mb_substr($pro, 0, 40, 'UTF-8') : '';
		$pro = preg_replace('/\s+/u', ' ', getstr($pro, 0));
	}
	$con = '';
	if(isset($input['con']) && is_scalar($input['con'])) {
		$con = trim((string)$input['con']);
		$con = $con !== '' ? mb_substr($con, 0, 40, 'UTF-8') : '';
		$con = preg_replace('/\s+/u', ' ', getstr($con, 0));
	}
	$days = max(0, intval(isset($input['days']) ? $input['days'] : 0));
	if(!$days && $config['defaultdays'] > 0) {
		$days = $config['defaultdays'];
	}
	$days = min($days, $config['maxdays']);
	return [
		'status' => 'open',
		'rules' => $rules,
		'pro' => $pro,
		'con' => $con,
		'deadline' => $days > 0 ? TIMESTAMP + $days * 86400 : 0,
		'winner' => '',
		'judge' => 0,
		'v' => 1,
	];
}
/**
 * 记录长文与付费阅读（零改表方案）
 *
 * 数据落点：
 * - 正文、标题、价格、更新时间全部存放在 home_doing.fields.article；
 * - home_doing.message 继续作为公开摘要；
 * - 付费流水写入 common_credit_log：BDO 购买支出 / RDO 买家退款 / SDO 作者收入（退款时写负数扣回）。
 * 付费状态、付费人数都从积分日志实时推算，不新增表、不修改既有列。
 */
function doing_article_config(): array {
	global $_G;
	$setting = $_G['setting'] ?? [];
	$maxlength = intval(isset($setting['doingarticlemaxlength']) ? $setting['doingarticlemaxlength'] : 10000);
	$maxlength = max(500, min(50000, $maxlength));
	$minprice = max(1, intval(isset($setting['doingarticleminprice']) ? $setting['doingarticleminprice'] : 1));
	$maxprice = intval(isset($setting['doingarticlemaxprice']) ? $setting['doingarticlemaxprice'] : 1000);
	$maxprice = max($minprice, min(100000, $maxprice));
	$creditid = isset($setting['creditstransextra'][1]) ? intval($setting['creditstransextra'][1]) : 0;
	$creditname = $creditunit = '';
	if($creditid > 0 && !empty($setting['extcredits'][$creditid])) {
		$creditname = (string)$setting['extcredits'][$creditid]['title'];
		$creditunit = (string)$setting['extcredits'][$creditid]['unit'];
	}
	return [
		'allow' => !empty($setting['doingarticleallow']),
		'payallow' => !empty($setting['doingarticlepayallow']),
		// 仅粉丝可阅依赖「站点功能 - 关注」，关注功能关闭时该选项不生效
		'fansallow' => !empty($setting['doingarticlefansallow']) && !empty($setting['followerstatus']),
		'maxlength' => $maxlength,
		'minprice' => $minprice,
		'maxprice' => $maxprice,
		'refundonremove' => !isset($setting['doingarticlerefundonremove']) || intval($setting['doingarticlerefundonremove']) ? 1 : 0,
		'creditid' => $creditid,
		'creditname' => $creditname,
		'creditunit' => $creditunit,
		'tax' => max(0, min(1, floatval(isset($setting['creditstax']) ? $setting['creditstax'] : 0))),
	];
}

/**
 * 判断当前登录者是否具备长文管理权限
 */
function doing_article_canmanage($uid = 0): bool {
	global $_G;
	return intval($_G['adminid']) == 1 || checkperm('managedoing');
}

/**
 * 计算作者实收：按交易税向下取整，售价较低取整归零时至少给作者 1 积分
 *
 * 与 doing_article_pay() 扣款、doing_article_refund() 退款回扣共用同一口径，
 * 避免 1 积分长文因 floor(1 * (1 - 0.2)) = 0 导致作者分文未得。
 */
function doing_article_netincome($price): int {
	global $_G;
	$price = intval($price);
	if($price <= 0) {
		return 0;
	}
	$tax = max(0, min(1, floatval(isset($_G['setting']['creditstax']) ? $_G['setting']['creditstax'] : 0)));
	if($tax >= 1) {
		return 0;
	}
	$net = intval(floor($price * (1 - $tax)));
	return max(1, min($price, $net));
}

/**
 * 从已解码的 fields 中提取长文元数据；非长文返回空数组
 */
function doing_article_meta($fields): array {
	if(empty($fields['article']) || !is_array($fields['article']) || empty($fields['article']['enable'])) {
		return [];
	}
	$article = $fields['article'];
	return [
		'enable' => 1,
		'title' => isset($article['title']) && is_scalar($article['title']) ? (string)$article['title'] : '',
		'price' => max(0, intval(isset($article['price']) ? $article['price'] : 0)),
		'fansonly' => empty($article['fansonly']) ? 0 : 1,
		'body' => isset($article['body']) && is_scalar($article['body']) ? (string)$article['body'] : '',
		'updatetime' => max(0, intval(isset($article['updatetime']) ? $article['updatetime'] : 0)),
	];
}

/**
 * 生成公开摘要：去掉正文 HTML 标签后截断
 */
function doing_article_excerpt($content, $length = 150): string {
	$text = preg_replace('/\s+/u', ' ', trim(strip_tags((string)$content)));
	return cutstr($text, max(1, intval($length)), '...');
}

/**
 * 解析发布/编辑表单中的长文数据；未开启时返回空数组
 *
 * @return array error 非空表示校验失败；成功时返回 title/body/price
 */
function doing_article_input($input): array {
	global $_G;
	$config = doing_article_config();
	if(empty($input['enable'])) {
		return [];
	}
	$rawtitle = isset($input['title']) && is_scalar($input['title']) ? (string)$input['title'] : '';
	$rawtitle = preg_replace('/\s+/u', ' ', trim($rawtitle));
	// 标题按字符数截断，不能用 getstr 的字节长度，否则中文会在 60 字左右被截
	$rawtitle = function_exists('mb_substr') ? mb_substr($rawtitle, 0, 120, 'UTF-8') : cutstr($rawtitle, 240, '');
	$title = getstr($rawtitle, 0, 0, 0, 0, 0);
	if($title === '') {
		return ['error' => 'doing_article_title_required'];
	}
	$rawbody = isset($input['body']) && is_scalar($input['body']) ? (string)$input['body'] : '';
	if(trim($rawbody) === '') {
		return ['error' => 'doing_article_body_required'];
	}
	// 内置编辑器插入图片时会自动带上尺寸 [img=宽,高]，记录正文统一按自适应宽度解析
	$rawbody = preg_replace('/\[img=\d+\s*,\s*\d+\]/i', '[img]', $rawbody);
	if(dstrlen($rawbody) > $config['maxlength']) {
		return ['error' => 'doing_article_body_toolong', 'maxlength' => $config['maxlength']];
	}
	// 简易 BBCode 编辑器：bbcode=2 开启自动链接与 [img] 解析
	// 长度已在上方按字符数校验，这里不再传 cutstr 长度，避免中文按 2 计数被二次截断
	$body = getstr($rawbody, 0, 0, 0, 2);
	// 编辑器插入的 [url=地址]文字[/url] 家庭端解析器不识别，这里补成链接并校验协议
	// 此时正文已含 bbcode2html 生成的标签，地址中不允许出现空白、引号和尖括号，否则会拼坏 href 属性
	$body = preg_replace_callback('/\[url=([^\s\[\]"\'<>]+)\](.+?)\[\/url\]/is', function($matches) {
		if(!preg_match('/^(https?|ftp|mailto|tel):/i', $matches[1])) {
			return $matches[2];
		}
		return '<a href="'.$matches[1].'" target="_blank" rel="nofollow">'.$matches[2].'</a>';
	}, $body);
	// bbcode2html 已用 <br /> 表示换行，正文又按 pre-wrap 展示，去掉残留换行避免重复空行
	$body = str_replace(["\r\n", "\r", "\n"], '', $body);
	// 阅读权限三选一：公开 / 付费阅读 / 仅粉丝可阅；付费与粉丝互斥，不允许同时设置
	$access = isset($input['access']) && is_scalar($input['access']) ? (string)$input['access'] : '';
	if(!in_array($access, ['free', 'pay', 'fans'], true)) {
		// 兼容未携带 access 的调用：按价格与粉丝标记反推，两者同时出现视为冲突
		$legacyprice = max(0, intval(isset($input['price']) ? $input['price'] : 0));
		$legacyfans = empty($input['fansonly']) ? 0 : 1;
		if($legacyprice > 0 && $legacyfans) {
			return ['error' => 'doing_article_access_conflict'];
		}
		$access = $legacyfans ? 'fans' : ($legacyprice > 0 ? 'pay' : 'free');
	}
	$price = $access == 'pay' ? max(0, intval(isset($input['price']) ? $input['price'] : 0)) : 0;
	$fansonly = $access == 'fans' ? 1 : 0;
	if($access == 'pay') {
		if($price <= 0) {
			return ['error' => 'doing_article_price_required', 'minprice' => $config['minprice'], 'maxprice' => $config['maxprice']];
		}
		if(!$config['payallow']) {
			return ['error' => 'doing_article_pay_disabled'];
		}
		if(!$config['creditid']) {
			return ['error' => 'credits_transaction_disabled'];
		}
		if($price < $config['minprice'] || $price > $config['maxprice']) {
			return ['error' => 'doing_article_price_invalid', 'minprice' => $config['minprice'], 'maxprice' => $config['maxprice']];
		}
	} elseif($access == 'fans') {
		// 仅粉丝可阅：依赖站点关注功能，且作者本人需允许被关注，否则正文将无人可读
		if(!$config['fansallow']) {
			return ['error' => 'doing_article_fans_disabled'];
		}
		$home = table_common_member_field_home::t()->fetch($_G['uid']);
		if(!empty($home) && isset($home['allowasfollow']) && !$home['allowasfollow']) {
			return ['error' => 'doing_article_fans_allowasfollow'];
		}
	}
	return ['error' => '', 'title' => $title, 'body' => $body, 'price' => $price, 'fansonly' => $fansonly, 'access' => $access];
}

/**
 * 批量推算记录的长文付费人数与当前用户的付费状态
 *
 * @param array $doids
 * @param int   $uid
 * @return array ['paycount'=>[doid=>N], 'paid'=>[doid=>1]]
 */
function doing_article_payinfo($doids, $uid = 0): array {
	$doids = dintval($doids, true);
	$uid = intval($uid);
	$paycount = $refund = $paid = [];
	if(empty($doids)) {
		return ['paycount' => [], 'paid' => []];
	}
	$rows = DB::fetch_all('SELECT relatedid, operation, COUNT(*) AS cnt FROM %t WHERE operation IN(%n) AND relatedid IN(%n) GROUP BY relatedid, operation',
		['common_credit_log', ['BDO', 'RDO'], $doids]);
	foreach($rows as $row) {
		$doid = intval($row['relatedid']);
		if($row['operation'] == 'BDO') {
			$paycount[$doid] = (isset($paycount[$doid]) ? $paycount[$doid] : 0) + intval($row['cnt']);
		} else {
			$refund[$doid] = (isset($refund[$doid]) ? $refund[$doid] : 0) + intval($row['cnt']);
		}
	}
	foreach($paycount as $doid => $cnt) {
		$paycount[$doid] = max(0, $cnt - (isset($refund[$doid]) ? $refund[$doid] : 0));
	}
	unset($refund);
	if($uid) {
		$bdo = $rdo = [];
		$rows = DB::fetch_all('SELECT relatedid, operation, COUNT(*) AS cnt FROM %t WHERE uid=%d AND operation IN(%n) AND relatedid IN(%n) GROUP BY relatedid, operation',
			['common_credit_log', $uid, ['BDO', 'RDO'], $doids]);
		foreach($rows as $row) {
			$doid = intval($row['relatedid']);
			if($row['operation'] == 'BDO') {
				$bdo[$doid] = (isset($bdo[$doid]) ? $bdo[$doid] : 0) + intval($row['cnt']);
			} else {
				$rdo[$doid] = (isset($rdo[$doid]) ? $rdo[$doid] : 0) + intval($row['cnt']);
			}
		}
		foreach($bdo as $doid => $cnt) {
			if($cnt > (isset($rdo[$doid]) ? $rdo[$doid] : 0)) {
				$paid[$doid] = 1;
			}
		}
	}
	return ['paycount' => $paycount, 'paid' => $paid];
}

/**
 * 判断某用户是否关注了指定作者（用于「仅粉丝可阅」）
 *
 * 屏蔽（status=-1）不算关注；关系表无缓存接口，适合单条判断。
 */
function doing_article_isfan($uid, $authoruid): bool {
	$uid = intval($uid);
	$authoruid = intval($authoruid);
	if(!$uid || !$authoruid || $uid == $authoruid) {
		return false;
	}
	$follow = table_home_follow::t()->fetch_by_uid_followuid($uid, $authoruid);
	return !empty($follow) && intval($follow['status']) != -1;
}

/**
 * 判断长文正文是否对当前访问者可见
 *
 * @param array $meta      doing_article_meta() 的结果
 * @param array $doing     记录行，需包含 uid/status
 * @param int   $uid       访问者
 * @param bool  $paid      访问者是否已付费
 * @param bool  $canmanage 是否长文管理组
 * @param bool  $isfan     访问者是否已关注作者；null 表示未预先判定，函数内部再查
 */
function doing_article_canread($meta, $doing, $uid, $paid, $canmanage, $isfan = null): bool {
	$uid = intval($uid);
	$authoruid = intval(isset($doing['uid']) ? $doing['uid'] : 0);
	$status = intval(isset($doing['status']) ? $doing['status'] : 0);
	if($status != 0) {
		return $uid && ($uid == $authoruid || $canmanage);
	}
	$self = $uid && $uid == $authoruid;
	// 仅粉丝可阅：作者本人与管理组不受限，其余访问者必须先关注作者
	if(!empty($meta['fansonly']) && !$self && !$canmanage) {
		if(!$uid) {
			return false;
		}
		if($isfan !== null) {
			if(!$isfan) {
				return false;
			}
		} elseif(!doing_article_isfan($uid, $authoruid)) {
			return false;
		}
	}
	if(intval($meta['price']) <= 0) {
		return true;
	}
	if($self || $canmanage) {
		return true;
	}
	return !empty($paid);
}

/**
 * 把长文元数据合并进记录数组，供双端模板使用
 *
 * 未付费/非详情请求不会把正文放进返回数组；同时移除 fields 中的正文副本，
 * 避免模板或调试输出误带全文。
 *
 * @param array $dolist    已由 domessageformat 处理的记录
 * @param int   $uid
 * @param bool  $withbody  是否允许携带正文（仅详情页）
 */
function doing_article_attach(&$dolist, $uid = 0, $canmanage = null, $withbody = false): void {
	global $_G;
	if(empty($dolist) || !is_array($dolist)) {
		return;
	}
	$uid = intval($uid);
	if($canmanage === null) {
		$canmanage = doing_article_canmanage();
	}
	$config = doing_article_config();
	$metas = $authors = [];
	foreach($dolist as $dv) {
		$meta = doing_article_meta(isset($dv['fields']) ? $dv['fields'] : []);
		if($meta) {
			$doid = intval($dv['doid']);
			$metas[$doid] = $meta;
			$authors[$doid] = intval($dv['uid']);
		}
	}
	if(empty($metas)) {
		return;
	}
	// 「仅粉丝可阅」批量取关注关系，避免逐条记录查询；屏蔽（status=-1）不算关注
	$fans = [];
	if($uid) {
		$needauthors = [];
		foreach($metas as $doid => $meta) {
			if(!empty($meta['fansonly']) && $authors[$doid] && $authors[$doid] != $uid) {
				$needauthors[$authors[$doid]] = 1;
			}
		}
		if($needauthors) {
			foreach(table_home_follow::t()->fetch_all_by_uid_followuid($uid, array_keys($needauthors)) as $row) {
				if(intval($row['status']) != -1) {
					$fans[intval($row['followuid'])] = 1;
				}
			}
		}
	}
	$canfollow = ($uid && !empty($_G['setting']['followerstatus']) && !empty($_G['group']['allowfollow'])) ? 1 : 0;
	$payinfo = doing_article_payinfo(array_keys($metas), $uid);
	foreach($dolist as &$dv) {
		$doid = intval($dv['doid']);
		if(!isset($metas[$doid])) {
			continue;
		}
		$meta = $metas[$doid];
		$authoruid = $authors[$doid];
		$paid = !empty($payinfo['paid'][$doid]);
		$isfan = !empty($fans[$authoruid]);
		$needfan = (!empty($meta['fansonly']) && !$isfan && $uid != $authoruid && !$canmanage) ? 1 : 0;
		$canread = doing_article_canread($meta, $dv, $uid, $paid, $canmanage, $isfan);
		$out = [
			'enable' => 1,
			'title' => $meta['title'],
			'price' => $meta['price'],
			'fansonly' => $meta['fansonly'],
			'isfan' => $isfan ? 1 : 0,
			'needfan' => $needfan,
			'canfollow' => ($needfan && $canfollow) ? 1 : 0,
			'paycount' => isset($payinfo['paycount'][$doid]) ? intval($payinfo['paycount'][$doid]) : 0,
			'paid' => $paid ? 1 : 0,
			'canread' => $canread ? 1 : 0,
			'author' => ($uid && $uid == $authoruid) ? 1 : 0,
			// 未关注作者时先引导关注，避免先付费却仍看不到正文
			'canpay' => ($uid && $meta['price'] > 0 && !$paid && !$needfan && $uid != $authoruid && intval($dv['status']) == 0 && $config['payallow'] && $config['creditid']) ? 1 : 0,
			'paypaused' => ($meta['price'] > 0 && (!$config['payallow'] || !$config['creditid'])) ? 1 : 0,
			'creditname' => $config['creditname'],
			'creditunit' => $config['creditunit'],
			'updatetime' => $meta['updatetime'],
			'excerpt' => doing_article_excerpt($meta['body'], 150),
			'content' => '',
		];
		if($withbody && $canread) {
			$out['content'] = $meta['body'];
		}
		$dv['article'] = $out;
		if(isset($dv['fields']['article']['body'])) {
			unset($dv['fields']['article']['body']);
		}
	}
	unset($dv);
}

/**
 * 记录长文支付：事务内锁记录行，按积分日志幂等扣款
 *
 * @return array error 为空表示成功；失败时 error 为语言键
 */
function doing_article_pay($doid, $uid): array {
	global $_G;
	$config = doing_article_config();
	$uid = intval($uid);
	$doid = intval($doid);
	if(!$uid) {
		return ['error' => 'to_login', 'login' => 1];
	}
	if(!$config['allow'] || !$config['payallow']) {
		return ['error' => 'doing_article_pay_disabled'];
	}
	if(!$config['creditid']) {
		return ['error' => 'credits_transaction_disabled'];
	}
	if(!$doid) {
		return ['error' => 'doing_not_exists'];
	}
	if(!DB::begin_transaction()) {
		return ['error' => 'doing_article_pay_failed'];
	}
	$doing = DB::fetch_first('SELECT doid,uid,status,fields FROM %t WHERE doid=%d FOR UPDATE', ['home_doing', $doid]);
	if(empty($doing)) {
		DB::rollback();
		return ['error' => 'doing_not_exists'];
	}
	$fields = json_decode($doing['fields'] ?? '', true) ?: [];
	$meta = doing_article_meta($fields);
	if(empty($meta) || $meta['price'] <= 0) {
		DB::rollback();
		return ['error' => 'doing_article_not_paid'];
	}
	if(intval($doing['status']) != 0) {
		DB::rollback();
		return ['error' => 'doing_not_exists'];
	}
	if(intval($doing['uid']) == $uid) {
		DB::rollback();
		return ['error' => 'doing_article_pay_self'];
	}
	// 仅粉丝可阅：非粉丝付款也读不到正文，先引导关注再付费
	if(!empty($meta['fansonly']) && !doing_article_isfan($uid, intval($doing['uid']))) {
		DB::rollback();
		return ['error' => 'doing_article_fans_required'];
	}

	$payinfo = doing_article_payinfo([$doid], $uid);
	if(!empty($payinfo['paid'][$doid])) {
		DB::commit();
		return ['error' => '', 'paycount' => isset($payinfo['paycount'][$doid]) ? intval($payinfo['paycount'][$doid]) : 1, 'paid' => 1, 'already' => 1];
	}

	$price = intval($meta['price']);
	$creditid = intval($config['creditid']);
	$authoruid = intval($doing['uid']);
	$netincome = doing_article_netincome($price);

	// 按 uid 升序锁积分行，避免互相购买时交叉持锁
	$lockuids = [$uid, $authoruid];
	sort($lockuids);
	$balances = [];
	foreach($lockuids as $lockuid) {
		$row = DB::fetch_first('SELECT uid, extcredits'.$creditid.' AS balance FROM %t WHERE uid=%d FOR UPDATE', ['common_member_count', $lockuid]);
		if($row) {
			$balances[$lockuid] = intval($row['balance']);
		}
	}
	if(!isset($balances[$uid])) {
		DB::rollback();
		return ['error' => 'doing_article_pay_failed'];
	}
	if($balances[$uid] < $price) {
		DB::rollback();
		return ['error' => 'credits_balance_insufficient', 'title' => $config['creditname'], 'minbalance' => $price];
	}

	updatemembercount($uid, ['extcredits'.$creditid => -$price], 1, 'BDO', $doid, '', '', $netincome);
	if($netincome > 0 && $authoruid) {
		updatemembercount($authoruid, ['extcredits'.$creditid => $netincome], 1, 'SDO', $doid);
	}
	if(!DB::commit()) {
		DB::rollback();
		return ['error' => 'doing_article_pay_failed'];
	}
	$member = table_common_member_count::t()->fetch($uid, true);
	return [
		'error' => '',
		'paycount' => (isset($payinfo['paycount'][$doid]) ? intval($payinfo['paycount'][$doid]) : 0) + 1,
		'paid' => 1,
		'balance' => isset($member['extcredits'.$creditid]) ? intval($member['extcredits'.$creditid]) : ($balances[$uid] - $price),
	];
}

/**
 * 长文退款专用记账：直接增减积分并写入日志
 *
 * 退款可能一次影响大量买家，走 updatemembercount 会触发 creditsafe 频率限制，
 * 且积分下限策略会把负值抬回下限，这里直接对积分表增减并补写日志。
 */
function doing_article_credit_apply($uid, $creditid, $amount, $operation, $doid, $memo = 0) {
	$uid = intval($uid);
	$creditid = intval($creditid);
	$amount = intval($amount);
	if(!$uid || !$creditid || !$amount) {
		return;
	}
	require_once libfile('function/credit');
	table_common_member_count::t()->increase([$uid], ['extcredits'.$creditid => $amount]);
	credit_log([$uid], $operation, intval($doid), ['extcredits'.$creditid => $amount], '', $memo);
}

/**
 * 退回某条长文的全部有效支付（买家全额、作者扣回实收）
 *
 * @return int 实际退款的买家数
 */
function doing_article_refund($doid): int {
	global $_G;
	$doid = intval($doid);
	if(!$doid) {
		return 0;
	}
	if(!DB::begin_transaction()) {
		return 0;
	}
	$doing = DB::fetch_first('SELECT doid,uid,status,fields FROM %t WHERE doid=%d FOR UPDATE', ['home_doing', $doid]);
	if(empty($doing)) {
		DB::rollback();
		return 0;
	}
	$fields = json_decode($doing['fields'] ?? '', true) ?: [];
	$meta = doing_article_meta($fields);
	if(empty($meta) || $meta['price'] <= 0) {
		DB::rollback();
		return 0;
	}
	$authoruid = intval($doing['uid']);

	$logs = DB::fetch_all('SELECT * FROM %t WHERE operation=%s AND relatedid=%d ORDER BY logid ASC', ['common_credit_log', 'BDO', $doid]);
	if(empty($logs)) {
		DB::rollback();
		return 0;
	}
	$refunded = [];
	foreach(DB::fetch_all('SELECT uid, COUNT(*) AS cnt FROM %t WHERE operation=%s AND relatedid=%d GROUP BY uid', ['common_credit_log', 'RDO', $doid]) as $row) {
		$refunded[intval($row['uid'])] = intval($row['cnt']);
	}
	$bylog = [];
	foreach($logs as $log) {
		$bylog[intval($log['uid'])][] = $log;
	}

	$count = 0;
	foreach($bylog as $buyeruid => $list) {
		$already = isset($refunded[$buyeruid]) ? $refunded[$buyeruid] : 0;
		$unmatched = count($list) - $already;
		if($unmatched <= 0) {
			continue;
		}
		// 从最新一笔未退款的支付开始退
		$targets = array_slice($list, count($list) - $unmatched);
		foreach($targets as $log) {
			$creditid = 0;
			$amount = 0;
			for($i = 1; $i <= 8; $i++) {
				if(!empty($log['extcredits'.$i])) {
					$creditid = $i;
					$amount = abs(intval($log['extcredits'.$i]));
					break;
				}
			}
			if(!$creditid || !$amount) {
				continue;
			}
			$memo = DB::result_first('SELECT text FROM %t WHERE logid=%d', ['common_credit_log_field', intval($log['logid'])]);
			$netincome = intval($memo) > 0 ? intval($memo) : doing_article_netincome($amount);
			doing_article_credit_apply($buyeruid, $creditid, $amount, 'RDO', $doid, intval($log['logid']));
			if($netincome > 0 && $authoruid) {
				doing_article_credit_apply($authoruid, $creditid, -$netincome, 'SDO', $doid);
			}
			$count++;
		}
	}
	DB::commit();
	return $count;
}

/**
 * 删除记录前按配置退款；非长文/免费长文直接跳过
 */
function doing_article_refund_by_doids($doids): int {
	$config = doing_article_config();
	$doids = dintval($doids, true);
	if(empty($doids) || empty($config['refundonremove'])) {
		return 0;
	}
	$count = 0;
	foreach(DB::fetch_all('SELECT doid, fields FROM %t WHERE doid IN(%n)', ['home_doing', $doids]) as $doing) {
		$fields = json_decode($doing['fields'] ?? '', true) ?: [];
		$meta = doing_article_meta($fields);
		if($meta && $meta['price'] > 0) {
			$count += doing_article_refund($doing['doid']);
		}
	}
	return $count;
}

/**
 * 作者净收入（当前交易积分维度下的 SDO 合计，退款扣回为负数）
 */
function doing_article_income($doid): int {
	$creditid = doing_article_config()['creditid'];
	if(!$creditid) {
		return 0;
	}
	return intval(DB::result_first('SELECT SUM(extcredits'.$creditid.') FROM %t WHERE operation=%s AND relatedid=%d', ['common_credit_log', 'SDO', intval($doid)]));
}

/**
 * 当前有效付费用户列表（作者/管理组使用）
 */
function doing_article_payers($doid, $limit = 100): array {
	$doid = intval($doid);
	$limit = max(1, min(500, intval($limit)));
	if(!$doid) {
		return [];
	}
	$logs = DB::fetch_all('SELECT * FROM %t WHERE operation IN(%n) AND relatedid=%d ORDER BY logid ASC', ['common_credit_log', ['BDO', 'RDO'], $doid]);
	$bylog = $refunded = $paidlog = [];
	foreach($logs as $log) {
		$uid = intval($log['uid']);
		if($log['operation'] == 'RDO') {
			$refunded[$uid] = (isset($refunded[$uid]) ? $refunded[$uid] : 0) + 1;
		} else {
			$bylog[$uid][] = $log;
		}
	}
	$uids = [];
	foreach($bylog as $uid => $list) {
		$left = count($list) - (isset($refunded[$uid]) ? $refunded[$uid] : 0);
		if($left > 0) {
			$paidlog[$uid] = $list[count($list) - 1];
			$uids[] = $uid;
		}
	}
	if(empty($paidlog)) {
		return [];
	}
	$members = $uids ? table_common_member::t()->fetch_all($uids) : [];
	$payers = [];
	foreach($paidlog as $uid => $log) {
		$payers[] = [
			'uid' => $uid,
			'username' => isset($members[$uid]['username']) ? $members[$uid]['username'] : '',
			'dateline' => intval($log['dateline']),
		];
	}
	usort($payers, function($a, $b) {
		return $b['dateline'] - $a['dateline'];
	});
	return array_slice($payers, 0, $limit);
}
