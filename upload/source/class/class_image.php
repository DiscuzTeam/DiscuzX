<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}


class image {

	var $source = '';
	var $target = '';
	var $imginfo = [];
	var $imagecreatefromfunc = '';
	var $imagefunc = '';
	var $tmpfile = '';
	var $libmethod = 0;
	var $param = [];
	var $errorcode = 0;

	var $extension = [];

	function __construct() {
		global $_G;


		$this->extension['gd'] = extension_loaded('gd');
		$this->extension['imagick'] = extension_loaded('imagick');

		$this->param = [
			'imagelib' => $_G['setting']['imagelib'],
			'imageimpath' => $_G['setting']['imageimpath'] ?? '',
			'thumbquality' => $_G['setting']['thumbquality'],
			'watermarkstatus' => dunserialize($_G['setting']['watermarkstatus']),
			'watermarkminwidth' => dunserialize($_G['setting']['watermarkminwidth']),
			'watermarkminheight' => dunserialize($_G['setting']['watermarkminheight']),
			'watermarktype' => $_G['setting']['watermarktype'],
			'watermarktext' => $_G['setting']['watermarktext'],
			'watermarktrans' => dunserialize($_G['setting']['watermarktrans']),
			'watermarkquality' => dunserialize($_G['setting']['watermarkquality']),
		];
	}


	function Thumb($source, $target, $thumbwidth, $thumbheight, $thumbtype = 1, $nosuffix = 0) {
		$return = $this->init('thumb', $source, $target, $nosuffix);
		if($return <= 0) {
			return $this->returncode($return);
		}

		if($this->imginfo['animated']) {
			return $this->returncode(0);
		}
		$this->param['thumbwidth'] = intval($thumbwidth);
		if(!$thumbheight || $thumbheight > $this->imginfo['height']) {
			$thumbheight = $thumbwidth > $this->imginfo['width'] ? $this->imginfo['height'] : $this->imginfo['height'] * ($thumbwidth / $this->imginfo['width']);
		}
		$this->param['thumbheight'] = intval($thumbheight);
		if(!$this->param['thumbheight']) {
			return $this->returncode(0);
		}
		$this->param['thumbtype'] = $thumbtype;
		if($thumbwidth < 100 && $thumbheight < 100) {
			$this->param['thumbquality'] = 100;
		}

		$return = !$this->libmethod ? $this->Thumb_GD() : $this->Thumb_IM();
		$return = !$nosuffix ? $return : 0;

		return $this->sleep($return);
	}

	function Cropper($source, $target, $dstwidth, $dstheight, $srcx = 0, $srcy = 0, $srcwidth = 0, $srcheight = 0) {

		$return = $this->init('thumb', $source, $target, 1);
		if($return <= 0) {
			return $this->returncode($return);
		}
		if($dstwidth < 0 || $dstheight < 0) {
			return $this->returncode(false);
		}
		$this->param['dstwidth'] = intval($dstwidth);
		$this->param['dstheight'] = intval($dstheight);
		$this->param['srcx'] = intval($srcx);
		$this->param['srcy'] = intval($srcy);
		$this->param['srcwidth'] = intval($srcwidth ? $srcwidth : $dstwidth);
		$this->param['srcheight'] = intval($srcheight ? $srcheight : $dstheight);

		$return = !$this->libmethod ? $this->Cropper_GD() : $this->Cropper_IM();
	}

	function Watermark($source, $target = '', $type = 'forum') {
		$return = $this->init('watermask', $source, $target);
		if($return <= 0) {
			return $this->returncode($return);
		}

		if(!$this->param['watermarkstatus'][$type] || ($this->param['watermarkminwidth'][$type] && $this->imginfo['width'] <= $this->param['watermarkminwidth'][$type] && $this->param['watermarkminheight'][$type] && $this->imginfo['height'] <= $this->param['watermarkminheight'][$type])) {
			return $this->returncode(0);
		}
		$extension = $this->param['watermarktype'][$type] == 'png' ? 'png' : 'gif';
		if(file_exists(DISCUZ_DATA.'./watermark.'.$extension)) {
			$this->param['watermarkfile'][$type] = DISCUZ_DATA.'./watermark.'.$extension;
		} else {
			$this->param['watermarkfile'][$type] = './static/image/common/watermark.'.$extension;
		}
		if(!is_readable($this->param['watermarkfile'][$type]) || ($this->param['watermarktype'][$type] == 'text' && (!file_exists($this->param['watermarktext']['fontpath'][$type]) || !is_file($this->param['watermarktext']['fontpath'][$type])))) {
			return $this->returncode(-3);
		}

		$return = !$this->libmethod ? $this->Watermark_GD($type) : $this->Watermark_IM($type);

		return $this->sleep($return);
	}

	function error() {
		return $this->errorcode;
	}

	function init($method, $source, $target, $nosuffix = 0) {
		global $_G;

		$this->errorcode = 0;
		if(empty($source)) {
			return -2;
		}
		$this->imginfo['size'] = @filesize($source);
		$parse = parse_url($source);
		if(isset($parse['host'])) {
			if(empty($target)) {
				return -2;
			}
			$data = dfsockopen($source);
			$this->tmpfile = $source = tempnam($_G['setting']['attachdir'].'./temp/', 'tmpimg_');
			$oss = null;
			$oss_config = getglobal('setting/oss');
			if(!$data && $source !== FALSE && $_G['setting']['ftp']['on'] == 2) { //如果读取不了文件内容，并且是第三方云存储,那么对方可能设置了防盗链，直接下载文件内容再试一把。
				$oss_config['oss_key'] = authcode($oss_config['oss_key'], 'DECODE', md5(getglobal('config/security/authkey')));
				$oss = oss::loadOSS($oss_config);
				$object = str_starts_with($parse['path'], '/') ? substr($parse['path'], 1) : $parse['path'];

				$oss->downFile($source, $object);
				if(file_exists($source)) {
					$data = 1;
				}
			}
			if(!$data || $source === FALSE) {
				return -2;
			}
			empty($oss) && file_put_contents($source, $data);
		}
		if($method == 'thumb') {
			$target = empty($target) ? (!$nosuffix ? getimgthumbname($source) : $source) : $_G['setting']['attachdir'].'./'.$target;
		} elseif($method == 'watermask') {
			$target = empty($target) ? $source : $_G['setting']['attachdir'].'./'.$target;
		}
		$targetpath = dirname($target);
		dmkdir($targetpath);

		clearstatcache();
		if(!is_readable($source) || !is_writable($targetpath)) {
			return -2;
		}

		$this->imginfo['size'] = (int)@filesize($source);

		$imginfo = @getimagesize($source);
		if($imginfo === FALSE) {
			return -1;
		}

		$this->source = $source;
		$this->target = $target;
		$this->imginfo['width'] = $imginfo[0];
		$this->imginfo['height'] = $imginfo[1];
		$this->imginfo['mime'] = $imginfo['mime'];
		$this->imginfo['orientation'] = $this->detectOrientation($source);
		if($this->imginfo['orientation'] >= 5 && $this->imginfo['orientation'] <= 8) {
			[$this->imginfo['width'], $this->imginfo['height']] = [$this->imginfo['height'], $this->imginfo['width']];
		}
		$this->libmethod = $this->param['imagelib'];
		if(!$this->param['imagelib'] && $this->extension['gd']) {
			$this->libmethod = 0;
		} elseif($this->param['imagelib'] && $this->extension['imagick']) {
			$this->libmethod = 1;
		} else {
			return -4;
		}

		if(!$this->libmethod) {
			switch($this->imginfo['mime']) {
				case 'image/jpeg':
					$this->imagecreatefromfunc = function_exists('imagecreatefromjpeg') ? 'imagecreatefromjpeg' : '';
					$this->imagefunc = function_exists('imagejpeg') ? 'imagejpeg' : '';
					break;
				case 'image/gif':
					$this->imagecreatefromfunc = function_exists('imagecreatefromgif') ? 'imagecreatefromgif' : '';
					$this->imagefunc = function_exists('imagegif') ? 'imagegif' : '';
					break;
				case 'image/png':
					$this->imagecreatefromfunc = function_exists('imagecreatefrompng') ? 'imagecreatefrompng' : '';
					$this->imagefunc = function_exists('imagepng') ? 'imagepng' : '';
					break;
				case 'image/webp':
					$this->imagecreatefromfunc = function_exists('imagecreatefromwebp') ? 'imagecreatefromwebp' : '';
					$this->imagefunc = function_exists('imagewebp') ? 'imagewebp' : '';
					break;
			}
		} else {
			$this->imagecreatefromfunc = $this->imagefunc = TRUE;
		}

		if(!$this->libmethod && $this->imginfo['mime'] == 'image/gif') {
			if(!$this->imagecreatefromfunc) {
				return -4;
			}
			if(!($fp = @fopen($source, 'rb'))) {
				return -2;
			}
			$content = $this->imginfo['size'] > 0 ? fread($fp, $this->imginfo['size']) : '';
			fclose($fp);
			$this->imginfo['animated'] = !str_contains($content, 'NETSCAPE2.0') ? 0 : 1;
		} elseif(!$this->libmethod && $this->imginfo['mime'] == 'image/webp') {
			if(!$this->imagecreatefromfunc) {
				return -4;
			}
			if(!($fp = @fopen($source, 'rb'))) {
				return -2;
			}
			$content = fread($fp, 40);
			fclose($fp);
			if(stripos($content, 'WEBPVP8X') !== FALSE && stripos($content, 'ANIM') !== FALSE) {
				$this->imginfo['animated'] = 1;
			} else {
				$this->imginfo['animated'] = 0;
			}
		} else {
			$this->imginfo['animated'] = 0;
		}

		return $this->imagecreatefromfunc ? 1 : -4;
	}

	function sleep($return) {
		if($this->tmpfile) {
			@unlink($this->tmpfile);
		}
		$this->imginfo['size'] = @filesize($this->target);
		return $this->returncode($return);
	}

	function returncode($return) {
		if($return > 0 && file_exists($this->target)) {
			return true;
		} else {
			if($this->tmpfile) {
				@unlink($this->tmpfile);
			}
			$this->errorcode = $return;
			return false;
		}
	}

	function sizevalue($method) {
		$x = $y = $w = $h = 0;
		if($method > 0) {
			$imgwidth = $this->imginfo['width'];
			$imgheight = $this->imginfo['height'];
			$thumbwidth = max(1, $this->param['thumbwidth']);
			$thumbheight = max(1, $this->param['thumbheight']);
			if($imgwidth * $thumbheight > $imgheight * $thumbwidth) {
				$h = $imgheight;
				$w = max(1, min($imgwidth, (int)round($h * $thumbwidth / $thumbheight)));
				$x = (int)floor(($imgwidth - $w) / 2);
			} else {
				$w = $imgwidth;
				$h = max(1, min($imgheight, (int)round($w * $thumbheight / $thumbwidth)));
				$y = (int)floor(($imgheight - $h) / 2);
			}
		} else {
			$x_ratio = $this->param['thumbwidth'] / $this->imginfo['width'];
			$y_ratio = $this->param['thumbheight'] / $this->imginfo['height'];
			if(($x_ratio * $this->imginfo['height']) < $this->param['thumbheight']) {
				$h = (int)ceil($x_ratio * $this->imginfo['height']);
				$w = (int)$this->param['thumbwidth'];
			} else {
				$w = (int)ceil($y_ratio * $this->imginfo['width']);
				$h = (int)$this->param['thumbheight'];
			}
		}
		return [$x, $y, $w, $h];
	}

	function loadsource() {
		$imagecreatefromfunc = &$this->imagecreatefromfunc;
		$im = @$imagecreatefromfunc($this->source);
		if(!$im) {
			if(!function_exists('imagecreatefromstring')) {
				return -4;
			}
			$fp = @fopen($this->source, 'rb');
			$contents = @fread($fp, filesize($this->source));
			fclose($fp);
			$im = @imagecreatefromstring($contents);
			if(!$im) {
				return -1;
			}
		}
		$im = $this->fixOrientation($im);
		return $im ? $im : -1;
	}

	function detectOrientation($source) {
		if(!isset($this->imginfo['mime']) || $this->imginfo['mime'] != 'image/jpeg' || !function_exists('exif_read_data')) {
			return 1;
		}
		$exif = @exif_read_data($source, 'IFD0');
		$orientation = !empty($exif['Orientation']) ? intval($exif['Orientation']) : 1;
		return $orientation >= 1 && $orientation <= 8 ? $orientation : 1;
	}

	function fixOrientation($im) {
		$orientation = !empty($this->imginfo['orientation']) ? intval($this->imginfo['orientation']) : 1;
		if($orientation <= 1 || $orientation > 8 || !function_exists('imagerotate')) {
			return $im;
		}
		switch($orientation) {
			case 2:
				if(function_exists('imageflip')) {
					imageflip($im, IMG_FLIP_HORIZONTAL);
				}
				break;
			case 3:
				$rotated = @imagerotate($im, 180, 0);
				if($rotated) {
					imagedestroy($im);
					$im = $rotated;
				}
				break;
			case 4:
				if(function_exists('imageflip')) {
					imageflip($im, IMG_FLIP_VERTICAL);
				}
				break;
			case 5:
				$rotated = @imagerotate($im, 270, 0);
				if($rotated) {
					imagedestroy($im);
					$im = $rotated;
					if(function_exists('imageflip')) {
						imageflip($im, IMG_FLIP_HORIZONTAL);
					}
				}
				break;
			case 6:
				$rotated = @imagerotate($im, 270, 0);
				if($rotated) {
					imagedestroy($im);
					$im = $rotated;
				}
				break;
			case 7:
				$rotated = @imagerotate($im, 90, 0);
				if($rotated) {
					imagedestroy($im);
					$im = $rotated;
					if(function_exists('imageflip')) {
						imageflip($im, IMG_FLIP_HORIZONTAL);
					}
				}
				break;
			case 8:
				$rotated = @imagerotate($im, 90, 0);
				if($rotated) {
					imagedestroy($im);
					$im = $rotated;
				}
				break;
		}
		return $im;
	}

	function resampleImage($dst_photo, $src_photo, $srcx, $srcy, $srcwidth, $srcheight, $dstwidth, $dstheight) {
		$dstwidth = intval($dstwidth);
		$dstheight = intval($dstheight);
		$srcwidth = intval($srcwidth);
		$srcheight = intval($srcheight);
		if($dstwidth <= 0 || $dstheight <= 0 || $srcwidth <= 0 || $srcheight <= 0) {
			return false;
		}
		if($srcwidth > $dstwidth * 2 || $srcheight > $dstheight * 2) {
			$midwidth = $dstwidth * 2;
			$midheight = $dstheight * 2;
			$mid_photo = imagecreatetruecolor($midwidth, $midheight);
			if($mid_photo) {
				if($this->imginfo['mime'] == 'image/png') {
					imagealphablending($mid_photo, false);
					imagesavealpha($mid_photo, true);
				}
				imagecopyresampled($mid_photo, $src_photo, 0, 0, $srcx, $srcy, $midwidth, $midheight, $srcwidth, $srcheight);
				imagecopyresampled($dst_photo, $mid_photo, 0, 0, 0, 0, $dstwidth, $dstheight, $midwidth, $midheight);
				imagedestroy($mid_photo);
				return true;
			}
		}
		return imagecopyresampled($dst_photo, $src_photo, 0, 0, $srcx, $srcy, $dstwidth, $dstheight, $srcwidth, $srcheight);
	}

	function Thumb_GD() {
		if(!function_exists('imagecreatetruecolor') || !function_exists('imagecopyresampled') || !function_exists('imagejpeg') || !function_exists('imagecopymerge')) {
			return -4;
		}

		$imagefunc = &$this->imagefunc;
		$attach_photo = $this->loadsource();
		if($attach_photo < 0) {
			return $attach_photo;
		}
		if($this->imginfo['mime'] == 'image/gif') {
			$copy_photo = imagecreatetruecolor($this->imginfo['width'], $this->imginfo['height']);
			imagecopy($copy_photo, $attach_photo, 0, 0, 0, 0, $this->imginfo['width'], $this->imginfo['height']);
			imagedestroy($attach_photo);
			$attach_photo = $copy_photo;
		}

		$thumb_photo = null;
		switch($this->param['thumbtype']) {
			case 'fixnone':
			case 1:
				if($this->imginfo['width'] >= $this->param['thumbwidth'] || $this->imginfo['height'] >= $this->param['thumbheight']) {
					$thumb = [];
					[, , $thumb['width'], $thumb['height']] = $this->sizevalue(0);
					$cx = $this->imginfo['width'];
					$cy = $this->imginfo['height'];
					$thumb_photo = imagecreatetruecolor($thumb['width'], $thumb['height']);
					if($this->imginfo['mime'] == 'image/png') {
						imagealphablending($thumb_photo, false);
						imagesavealpha($thumb_photo, true);
					}
					$this->resampleImage($thumb_photo, $attach_photo, 0, 0, $cx, $cy, $thumb['width'], $thumb['height']);
				}
				break;
			case 'fixwr':
			case 2:
				if(!($this->imginfo['width'] <= $this->param['thumbwidth'] || $this->imginfo['height'] <= $this->param['thumbheight'])) {
					[$startx, $starty, $cutw, $cuth] = $this->sizevalue(1);
					$thumb_photo = imagecreatetruecolor($this->param['thumbwidth'], $this->param['thumbheight']);
					if($this->imginfo['mime'] == 'image/png') {
						imagealphablending($thumb_photo, false);
						imagesavealpha($thumb_photo, true);
					}
					$this->resampleImage($thumb_photo, $attach_photo, $startx, $starty, $cutw, $cuth, $this->param['thumbwidth'], $this->param['thumbheight']);
				} else {
					$thumb_photo = imagecreatetruecolor($this->param['thumbwidth'], $this->param['thumbheight']);
					if($this->imginfo['mime'] == 'image/png') {
						imagealphablending($thumb_photo, false);
						imagesavealpha($thumb_photo, true);
					}
					$bgcolor = imagecolorallocate($thumb_photo, 255, 255, 255);
					imagefill($thumb_photo, 0, 0, $bgcolor);
					$startx = (int)round(($this->param['thumbwidth'] - $this->imginfo['width']) / 2);
					$starty = (int)round(($this->param['thumbheight'] - $this->imginfo['height']) / 2);
					imagecopymerge($thumb_photo, $attach_photo, $startx, $starty, 0, 0, $this->imginfo['width'], $this->imginfo['height'], 100);
				}
				break;
		}
		clearstatcache();
		if($thumb_photo) {
			if($this->imginfo['mime'] == 'image/jpeg') {
				@$imagefunc($thumb_photo, $this->target, $this->param['thumbquality']);
			} else {
				@$imagefunc($thumb_photo, $this->target);
			}
			imagedestroy($thumb_photo);
			imagedestroy($attach_photo);
			return 1;
		} else {
			imagedestroy($attach_photo);
			return 0;
		}
	}

	function Thumb_IM() {
		if($this->imginfo['mime'] == 'image/gif') {
			return 1;
		}
		switch($this->param['thumbtype']) {
			case 'fixnone':
			case 1:
				if($this->imginfo['width'] >= $this->param['thumbwidth'] || $this->imginfo['height'] >= $this->param['thumbheight']) {
					$im = new Imagick();
					$im->readImage(realpath($this->source));
					$this->autoOrientImagick($im);
					$im->setImageCompressionQuality($this->param['thumbquality']);
					$im->thumbnailImage($this->param['thumbwidth'], $this->param['thumbheight'], true);
					if(!$im->writeImage($this->target)) {
						$im->destroy();
						return -3;
					}
					$im->destroy();
				}
				break;
			case 'fixwr':
			case 2:
				if(!($this->imginfo['width'] <= $this->param['thumbwidth'] || $this->imginfo['height'] <= $this->param['thumbheight'])) {
					[$startx, $starty, $cutw, $cuth] = $this->sizevalue(1);
					$im = new Imagick();
					$im->readImage(realpath($this->source));
					$this->autoOrientImagick($im);
					$im->setImageCompressionQuality($this->param['thumbquality']);
					$im->cropImage($cutw, $cuth, $startx, $starty);
					if(!$im->writeImage($this->target)) {
						$im->destroy();
						return -3;
					}

					$im->readImage(realpath($this->target));
					$im->setImageCompressionQuality($this->param['thumbquality']);
					$im->thumbnailImage($this->param['thumbwidth'], $this->param['thumbheight']);
					$im->resizeImage($this->param['thumbwidth'], $this->param['thumbheight'], Imagick::FILTER_LANCZOS, 1, true);
					$im->setGravity(Imagick::GRAVITY_CENTER);
					$im->extentImage($this->param['thumbwidth'], $this->param['thumbheight'], 0, 0);

					if(!$im->writeImage($this->target)) {
						$im->destroy();
						return -3;
					}
					$im->destroy();
				} else {
					$im = new Imagick();
					$im->newImage($this->param['thumbwidth'], $this->param['thumbheight'], new ImagickPixel('white'));
					$src = new Imagick();
					$src->readImage(realpath($this->source));
					$this->autoOrientImagick($src);
					$startx = (int)round(($this->param['thumbwidth'] - $this->imginfo['width']) / 2);
					$starty = (int)round(($this->param['thumbheight'] - $this->imginfo['height']) / 2);
					$im->compositeImage($src, Imagick::COMPOSITE_OVER, $startx, $starty);
					$im->setImageCompressionQuality($this->param['thumbquality']);
					if(!$im->writeImage($this->target)) {
						$src->destroy();
						$im->destroy();
						return -3;
					}
					$src->destroy();
					$im->destroy();
				}
				break;
		}
		return 1;
	}

	function autoOrientImagick($im) {
		if(!empty($this->imginfo['orientation']) && $this->imginfo['orientation'] > 1 && method_exists($im, 'autoOrient')) {
			$im->autoOrient();
		}
	}

	function Cropper_GD() {
		$image = $this->loadsource();
		if($image < 0) {
			return $image;
		}
		$newimage = imagecreatetruecolor($this->param['dstwidth'], $this->param['dstheight']);
		imagecopyresampled($newimage, $image, 0, 0, $this->param['srcx'], $this->param['srcy'], $this->param['dstwidth'], $this->param['dstheight'], $this->param['srcwidth'], $this->param['srcheight']);
		imagejpeg($newimage, $this->target, 100);
		imagedestroy($newimage);
		imagedestroy($image);
		return true;
	}

	function Cropper_IM() {
		$im = new Imagick();
		$im->readImage(realpath($this->source));
		$this->autoOrientImagick($im);
		$im->cropImage($this->param['srcwidth'], $this->param['srcheight'], $this->param['srcx'], $this->param['srcy']);
		$im->thumbnailImage($this->param['dstwidth'], $this->param['dstheight']);

		$result = $im->writeImage($this->target);
		$im->destroy();
		if(!$result) {
			return -3;
		}
	}

	function Watermark_GD($type = 'forum') {
		if(!function_exists('imagecreatetruecolor')) {
			return -4;
		}

		$imagefunc = &$this->imagefunc;

		if($this->param['watermarktype'][$type] != 'text') {
			if(!function_exists('imagecopy') || !function_exists('imagecreatefrompng') || !function_exists('imagecreatefromgif') || !function_exists('imagealphablending') || !function_exists('imagecopymerge')) {
				return -4;
			}
			$watermarkinfo = @getimagesize($this->param['watermarkfile'][$type]);
			if($watermarkinfo === FALSE) {
				return -3;
			}
			$watermark_logo = $this->param['watermarktype'][$type] == 'png' ? @imagecreatefrompng($this->param['watermarkfile'][$type]) : @imagecreatefromgif($this->param['watermarkfile'][$type]);
			if(!$watermark_logo) {
				return 0;
			}
			[$logo_w, $logo_h] = $watermarkinfo;
		} else {
			if(!function_exists('imagettfbbox') || !function_exists('imagettftext') || !function_exists('imagecolorallocate')) {
				return -4;
			}
			if(!class_exists('Chinese')) {
				include libfile('class/chinese');
			}

			$watermarktextcvt = pack('H*', $this->param['watermarktext']['text'][$type]);
			$box = imagettfbbox(floatval($this->param['watermarktext']['size'][$type]), floatval($this->param['watermarktext']['angle'][$type]), $this->param['watermarktext']['fontpath'][$type], $watermarktextcvt);
			$logo_h = max($box[1], $box[3]) - min($box[5], $box[7]);
			$logo_w = max($box[2], $box[4]) - min($box[0], $box[6]);
			$ax = min($box[0], $box[6]) * -1;
			$ay = min($box[5], $box[7]) * -1;
		}
		$wmwidth = $this->imginfo['width'] - $logo_w;
		$wmheight = $this->imginfo['height'] - $logo_h;

		if($wmwidth > 10 && $wmheight > 10 && !$this->imginfo['animated']) {
			switch($this->param['watermarkstatus'][$type]) {
				case 1:
					$x = 5;
					$y = 5;
					break;
				case 2:
					$x = ($this->imginfo['width'] - $logo_w) / 2;
					$y = 5;
					break;
				case 3:
					$x = $this->imginfo['width'] - $logo_w - 5;
					$y = 5;
					break;
				case 4:
					$x = 5;
					$y = ($this->imginfo['height'] - $logo_h) / 2;
					break;
				case 5:
					$x = ($this->imginfo['width'] - $logo_w) / 2;
					$y = ($this->imginfo['height'] - $logo_h) / 2;
					break;
				case 6:
					$x = $this->imginfo['width'] - $logo_w;
					$y = ($this->imginfo['height'] - $logo_h) / 2;
					break;
				case 7:
					$x = 5;
					$y = $this->imginfo['height'] - $logo_h - 5;
					break;
				case 8:
					$x = ($this->imginfo['width'] - $logo_w) / 2;
					$y = $this->imginfo['height'] - $logo_h - 5;
					break;
				case 9:
					$x = $this->imginfo['width'] - $logo_w - 5;
					$y = $this->imginfo['height'] - $logo_h - 5;
					break;
			}
			$x = round($x);
			$y = round($y);
			if($this->imginfo['mime'] != 'image/png') {
				$color_photo = imagecreatetruecolor($this->imginfo['width'], $this->imginfo['height']);
			}
			$dst_photo = $this->loadsource();
			if($dst_photo < 0) {
				return $dst_photo;
			}
			imagealphablending($dst_photo, true);
			imagesavealpha($dst_photo, true);
			if($this->imginfo['mime'] != 'image/png') {
				imagecopy($color_photo, $dst_photo, 0, 0, 0, 0, $this->imginfo['width'], $this->imginfo['height']);
				$dst_photo = $color_photo;
			}
			if($this->param['watermarktype'][$type] == 'png') {
				imagecopy($dst_photo, $watermark_logo, $x, $y, 0, 0, $logo_w, $logo_h);
			} elseif($this->param['watermarktype'][$type] == 'text') {
				if(($this->param['watermarktext']['shadowx'][$type] || $this->param['watermarktext']['shadowy'][$type]) && $this->param['watermarktext']['shadowcolor'][$type]) {
					$shadowcolorrgb = explode(',', $this->param['watermarktext']['shadowcolor'][$type]);
					$shadowcolor = imagecolorallocate($dst_photo, intval($shadowcolorrgb[0]), intval($shadowcolorrgb[1]), intval($shadowcolorrgb[2]));
					imagettftext($dst_photo, floatval($this->param['watermarktext']['size'][$type]), $this->param['watermarktext']['angle'][$type], $x + $ax + $this->param['watermarktext']['shadowx'][$type], $y + $ay + $this->param['watermarktext']['shadowy'][$type], $shadowcolor, $this->param['watermarktext']['fontpath'][$type], $watermarktextcvt);
				}

				$colorrgb = explode(',', $this->param['watermarktext']['color'][$type]);
				$color = imagecolorallocate($dst_photo, intval($colorrgb[0]), intval($colorrgb[1]), intval($colorrgb[2]));
				imagettftext($dst_photo, floatval($this->param['watermarktext']['size'][$type]), $this->param['watermarktext']['angle'][$type], $x + $ax, $y + $ay, $color, $this->param['watermarktext']['fontpath'][$type], $watermarktextcvt);
			} else {
				imagealphablending($watermark_logo, true);
				imagecopymerge($dst_photo, $watermark_logo, $x, $y, 0, 0, $logo_w, $logo_h, $this->param['watermarktrans'][$type]);
			}

			clearstatcache();
			if($this->imginfo['mime'] == 'image/jpeg') {
				@$imagefunc($dst_photo, $this->target, $this->param['watermarkquality'][$type]);
			} else {
				@$imagefunc($dst_photo, $this->target);
			}
		}
		return 1;
	}

	function Watermark_IM($type = 'forum') {
		switch($this->param['watermarkstatus'][$type]) {
			case 1:
				$gravity = Imagick::GRAVITY_NORTHWEST;
				break;
			case 2:
				$gravity = Imagick::GRAVITY_NORTH;
				break;
			case 3:
				$gravity = Imagick::GRAVITY_NORTHEAST;
				break;
			case 4:
				$gravity = Imagick::GRAVITY_WEST;
				break;
			case 5:
				$gravity = Imagick::GRAVITY_CENTER;
				break;
			case 6:
				$gravity = Imagick::GRAVITY_EAST;
				break;
			case 7:
				$gravity = Imagick::GRAVITY_SOUTHWEST;
				break;
			case 8:
				$gravity = Imagick::GRAVITY_SOUTH;
				break;
			case 9:
				$gravity = Imagick::GRAVITY_SOUTHEAST;
				break;
		}

		if($this->param['watermarktype'][$type] != 'text') {
			$watermark = new Imagick(realpath($this->param['watermarkfile'][$type]));
			$opacity = 1.0;
			if($this->param['watermarktype'][$type] != 'png' && $this->param['watermarktrans'][$type] != '100') {
				$opacity = $this->param['watermarktrans'][$type] / 100;
			}
			if($this->imginfo['mime'] == 'image/gif') {
				$watermark->destroy();
				return 0;
			}

			$canvas = new Imagick(realpath($this->source));
			$this->autoOrientImagick($canvas);
			$canvas->setImageCompressionQuality($this->param['watermarkquality'][$type]);

			$wmW = $watermark->getImageWidth();
			$wmH = $watermark->getImageHeight();
			$tempWm = new Imagick();
			$tempWm->newImage($wmW, $wmH, new ImagickPixel('transparent'));
			if($opacity < 1.0) {
				$watermark->setImageAlphaChannel(Imagick::ALPHACHANNEL_ACTIVATE);
				$watermark->evaluateImage(Imagick::EVALUATE_MULTIPLY, $opacity, Imagick::CHANNEL_ALPHA);
			}
			$tempWm->compositeImage($watermark, Imagick::COMPOSITE_OVER, 0, 0);

			$dw = new ImagickDraw();
			$dw->setGravity($gravity);
			$dw->composite($tempWm->getImageCompose(), 0, 0, 0, 0, $tempWm);
			$canvas->drawImage($dw);

			$result = $canvas->writeImage($this->target);

			$dw->destroy();
			$tempWm->destroy();
			$watermark->destroy();
			$canvas->destroy();

			if(!$result) {
				return -3;
			}
		} else {
			$txtRaw = pack('H*', $this->param['watermarktext']['text'][$type]);
			$angle = -$this->param['watermarktext']['angle'][$type];

			$tx = (int)$this->param['watermarktext']['translatex'][$type];
			$ty = (int)$this->param['watermarktext']['translatey'][$type];
			$skX = (float)$this->param['watermarktext']['skewx'][$type];
			$skY = (float)$this->param['watermarktext']['skewy'][$type];

			$opacity = 1.0;
			if($this->param['watermarktrans'][$type] != '100') {
				$opacity = $this->param['watermarktrans'][$type] / 100;
			}

			$shadowColor = $this->normalizeColor($this->param['watermarktext']['shadowcolor'][$type] ?? '', '#000000');
			$fontColorInput = trim((string)($this->param['watermarktext']['fontcolor'][$type] ?? ''));
			if($fontColorInput === '') {
				$fontColorInput = $this->param['watermarktext']['color'][$type] ?? '';
			}
			$fontColor = $this->normalizeColor($fontColorInput, '#ffffff');

			$canvas = new Imagick(realpath($this->source));
			$this->autoOrientImagick($canvas);
			$srcW = $canvas->getImageWidth();
			$srcH = $canvas->getImageHeight();
			$canvas->setImageCompressionQuality($this->param['watermarkquality'][$type]);

			$textLayer = new Imagick();
			$textLayer->newImage($srcW, $srcH, new ImagickPixel('transparent'));
			$fontSize = $this->param['watermarktext']['size'][$type];

			if(($this->param['watermarktext']['shadowx'][$type] || $this->param['watermarktext']['shadowy'][$type]) && !empty($this->param['watermarktext']['shadowcolor'][$type])) {
				$dwShadow = new ImagickDraw();
				$dwShadow->setFont($this->param['watermarktext']['fontpath'][$type]);
				$dwShadow->setFontSize($fontSize);
				$dwShadow->setFillColor($shadowColor);
				$dwShadow->setGravity($gravity);
				if($tx || $ty) $dwShadow->translate($tx, $ty);
				if($skX) $dwShadow->skewX($skX);
				if($skY) $dwShadow->skewY($skY);
				$sx = $this->param['watermarktext']['shadowx'][$type];
				$sy = $this->param['watermarktext']['shadowy'][$type];
				$dwShadow->annotation($sx, $sy, $txtRaw);
				$textLayer->drawImage($dwShadow);
				$dwShadow->destroy();
			}

			$dw = new ImagickDraw();
			$dw->setFont($this->param['watermarktext']['fontpath'][$type]);
			$dw->setFontSize($fontSize);
			$dw->setFillColor($fontColor);
			$dw->setGravity($gravity);
			if($tx || $ty) $dw->translate($tx, $ty);
			if($skX) $dw->skewX($skX);
			if($skY) $dw->skewY($skY);
			if($angle != 0) $dw->rotate($angle);
			$dw->annotation(0, 0, $txtRaw);
			$textLayer->drawImage($dw);
			$dw->destroy();

			if($opacity < 1.0) {
				$textLayer->setImageAlphaChannel(Imagick::ALPHACHANNEL_ACTIVATE);
				$textLayer->evaluateImage(Imagick::EVALUATE_MULTIPLY, $opacity, Imagick::CHANNEL_ALPHA);
			}

			$canvas->compositeImage($textLayer, Imagick::COMPOSITE_OVER, 0, 0);
			$textLayer->destroy();

			$result = $canvas->writeImage($this->target);
			$canvas->destroy();

			if(!$result) {
				return -3;
			}
		}
		return 1;
	}

	function normalizeColor($color, $default = '#ffffff') {
		$color = trim((string)$color);
		if($color === '') {
			return $default;
		}
		if(preg_match('/^\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}$/', $color)) {
			[$r, $g, $b] = array_map('intval', explode(',', $color));
			return 'rgb('.max(0, min(255, $r)).','.max(0, min(255, $g)).','.max(0, min(255, $b)).')';
		}
		if(preg_match('/^(#[0-9a-fA-F]{3,8}|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\)|rgba\(\s*[\d.,\s]+\)|[a-zA-Z]{3,20})$/', $color)) {
			return $color;
		}
		return $default;
	}

	function Transform($source) {
		if(!extension_loaded('imagick')) {
			return 0;
		}
		$im = new Imagick(realpath($source));
		$im->setImageFormat('jpg');
		if(!$im->writeImage($source)) {
			$im->destroy();
			return -3;
		}
		$im->destroy();
		return 1;
	}

	function IM_filter($str) {
		return escapeshellarg(str_replace(' ', '', $str));
	}

}
