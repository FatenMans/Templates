<?php

namespace Automad\UI\Controllers;

use Automad\UI\Response;

class MenuApiController {

	/** Path to JSON file */
	private static function file() {
		return AM_BASE_DIR . '/shared/api/menu.json';
	}

	/** Read JSON file */
	private static function readJSON() {
		$file = self::file();

		if (!file_exists($file)) {
			return [];
		}

		$json = file_get_contents($file);
		return json_decode($json, true) ?: [];
	}

	/** Write JSON file */
	private static function writeJSON($data) {
		$file = self::file();
		file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
	}

	/** ======================================
	 * GET → read menu.json
	 * ====================================== */
	public static function get() {
		$data = self::readJSON();

		$Response = new Response();
		$Response->setBuffer(json_encode([
			"success" => true,
			"menu" => $data
		], JSON_UNESCAPED_SLASHES));

		return $Response;
	}

	/** ======================================
	 * SAVE → replace full JSON
	 * ====================================== */
	public static function save() {
		$body = $_POST["menu"] ?? "[]";

		$data = json_decode($body, true);
		if (!is_array($data)) $data = [];

		self::writeJSON($data);

		$Response = new Response();
		$Response->setBuffer(json_encode([ "success" => true ]));

		return $Response;
	}

	/** ======================================
	 * CREATE CATEGORY
	 * ====================================== */
	public static function createCategory() {

		$menu = self::readJSON();

		$new = [
			"category" => $_POST["category"] ?? "",
			"image"    => $_POST["image"] ?? "",
			"items"    => json_decode($_POST["items"] ?? "[]", true)
		];

		$menu[] = $new;
		self::writeJSON($menu);

		$Response = new Response();
		$Response->setBuffer(json_encode([
			"success" => true,
			"category" => $new
		]));

		return $Response;
	}

	/** ======================================
	 * UPDATE CATEGORY
	 * ====================================== */
	public static function updateCategory() {

		$menu  = self::readJSON();
		$index = intval($_POST["index"]);

		if (!isset($menu[$index])) {
			return self::error("Category not found");
		}

		$menu[$index]["category"] = $_POST["category"] ?? $menu[$index]["category"];
		$menu[$index]["image"]    = $_POST["image"] ?? $menu[$index]["image"];
		$menu[$index]["items"]    = json_decode($_POST["items"] ?? "[]", true);

		self::writeJSON($menu);

		$Response = new Response();
		$Response->setBuffer(json_encode([ "success" => true ]));

		return $Response;
	}

	/** ======================================
	 * DELETE CATEGORY
	 * ====================================== */
	public static function deleteCategory() {

		$menu  = self::readJSON();
		$index = intval($_POST["index"]);

		if (!isset($menu[$index])) {
			return self::error("Category not found");
		}

		unset($menu[$index]);
		$menu = array_values($menu);

		self::writeJSON($menu);

		$Response = new Response();
		$Response->setBuffer(json_encode([ "success" => true ]));

		return $Response;
	}

	/** ======================================
	 * ADD ITEM
	 * ====================================== */
	public static function addItem() {

		$menu  = self::readJSON();
		$index = intval($_POST["index"]);

		if (!isset($menu[$index])) {
			return self::error("Category not found");
		}

		$item = [
			"title"       => $_POST["title"] ?? "",
			"description" => $_POST["description"] ?? "",
			"image"       => $_POST["image"] ?? "",
			"extra"       => $_POST["extra"] ?? "",
			"prices"      => [
				"option1" => $_POST["price1"] ?? "",
				"option2" => $_POST["price2"] ?? ""
			]
		];

		$menu[$index]["items"][] = $item;

		self::writeJSON($menu);

		$Response = new Response();
		$Response->setBuffer(json_encode([
			"success" => true,
			"item" => $item
		]));

		return $Response;
	}

	/** ======================================
	 * DELETE ITEM
	 * ====================================== */
	public static function deleteItem() {

		$menu      = self::readJSON();
		$cat 	    = intval($_POST["index"]);
		$itemIndex = intval($_POST["itemIndex"]);

		if (!isset($menu[$cat])) {
			return self::error("Category not found");
		}

		unset($menu[$cat]["items"][$itemIndex]);
		$menu[$cat]["items"] = array_values($menu[$cat]["items"]);

		self::writeJSON($menu);

		$Response = new Response();
		$Response->setBuffer(json_encode([ "success" => true ]));

		return $Response;
	}

	/** Helper: error response */
	private static function error($msg) {
		$Response = new Response();
		$Response->setBuffer(json_encode([
			"success" => false,
			"error"   => $msg
		]));
		return $Response;
	}
}
