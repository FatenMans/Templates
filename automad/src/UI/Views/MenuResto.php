<?php

namespace Automad\UI\Views;

use Automad\UI\Components\Modal\SelectImage;
use Automad\UI\Utils\Text;

defined('AUTOMAD') or die('Direct access not permitted!');

class MenuResto extends AbstractView {

	protected function body() {

		$fn = $this->fn;
		$confirmDelete = strip_tags(Text::get('confirm_delete'));

		$loadUrl = '?controller=MenuResto::data';
		$saveUrl = '?controller=MenuResto::save';

		$selectImageUrl = AM_BASE_INDEX . '/home';
		$languageConfigFile = AM_BASE_DIR . '/shared/menuLanguages.json';
		$languageDefinitions = [
			[
				'code' => 'fr',
				'label' => 'Français'
			],
			[
				'code' => 'en',
				'label' => 'English'
			]
		];

		if (is_readable($languageConfigFile)) {
			$content = file_get_contents($languageConfigFile);
			$decoded = json_decode($content, true);

			if (is_array($decoded)) {
				$filtered = [];

				foreach ($decoded as $entry) {
					if (isset($entry['code']) && isset($entry['label'])) {
						$filtered[] = [
							'code' => $entry['code'],
							'label' => $entry['label']
						];
					}
				}

				if ($filtered) {
					$languageDefinitions = $filtered;
				}
			}
		}

		$languageCodes = array_map(function ($language) {
			return $language['code'];
		}, $languageDefinitions);
		$languageCodesJson = json_encode($languageCodes);
		$languageConfigsJson = json_encode($languageDefinitions, JSON_UNESCAPED_UNICODE);
		$languageDefault = $languageCodes[0] ?? 'fr';
		$languageButtons = '';

		foreach ($languageDefinitions as $language) {
			$code = htmlspecialchars($language['code'], ENT_QUOTES, 'UTF-8');
			$label = htmlspecialchars($language['label'], ENT_QUOTES, 'UTF-8');
			$activeClass = ($language['code'] === $languageDefault) ? ' active' : '';
			$languageButtons .= '<button type="button" class="btn btn-outline-secondary' . $activeClass . '" data-lang="' . $code . '">' . $label . '</button>';
		}
				return <<<HTML

<!-- TITLE & SUBTITLE -->
<div class="container my-4">
	<h1 class="fw-bold">Menu Resto</h1>
	<p class="text-muted fs-5">Welcome to the restaurant menu manager.</p>

	<div class="row g-4 mt-3">

		<!-- LEFT COLUMN: CATEGORY LIST -->
		<div class="col-lg-4">
			<div class="card shadow-sm">
				<div class="card-header d-flex justify-content-between align-items-center">
					<strong>Menu categories</strong>
					<button id="am-menu-resto-add" class="btn btn-dark btn-sm">
						Add category
					</button>
				</div>
				<div class="card-body p-0">
					<div id="am-menu-resto-list" class="list-group">
						<div class="p-3 text-muted">Loading…</div>
					</div>
				</div>
			</div>
		</div>

		<!-- RIGHT COLUMN: CATEGORY EDITOR -->
		<div class="col-lg-8">
			<div class="card shadow-sm">
				<div class="card-header">
					<strong>Category editor</strong>
				</div>

				<form id="am-menu-resto-form" class="card-body">

				<div class="mb-3">
					<label class="form-label">Langue</label>
					<div id="am-menu-resto-lang-switch" class="btn-group w-100" role="group" aria-label="Choisir une langue">
						{$languageButtons}
					</div>
				</div>

				<div class="mb-3">
					<label class="form-label">Category name</label>
					<input class="form-control" type="text" data-field="category">
				</div>

				<div class="mb-3">
					<label class="form-label">Category image</label>

					<div class="d-flex align-items-center gap-2" data-am-select-image-field>
						<input 
							class="form-control" 
							type="text"
							data-field="image"
							data-am-select-image-target
							placeholder="Image URL"
							id="am-menu-resto-category-image-field"
						>
<!-- 
						<button 
							type="button" 
							class="btn btn-outline-secondary"
							data-am-select-image-open>
							<i class="bi bi-folder"></i>
						</button> -->

						<button 
							type="button" 
							class="btn btn-outline-primary"
							data-am-upload-image
							data-am-upload-target="#am-menu-resto-category-image-field">
							<i class="bi bi-upload"></i>
							{$fn(Text::get('menu_resto_upload_image'))}
						</button>

						<input 
							type="file"
							id="am-menu-resto-image-upload"
							accept="image/*"
							class="d-none"
						>
					</div>
				</div>


					<hr class="my-4">

					<h5 class="fw-bold mb-1">Items list</h5>
					<p class="text-muted small mb-3">Add all items inside this category.</p>

					<div id="am-menu-resto-items"></div>

					<button type="button" id="am-menu-resto-add-item" class="btn btn-link text-primary ps-0">
						+ Add item
					</button>

					<hr class="my-4">

					<div class="d-flex justify-content-between">
						<button type="button" id="am-menu-resto-cancel" class="btn btn-light">
							Cancel
						</button>

						<button type="submit" class="btn btn-dark">
							Save menu
						</button>
					</div>

				</form>
			</div>
		</div>

	</div>
</div>

<!-- TEMPLATE ITEM -->
<template id="am-menu-resto-item-template">
	<div class="card shadow-sm p-3 mb-3" data-item-card>

		<div class="row g-3">
			<div class="col-md-6">
				<label class="form-label">Title</label>
				<input class="form-control" type="text" data-item-field="title">
			</div>

			<div class="col-md-3">
				<label class="form-label">Price 1</label>
				<input class="form-control" type="text" data-item-field="price1">
			</div>

			<div class="col-md-3">
				<label class="form-label">Price 2</label>
				<input class="form-control" type="text" data-item-field="price2">
			</div>

			<div class="col-md-6">
				<label class="form-label">Description</label>
				<input class="form-control" type="text" data-item-field="description">
			</div>

			<div class="col-md-4">
				<label class="form-label">Extra</label>
				<input class="form-control" type="text" data-item-field="extra">
			</div>

			<div class="col-md-6">
				<label class="form-label">Image</label>
				<div class="d-flex align-items-center gap-2">
					<input 
						class="form-control" 
						type="text"
						data-item-field="image"
						placeholder="Image URL"
					>
					<button 
						type="button" 
						class="btn btn-outline-primary"
						data-am-upload-image>
						<i class="bi bi-upload"></i>
					</button>
				</div>
			</div>

			<div class="col-md-2 text-end">
				<button type="button" class="btn btn-danger mt-4" data-remove-item>
					Remove
				</button>
			</div>
		</div>
	</div>
</template>

<!-- AUTOMAD SELECT IMAGE MODAL -->
{$fn(SelectImage::render($selectImageUrl))}

<!-- STYLE -->
<style>
	.list-group-item.active {
		background: #f5f5f5 !important;
		border-left: 4px solid #000 !important;
		color: #000 !important;
	}
</style>


<script>
				(function() {
					var loadUrl = '$loadUrl';
					var saveUrl = '$saveUrl';
					var uploadUrl = '?controller=MenuResto::uploadImage';

					var list = document.getElementById('am-menu-resto-list');
					var addBtn = document.getElementById('am-menu-resto-add');
					var form = document.getElementById('am-menu-resto-form');
					var itemsContainer = document.getElementById('am-menu-resto-items');
					var addItemBtn = document.getElementById('am-menu-resto-add-item');
					var cancelBtn = document.getElementById('am-menu-resto-cancel');
					var template = document.getElementById('am-menu-resto-item-template');
					var uploadInput = document.getElementById('am-menu-resto-image-upload');
					var currentImageField = null;
					var currentUploadButton = null;

					var data = [];
					var currentIndex = null;

					var languageConfigs = {$languageConfigsJson};
					var languages = languageConfigs.map(function(lang) {
						return lang.code;
					});
					var DEFAULT_LANGUAGE = languages.length ? languages[0] : 'fr';
					var textFields = ['title', 'description', 'extra'];
					var currentLang = DEFAULT_LANGUAGE;
					var categoryInput = form.querySelector('[data-field="category"]');
					var categoryTranslations = createLangObject('');

					var langSwitcher = document.getElementById('am-menu-resto-lang-switch');
					var languageButtons = langSwitcher ? Array.prototype.slice.call(langSwitcher.querySelectorAll('[data-lang]')) : [];

					languageButtons.forEach(function(button) {
						button.addEventListener('click', function() {
							setLanguage(button.dataset.lang);
						});
					});

					function createLangObject(value) {
						var translations = {};
						languages.forEach(function(lang) {
							translations[lang] = '';
						});
						if (typeof value === 'object' && value !== null) {
							languages.forEach(function(lang) {
								translations[lang] = value[lang] || '';
							});
						} else {
							languages.forEach(function(lang) {
								translations[lang] = value || '';
							});
						}
						return translations;
					}

					function setLanguage(lang) {
						if (!lang || lang === currentLang || languages.indexOf(lang) === -1) {
							return;
						}
						storeCategoryLang(currentLang);
						storeAllCardsLang(currentLang);
						currentLang = lang;
						updateLanguageButtons();
						fillCategoryLang();
						fillAllCardsLang();
					}

					function updateLanguageButtons() {
						languageButtons.forEach(function(button) {
							button.classList.toggle('active', button.dataset.lang === currentLang);
						});
					}

					function storeCategoryLang(lang) {
						if (!categoryInput) {
							return;
						}
						categoryTranslations[lang] = categoryInput.value.trim();
					}

					function fillCategoryLang() {
						if (!categoryInput) {
							return;
						}
						categoryInput.value = categoryTranslations[currentLang] || '';
					}

					function storeCardLang(card, lang) {
						if (!card || !card.__langData) {
							return;
						}
						var langData = card.__langData;
						textFields.forEach(function(field) {
							var input = card.querySelector('[data-item-field="' + field + '"]');
							if (!input) {
								return;
							}
							langData[field][lang] = input.value.trim();
						});
					}

					function fillCardLang(card) {
						if (!card || !card.__langData) {
							return;
						}
						var langData = card.__langData;
						textFields.forEach(function(field) {
							var input = card.querySelector('[data-item-field="' + field + '"]');
							if (!input) {
								return;
							}
							input.value = langData[field][currentLang] || '';
						});
					}

					function storeAllCardsLang(lang) {
						itemsContainer.querySelectorAll('[data-item-card]').forEach(function(card) {
							storeCardLang(card, lang);
						});
					}

					function fillAllCardsLang() {
						itemsContainer.querySelectorAll('[data-item-card]').forEach(function(card) {
							fillCardLang(card);
						});
					}

					updateLanguageButtons();
					fillCategoryLang();

					function getSelectImage() {
						if (window.Automad && window.Automad.SelectImage && typeof window.Automad.SelectImage.preview === 'function') {
							return window.Automad.SelectImage;
						}
						return null;
					}

					function previewImageField(field, value) {
						if (!field) return;
						if (typeof value === 'string') field.value = value;
						var SelectImage = getSelectImage();
						if (SelectImage) SelectImage.preview(field);
					}

					var bindUploadButton = function(button) {
						if (!button || button.dataset.uploadBound === '1') {
							return;
						}

						button.dataset.uploadBound = '1';

						button.addEventListener('click', function(event) {
							event.preventDefault();
							event.stopPropagation();

							if (!uploadInput) {
								return;
							}

							var targetSelector = button.getAttribute('data-am-upload-target');

							if (targetSelector) {
								currentImageField = document.querySelector(targetSelector);
							}

							if (!currentImageField) {
								var card = button.closest('[data-item-card]');
								if (card) {
									currentImageField = card.querySelector('[data-item-field="image"]');
								}
							}

							if (!currentImageField) {
								currentImageField = document.querySelector('[data-field="image"]');
							}

							if (!currentImageField) {
								return;
							}

							currentUploadButton = button;
							uploadInput.value = '';
							uploadInput.click();
						});
					};

					document.querySelectorAll('[data-am-upload-image]').forEach(bindUploadButton);

					function addItem(item) {
						item = item || {};
						if (!template) return;

						var clone = document.importNode(template.content, true);
						var card = clone.querySelector('[data-item-card]');
						if (!card) return;

						var langData = {
							title: createLangObject(item.title || ''),
							description: createLangObject(item.description || ''),
							extra: createLangObject(item.extra || '')
						};
						card.__langData = langData;

						var price1Input = card.querySelector('[data-item-field="price1"]');
						var price2Input = card.querySelector('[data-item-field="price2"]');
						var imageInput = card.querySelector('[data-item-field="image"]');

						if (price1Input) price1Input.value = (item.prices && item.prices.option1) || '';
						if (price2Input) price2Input.value = (item.prices && item.prices.option2) || '';
						previewImageField(imageInput, item.image || '');

						clone.querySelector('[data-remove-item]').addEventListener('click', function(event) {
							if (confirm('{$fn($confirmDelete)}')) {
								event.target.closest('[data-item-card]').remove();
							}
						});

						clone.querySelectorAll('[data-am-upload-image]').forEach(function(button) {
							bindUploadButton(button);
						});

						fillCardLang(card);
						itemsContainer.appendChild(clone);
					}

					function clearForm() {
						form.reset();
						itemsContainer.innerHTML = '';
						currentIndex = null;
						categoryTranslations = createLangObject('');
						currentLang = DEFAULT_LANGUAGE;
						updateLanguageButtons();
						fillCategoryLang();
						renderList();
					}

					function getTranslation(value) {
						if (typeof value === 'object' && value !== null) {
							for (var i = 0; i < languages.length; i++) {
								var lang = languages[i];
								if (value[lang]) {
									return value[lang];
								}
							}
						}
						return value || '';
					}

					function fetchMenu() {
						fetch(loadUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' } })
							.then(function(res) { return res.json(); })
							.then(function(payload) {
								var buffer = payload.buffer;
								if (typeof buffer === 'string') {
									try { buffer = JSON.parse(buffer); } catch (e) { buffer = []; }
								}
								if (Array.isArray(buffer)) {
									data = buffer;
								} else if (Array.isArray(buffer.menu)) {
									data = buffer.menu;
								} else {
									data = [];
								}
								renderList();
							});
					}

					function renderList() {
						list.innerHTML = "";

						if (!data.length) {
							list.innerHTML = '<div class="p-3 text-muted">Empty</div>';
							return;
						}

						data.forEach(function(cat, index) {
							var item =
								'<div class="list-group-item">' +
									'<div class="row align-items-center">' +
										'<div class="col-8" data-index="' + index + '">' +
											'<strong>' + getTranslation(cat.category) + '</strong>' +
										'</div>' +
										'<div class="col-4 text-end">' +
											'<div class="btn-group btn-group-sm">' +
												'<button type="button" class="btn btn-outline-dark" data-edit="' + index + '">' +
													'<i class="am-u-icon-edit"></i>' +
												'</button>' +
												'<button type="button" class="btn btn-outline-danger" data-delete="' + index + '">' +
													'<i class="am-u-icon-trash-o"></i>' +
												'</button>' +
											'</div>' +
										'</div>' +
									'</div>' +
								'</div>';

							list.insertAdjacentHTML("beforeend", item);
						});
					}

					function editCategory(idx) {
						currentIndex = idx;
						var cat = data[idx] || {};
						categoryTranslations = createLangObject(cat.category || '');
						currentLang = DEFAULT_LANGUAGE;
						updateLanguageButtons();
						fillCategoryLang();
						previewImageField(form.querySelector('[data-field="image"]'), cat.image || '');
						itemsContainer.innerHTML = '';
						(cat.items || []).forEach(function(item) {
							addItem(item);
						});
						renderList();
					}

					function save() {
						storeCategoryLang(currentLang);
						storeAllCardsLang(currentLang);

						var image = form.querySelector('[data-field="image"]').value.trim();
						var payload = {
							category: Object.assign({}, categoryTranslations),
							image: image,
							items: []
						};

						itemsContainer.querySelectorAll('[data-item-card]').forEach(function(card) {
							var langData = card.__langData || {
								title: createLangObject(''),
								description: createLangObject(''),
								extra: createLangObject('')
							};
							var entry = {
								title: Object.assign({}, langData.title),
								description: Object.assign({}, langData.description),
								extra: Object.assign({}, langData.extra),
								prices: {
									option1: '',
									option2: ''
								}
							};
							var price1Input = card.querySelector('[data-item-field="price1"]');
							var price2Input = card.querySelector('[data-item-field="price2"]');
							if (price1Input) entry.prices.option1 = price1Input.value.trim();
							if (price2Input) entry.prices.option2 = price2Input.value.trim();

							var imageInput = card.querySelector('[data-item-field="image"]');
							if (imageInput && imageInput.value.trim().length) {
								entry.image = imageInput.value.trim();
							}

							payload.items.push(entry);
						});

						if (currentIndex === null) {
							data.push(payload);
						} else {
							data[currentIndex] = payload;
						}

						fetch(saveUrl, {
							method: 'POST',
							headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
							body: 'menu=' + encodeURIComponent(JSON.stringify(data))
						})
						.then(function(res) { return res.json(); })
						.then(function() {
							fetchMenu();
							clearForm();
						});
					}

					list.addEventListener('click', function(event) {
						var edit = event.target.closest('[data-edit]');
						var del = event.target.closest('[data-delete]');

						if (edit) {
							var idx = parseInt(edit.getAttribute('data-edit'), 10);
							editCategory(idx);
						}
						if (del) {
							if (confirm('{$fn($confirmDelete)}')) {
								var idx = parseInt(del.getAttribute('data-delete'), 10);
								data.splice(idx, 1);
								fetch(saveUrl, {
									method: 'POST',
									headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
									body: 'menu=' + encodeURIComponent(JSON.stringify(data))
								}).then(function() {
									fetchMenu();
									clearForm();
								});
							}
						}
					});

					addBtn.addEventListener('click', function() {
						clearForm();
						var categoryField = form.querySelector('[data-field="category"]');
						if (categoryField) categoryField.focus();
					});

					addItemBtn.addEventListener('click', function() {
						addItem({});
					});

					cancelBtn.addEventListener('click', function() {
						clearForm();
					});

					form.addEventListener('submit', function(event) {
						event.preventDefault();
						save();
					});

					var uploadErrorText = "{$fn(Text::get('menu_resto_upload_error'))}";

					if (uploadInput) {
						var resetUploadState = function() {
							currentImageField = null;
							currentUploadButton = null;
						};

						uploadInput.addEventListener('change', function() {
							var file = uploadInput.files[0];

							if (!file || !currentImageField) {
								return;
							}

							uploadInput.value = '';

							var formData = new FormData();
							formData.append('file', file);

							if (currentUploadButton) {
								currentUploadButton.disabled = true;
							}

							fetch(uploadUrl, {
								method: 'POST',
								body: formData
							})
							.then(function(res) { return res.json(); })
							.then(function(payload) {
								if (currentUploadButton) {
									currentUploadButton.disabled = false;
								}

								if (payload.error) {
									if (window.Automad && window.Automad.Notify) {
										window.Automad.Notify.error(payload.error);
									} else {
										alert(payload.error);
									}

									resetUploadState();

									return;
								}

								if (payload.buffer) {
									currentImageField.value = payload.buffer;
									previewImageField(currentImageField, payload.buffer);
								}

								if (payload.success && window.Automad && window.Automad.Notify) {
									window.Automad.Notify.success(payload.success);
								}

								resetUploadState();
							})
							.catch(function() {
								if (currentUploadButton) {
									currentUploadButton.disabled = false;
								}

								if (window.Automad && window.Automad.Notify) {
									window.Automad.Notify.error(uploadErrorText);
								} else {
									alert(uploadErrorText);
								}

								resetUploadState();
							});
						});
					}

					fetchMenu();
				})();
			</script>


HTML;
	}

	protected function title() {
		return 'Menu Resto — Automad';
	}
}
