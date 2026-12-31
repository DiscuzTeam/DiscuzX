<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

include_once libfile('class/member');

if(empty($_G['setting']['darkroom'])) {
	showmessage('undefined_action');
}

$navtitle = lang('template', 'darkroom');
$metadescription = lang('template', 'darkroom_desc');

$limit = intval($_G['tpp']) ? intval($_G['tpp']) : 20;
$username = getgpc('username');
$username = is_string($username) ? trim(strip_tags($username)) : '';
$usernamehtml = dhtmlspecialchars($username);

$actionclassmap = [4 => 'banspeak', 5 => 'banvisit'];

$formatcrime = function($crime, $user) use ($actionclassmap) {
	$uid = intval($crime['uid']);
	$actionid = intval($crime['action']);
	$dateline = intval($crime['dateline']);
	$groupexpiry = intval($user['groupexpiry']);
	// The moderator panel stores the reason already escaped, the admin panel stores it as typed
	$reason = htmlspecialchars_decode((string)$crime['reason'], ENT_QUOTES);
	$actionname = isset(crime_action_ctl::$actions[$actionid]) ? lang('forum/template', crime_action_ctl::$actions[$actionid]) : lang('forum/template', 'crime_action');
	$datelintext = dhtmlspecialchars(html_entity_decode(strip_tags(dgmdate($dateline, 'u')), ENT_QUOTES, 'UTF-8'));

	$item = [
		'uid' => $uid,
		'cid' => intval($crime['cid']),
		'domid' => 'darkroomuid_'.$uid,
		'profileurl' => 'home.php?mod=space&uid='.$uid,
		'username' => $user['username'],
		'action' => $actionname,
		'actionclass' => isset($actionclassmap[$actionid]) ? $actionclassmap[$actionid] : 'other',
		'dateline' => $datelintext,
		'datetimetext' => dgmdate($dateline, 'dt'),
		'datetimeiso' => dgmdate($dateline, 'Y-m-d\TH:i:s'),
		'reason' => $reason === '' ? lang('template', 'darkroom_reason_empty') : cutstr($reason, 120),
		'avatar' => avatar($uid, 'middle', 1),
		'groupexpiry' => $groupexpiry ? dgmdate($groupexpiry, 'dt') : lang('forum/misc', 'never_expired'),
		'remaintext' => '',
		'expired' => 0,
	];
	if($groupexpiry) {
		$remain = $groupexpiry - TIMESTAMP;
		if($remain > 0) {
			$item['remaintext'] = lang('template', 'darkroom_remain', ['days' => intval(ceil($remain / 86400))]);
		} else {
			$item['remaintext'] = lang('template', 'darkroom_expired');
			$item['expired'] = 1;
		}
	}

	return $item;
};

$crimelist = [];
$hasmore = 0;
$next = 0;

if($username !== '') {
	$user = table_common_member::t()->fetch_by_username($username, 1);
	if($user && in_array(intval($user['groupid']), [4, 5], true)) {
		$crimes = table_common_member_crime::t()->fetch_all_by_uid_action($user['uid'], [4, 5]);
		$crimes = array_slice(array_reverse($crimes), 0, 100);
		foreach($crimes as $crime) {
			$item = $formatcrime($crime, $user);
			$item['domid'] = 'darkroomcid_'.$item['cid'];
			$crimelist[] = $item;
		}
	}
} else {
	$cid = max(0, intval(getgpc('cid')));
	$cursor = $cid;
	$next = $cid;
	$seen = [];
	$need = $limit;
	$guard = 0;
	while($need > 0 && $guard < 5) {
		$guard++;
		$rows = table_common_member_crime::t()->fetch_uid_cursor_by_cid($cursor, [4, 5], $need, [4, 5]);
		if(!$rows) {
			$hasmore = 0;
			break;
		}
		$cursor = intval($rows[count($rows) - 1]['cid']);
		$next = $cursor;
		$hasmore = count($rows) >= $need ? 1 : 0;
		$cids = $uids = [];
		foreach($rows as $row) {
			$cids[] = intval($row['cid']);
			if(!isset($seen[intval($row['uid'])])) {
				$uids[] = intval($row['uid']);
			}
		}
		$crimes = table_common_member_crime::t()->fetch_all($cids);
		$members = table_common_member::t()->fetch_all($uids);
		foreach($rows as $row) {
			$uid = intval($row['uid']);
			$cidrow = intval($row['cid']);
			if(isset($seen[$uid]) || empty($crimes[$cidrow]) || empty($members[$uid])) {
				continue;
			}
			if(!in_array(intval($members[$uid]['groupid']), [4, 5], true)) {
				continue;
			}
			$seen[$uid] = 1;
			$crimelist[] = $formatcrime($crimes[$cidrow], $members[$uid]);
		}
		if(!$hasmore) {
			break;
		}
		$need = $limit - count($crimelist);
	}
	if(!$crimelist) {
		$hasmore = 0;
	}
}

if(getgpc('ajaxdata') === 'json') {
	showmessage('ok', '', ['list' => array_values($crimelist), 'hasmore' => $hasmore, 'next' => $next]);
}

// Plain text above for the JSON client, escaped here for the template
foreach($crimelist as &$crime) {
	$crime['username'] = dhtmlspecialchars($crime['username']);
	$crime['reason'] = dhtmlspecialchars($crime['reason']);
}
unset($crime);

$cid = $next;

include_once template('misc/darkroom');
exit;
