<?php

namespace Automad\UI\Views;

use Automad\UI\Components\Modal\SelectImage;
use Automad\UI\Utils\Text;

defined('AUTOMAD') or die('Direct access not permitted!');

class MenuResto extends AbstractView {

	protected function body() {

		$fn = $this->fn;

		// URLs des contrôleurs qui existent déjà
		$loadUrl = '?controller=MenuResto::data';
		$saveUrl = '?controller=MenuResto::save';

		$selectImageUrl = AM_BASE_INDEX . '/home';

		return <<<HTML
			<div class="uk-margin-top">
				<h1>{$fn(Text::get('menu_resto_title'))}</h1>
				<p class="uk-text-large">{$fn(Text::get('menu_resto_description'))}</p>
			</div>

			<div class="uk-grid uk-grid-medium uk-margin-top" uk-grid>
				<!-- Colonne gauche : liste des catégories -->
				<div class="uk-width-1-3">
					<div class="uk-card uk-card-default">
						<div class="uk-card-header uk-flex uk-flex-between uk-flex-middle">
							<strong>{$fn(Text::get('menu_resto_categories'))}</strong>
							<button id="am-menu-resto-add" class="uk-button uk-button-primary uk-button-small">
								{$fn(Text::get('menu_resto_add_category'))}
							</button>
						</div>
						<div class="uk-card-body">
							<div id="am-menu-resto-list" class="am-menu-resto-list">
								<div class="uk-text-meta">{$fn(Text::get('menu_resto_loading'))}</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Colonne droite : formulaire d'édition -->
				<div class="uk-width-2-3">
					<div class="uk-card uk-card-default">
						<div class="uk-card-header">
							<strong>{$fn(Text::get('menu_resto_editor_title'))}</strong>
						</div>
						<form id="am-menu-resto-form" class="uk-card-body uk-form-stacked">
							<div class="uk-grid uk-grid-small" uk-grid>
								<div class="uk-width-2-3">
									<label class="uk-form-label">{$fn(Text::get('menu_resto_label_category'))}</label>
									<input class="uk-input" type="text" data-field="category">
								</div>
								<div class="uk-width-1-3">
									<label class="uk-form-label">{$fn(Text::get('menu_resto_label_image'))}</label>
									<div class="uk-flex uk-flex-middle">
										<div class="uk-flex-1" data-am-select-image-field>
											<div class="am-menu-resto-image-panel uk-flex uk-flex-middle uk-flex-between">
												<figure class="am-menu-resto-icon">
													<i class="uk-icon-camera"></i>
												</figure>
												<input 
													class="uk-input am-menu-resto-image-input uk-width-expand" 
													type="text"
													data-field="image"
													data-am-select-image-target
													placeholder="{$fn(Text::get('menu_resto_link_image'))}"
												>
											</div>
											<button 
												class="uk-button uk-button-default uk-margin-top"
												type="button"
												data-am-select-image-open
											>
												<i class="uk-icon-folder-open-o"></i>
											</button>
										</div>
									</div>
								</div>
							</div>

							<div class="uk-margin-top">
								<h4 class="uk-margin-remove-bottom">{$fn(Text::get('menu_resto_items_title'))}</h4>
								<p class="uk-text-meta uk-margin-small-top uk-margin-remove-bottom">
									{$fn(Text::get('menu_resto_items_hint'))}
								</p>
							</div>

							<div id="am-menu-resto-items" class="am-menu-resto-items uk-margin-top"></div>

							<button type="button" id="am-menu-resto-add-item" class="uk-link uk-text-primary uk-margin-small-top">
								{$fn(Text::get('menu_resto_add_item'))}
							</button>

							<hr class="uk-margin-medium-top">
							<div class="uk-flex uk-flex-between">
								<button type="button" id="am-menu-resto-cancel" class="uk-button uk-button-default">
									{$fn(Text::get('menu_resto_cancel'))}
								</button>
								<button type="submit" class="uk-button uk-button-primary">
									{$fn(Text::get('menu_resto_save'))}
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			<!-- Template d'un item -->
			<template id="am-menu-resto-item-template">
				<div class="am-menu-resto-item-card uk-card uk-card-default uk-card-small uk-card-body uk-margin-small-bottom" data-item-card>
					<div class="uk-grid uk-grid-small" uk-grid>
						<div class="uk-width-1-2">
							<label class="uk-form-label">{$fn(Text::get('menu_resto_item_title'))}</label>
							<input class="uk-input" type="text" data-item-field="title">
						</div>
						<div class="uk-width-1-3">
							<label class="uk-form-label">{$fn(Text::get('menu_resto_item_price1'))}</label>
							<input class="uk-input" type="text" data-item-field="price1">
						</div>
						<div class="uk-width-1-3">
							<label class="uk-form-label">{$fn(Text::get('menu_resto_item_price2'))}</label>
							<input class="uk-input" type="text" data-item-field="price2">
						</div>
					</div>
					<div class="uk-grid uk-grid-small uk-margin-small-top" uk-grid>
						<div class="uk-width-1-2">
							<label class="uk-form-label">{$fn(Text::get('menu_resto_item_description'))}</label>
							<input class="uk-input" type="text" data-item-field="description">
						</div>
						<div class="uk-width-1-2">
							<label class="uk-form-label">{$fn(Text::get('menu_resto_item_extra'))}</label>
							<input class="uk-input" type="text" data-item-field="extra">
						</div>
					</div>
					<div class="uk-grid uk-grid-small am-menu-resto-image-row" uk-grid>
						<div class="uk-width-expand" data-am-select-image-field>
							<div class="am-menu-resto-image-panel uk-flex uk-flex-middle">
								<figure class="am-menu-resto-icon">
									<i class="uk-icon-camera"></i>
								</figure>
								<input 
									class="uk-input am-menu-resto-image-input uk-width-expand" 
									type="text"
									data-item-field="image"
									data-am-select-image-target
									placeholder="{$fn(Text::get('menu_resto_link_image'))}"
								>
							</div>
						</div>
						<div class="uk-width-auto">
							<button 
								class="uk-button uk-button-default uk-width-1-1" 
								type="button"
								data-am-select-image-open
							>
								<i class="uk-icon-folder-open-o"></i>
							</button>
						</div>
						<div class="uk-width-auto">
							<button type="button" class="uk-button uk-button-danger uk-button-small" data-remove-item>
								{$fn(Text::get('menu_resto_remove_item'))}
							</button>
						</div>
					</div>
				</div>
			</template>

			{$fn(SelectImage::render($selectImageUrl))}

			<style>
				.am-menu-resto-image-panel {
					padding: 0.4rem 0.75rem;
					background: #fff;
					border: 1px solid #e5e5e5;
					border-radius: 0.35rem;
					box-shadow: inset 0 -1px 0 #f0f0f0;
				}
				.am-menu-resto-image-input {
					border: none !important;
					background: transparent !important;
					box-shadow: none !important;
				}
				.am-menu-resto-icon {
					width: 2.4rem;
					height: 2.4rem;
					border-radius: 50%;
					border: 1px solid #d9d9d9;
					display: flex;
					justify-content: center;
					align-items: center;
					color: #999;
					margin-right: 0.5rem;
				}
				.am-menu-resto-list {
					max-height: 360px;
					overflow-y: auto;
				}
				.am-menu-resto-list-row {
					display: flex;
					justify-content: space-between;
					align-items: center;
					padding: 0.45rem 0.2rem;
					border-bottom: 1px solid #f0f0f0;
				}
				.am-menu-resto-list-row-active {
					background: #f8f8f8;
				}
				.am-menu-resto-list-label {
					font-size: 0.95rem;
					font-weight: 500;
				}
				.am-menu-resto-list-actions button {
					margin-left: 0.25rem;
				}
			</style>

			<script>
				(function() {
					var loadUrl = '$loadUrl';
					var saveUrl = '$saveUrl';

					var list = document.getElementById('am-menu-resto-list');
					var addBtn = document.getElementById('am-menu-resto-add');
					var form = document.getElementById('am-menu-resto-form');
					var itemsContainer = document.getElementById('am-menu-resto-items');
					var addItemBtn = document.getElementById('am-menu-resto-add-item');
					var cancelBtn = document.getElementById('am-menu-resto-cancel');
					var template = document.getElementById('am-menu-resto-item-template');

					var data = [];
					var currentIndex = null;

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
						list.innerHTML = '';
						if (!data.length) {
							list.innerHTML = '<div class="uk-text-meta">{$fn(Text::get('menu_resto_empty'))}</div>';
							return;
						}
						data.forEach(function(cat, index) {
							var active = (index === currentIndex) ? ' am-menu-resto-list-row-active' : '';
							list.innerHTML += 
								'<div class="am-menu-resto-list-row' + active + '">' +
									'<div class="am-menu-resto-list-label">' + (cat.category || 'Category') + '</div>' +
									'<div class="am-menu-resto-list-actions">' +
										'<button class="uk-button uk-button-default uk-button-small uk-border-rounded" data-edit="' + index + '">' +
											'<span uk-icon="pencil"></span>' +
										'</button>' +
										'<button class="uk-button uk-button-danger uk-button-small uk-border-rounded" data-delete="' + index + '">' +
											'<span uk-icon="trash"></span>' +
										'</button>' +
									'</div>' +
								'</div>';
						});
					}

					function addItem(item) {
						item = item || {};
						if (!template) return;

						var clone = document.importNode(template.content, true);

						clone.querySelector('[data-item-field="title"]').value = item.title || '';
						clone.querySelector('[data-item-field="description"]').value = item.description || '';
						clone.querySelector('[data-item-field="extra"]').value = item.extra || '';
						clone.querySelector('[data-item-field="price1"]').value = item.prices ? (item.prices.option1 || '') : '';
						clone.querySelector('[data-item-field="price2"]').value = item.prices ? (item.prices.option2 || '') : '';

						var imageInput = clone.querySelector('[data-item-field="image"]');
						previewImageField(imageInput, item.image || '');

						clone.querySelector('[data-remove-item]').addEventListener('click', function(event) {
							if (confirm('{$fn(Text::get('confirm_delete'))}')) {
								event.target.closest('[data-item-card]').remove();
							}
						});

						itemsContainer.appendChild(clone);
					}

					function clearForm() {
						form.reset();
						itemsContainer.innerHTML = '';
						currentIndex = null;
						renderList();
					}

					function editCategory(idx) {
						currentIndex = idx;
						var cat = data[idx] || {};
						form.querySelector('[data-field="category"]').value = cat.category || '';
						previewImageField(form.querySelector('[data-field="image"]'), cat.image || '');
						itemsContainer.innerHTML = '';
						(cat.items || []).forEach(function(item) {
							addItem(item);
						});
						renderList();
					}

					function save() {
						// On reconstruit l'objet complet data à partir du formulaire courant
						var category = form.querySelector('[data-field="category"]').value.trim();
						var image = form.querySelector('[data-field="image"]').value.trim();
						var items = [];

						itemsContainer.querySelectorAll('[data-item-card]').forEach(function(card) {
							var entry = {
								title: card.querySelector('[data-item-field="title"]').value.trim(),
								description: card.querySelector('[data-item-field="description"]').value.trim(),
								extra: card.querySelector('[data-item-field="extra"]').value.trim(),
								prices: {
									option1: card.querySelector('[data-item-field="price1"]').value.trim(),
									option2: card.querySelector('[data-item-field="price2"]').value.trim()
								}
							};
							var imageInput = card.querySelector('[data-item-field="image"]');
							if (imageInput && imageInput.value.trim().length) {
								entry.image = imageInput.value.trim();
							}
							items.push(entry);
						});

						var payload = { category: category, image: image, items: items };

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
							if (confirm('{$fn(Text::get('confirm_delete'))}')) {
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

					fetchMenu();
				})();
			</script>
		HTML;
	}

	protected function title() {
		return Text::get('menu_resto_title') . ' &mdash; Automad';
	}
}
