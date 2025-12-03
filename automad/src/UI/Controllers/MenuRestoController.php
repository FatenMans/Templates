<?php
/*
 *                    ....
 *                  .:   ''.
 *                  ::::     ':..
 *                  ::.         ''..
 *       .:'.. ..':.:::'    . :.   ''.
 *      :.   ''     ''     '. :::..
 *      ::::.        ..':.. .''':::::  .
 *      :::::::..    '..::::  :. ::::  :
 *      ::'':::::::.    ':::.'':.::::  :
 *      :..   ''::::::....':     ''::  :
 *      :::::.    ':::::   :     .. '' .
 *   .''::::::::... ':::.''   ..''  :.''
 *   :..:::'':::::  :::::...:''        :..:
 *   ::::::. '::::  ::::::::  ..::        .
 *   ::::::::.::::  ::::::::  :'':.::   .''
 *   ::: '::::::::.' '':::::  :.' '':  :
 *   :::   :::::::::..' ::::  ::...'   .
 *   :::  .::::::::::   ::::  ::::  .:'
 *    '::'  '':::::::   ::::  : ::  :
 *              '::::   ::::  :''  .:
 *               ::::   ::::    ..''
 *               :::: ..:::: .:''
 *                 ''''  '''''
 *
 *
 * AUTOMAD
 *
 * Copyright (c) 2025 by the Automad team
 * https://automad.org
 *
 * Licensed under the MIT license.
 * https://automad.org/license
 */

namespace Automad\UI\Controllers;

use Automad\Core\FileSystem;
use Automad\Core\Request;
use Automad\UI\Response;
use Automad\UI\Utils\Text;

defined('AUTOMAD') or die('Direct access not permitted!');

class MenuRestoController {
	public static function data() {
		$Response = new Response();
		$file = AM_BASE_DIR . AM_DIR_SHARED . '/dataMenu.json';

		if (!is_readable($file)) {
			$Response->setError(Text::get('error_not_found'));
			return $Response;
		}

		$contents = @file_get_contents($file);

		if ($contents === false) {
			$Response->setError(Text::get('error_read'));
			return $Response;
		}

		$json = json_decode($contents, true);

		if (!is_array($json)) {
			$Response->setError(Text::get('error_load'));
			return $Response;
		}

		$Response->setBuffer(json_encode($json, JSON_UNESCAPED_SLASHES));

		return $Response;
	}

	public static function save() {
		$Response = new Response();
		$file = AM_BASE_DIR . AM_DIR_SHARED . '/dataMenu.json';
		$payload = Request::post('menu');

		if (!$payload) {
			$Response->setError(Text::get('error_save'));
			return $Response;
		}

		$data = json_decode($payload, true);

		if (!is_array($data)) {
			$Response->setError(Text::get('error_save'));
			return $Response;
		}

		if (!is_dir(dirname($file))) {
			FileSystem::makeDir(dirname($file));
		}

		$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

		if ($json === false) {
			$Response->setError(Text::get('error_save'));
			return $Response;
		}

		if (FileSystem::write($file, $json)) {
			$Response->setSuccess(Text::get('success_saved'));
		} else {
			$Response->setError(Text::get('error_permission') . ' ' . $file);
		}

		return $Response;
	}

	public static function uploadImage() {
		$Response = new Response();

		if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
			$Response->setError(Text::get('menu_resto_upload_error'));

			return $Response;
		}

		$file = $_FILES['file'];

		if (!is_uploaded_file($file['tmp_name'])) {
			$Response->setError(Text::get('menu_resto_upload_error'));

			return $Response;
		}

		$extension = FileSystem::getImageExtensionFromMimeType($file['tmp_name']);

		if (!$extension) {
			$Response->setError(Text::get('menu_resto_upload_invalid_type'));

			return $Response;
		}

		$directory = AM_BASE_DIR . AM_DIR_SHARED . '/images';

		FileSystem::makeDir($directory);

		$filename = uniqid('menu-resto-', true) . $extension;
		$target = $directory . '/' . $filename;

		if (!move_uploaded_file($file['tmp_name'], $target)) {
			$Response->setError(Text::get('menu_resto_upload_error'));

			return $Response;
		}

		@chmod($target, AM_PERM_FILE);

		$url = rtrim(AM_DIR_SHARED, '/') . '/images/' . $filename;

		$Response->setBuffer($url);
		$Response->setSuccess(Text::get('menu_resto_upload_success'));

		return $Response;
	}
}
