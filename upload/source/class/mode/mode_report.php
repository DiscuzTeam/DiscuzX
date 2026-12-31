<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

/**
 * 模式引擎统一结果对象
 *
 * 约定：
 * - code 为稳定的机器可读标识，界面层按 code 映射语言包
 * - message 为开发者可读的英文说明，不直接展示给终端用户
 * - context 携带定位信息（字段、资源 key、文件路径等）
 */
class mode_report {

	const PASS = 'pass';
	const WARN = 'warn';
	const FAIL = 'fail';
	const SKIP = 'skip';

	public $data = null;
	public $errors = [];
	public $warnings = [];
	public $notices = [];
	public $items = [];

	public function error($code, $message = '', $context = []) {
		$this->errors[] = ['code' => $code, 'message' => $message, 'context' => $context];
		return $this;
	}

	public function warning($code, $message = '', $context = []) {
		$this->warnings[] = ['code' => $code, 'message' => $message, 'context' => $context];
		return $this;
	}

	public function notice($code, $message = '', $context = []) {
		$this->notices[] = ['code' => $code, 'message' => $message, 'context' => $context];
		return $this;
	}

	public function item($id, $status, $message = '', $context = []) {
		$this->items[] = [
			'id' => $id,
			'status' => $status,
			'message' => $message,
			'context' => $context,
		];
		return $this;
	}

	public function pass($id, $message = '', $context = []) {
		return $this->item($id, self::PASS, $message, $context);
	}

	public function fail($id, $message = '', $context = []) {
		return $this->item($id, self::FAIL, $message, $context);
	}

	public function skip($id, $message = '', $context = []) {
		return $this->item($id, self::SKIP, $message, $context);
	}

	public function merge(mode_report $report) {
		$this->errors = array_merge($this->errors, $report->errors);
		$this->warnings = array_merge($this->warnings, $report->warnings);
		$this->notices = array_merge($this->notices, $report->notices);
		$this->items = array_merge($this->items, $report->items);
		if($report->data !== null) {
			$this->data = $report->data;
		}
		return $this;
	}

	public function ok() {
		return empty($this->errors);
	}

	public function has_warnings() {
		return !empty($this->warnings);
	}

	public function status() {
		if($this->errors) {
			return self::FAIL;
		}
		return $this->warnings ? self::WARN : self::PASS;
	}

	public function count($level = 'error') {
		switch($level) {
			case 'error':
				return count($this->errors);
			case 'warning':
				return count($this->warnings);
			case 'notice':
				return count($this->notices);
			case 'item':
				return count($this->items);
		}
		return 0;
	}

	public function codes($level = 'error') {
		$list = [];
		$source = $level == 'warning' ? $this->warnings : ($level == 'notice' ? $this->notices : $this->errors);
		foreach($source as $row) {
			$list[] = $row['code'];
		}
		return $list;
	}

	public function to_array() {
		return [
			'ok' => $this->ok(),
			'status' => $this->status(),
			'errors' => $this->errors,
			'warnings' => $this->warnings,
			'notices' => $this->notices,
			'items' => $this->items,
			'data' => $this->data,
		];
	}
}
