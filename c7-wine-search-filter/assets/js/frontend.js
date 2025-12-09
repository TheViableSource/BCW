/**
 * Frontend JavaScript for C7 Wine Search & Filter
 */

(function($) {
	'use strict';

	/**
	 * Wine Search Class
	 */
	class C7WineSearch {
		constructor() {
			this.container = $('.c7wsf-search-container');
			if (!this.container.length) {
				return;
			}

			this.currentPage = 1;
			this.isLoading = false;
			this.filterOptions = {};

			this.init();
		}

		init() {
			this.cacheElements();
			this.bindEvents();
			this.loadFilterOptions();
			this.performSearch();
		}

		cacheElements() {
			this.$searchInput = $('#c7wsf-search-input');
			this.$searchBtn = $('#c7wsf-search-btn');
			this.$varietalSelect = $('#c7wsf-varietal');
			this.$typeSelect = $('#c7wsf-type');
			this.$vintageSelect = $('#c7wsf-vintage');
			this.$minPrice = $('#c7wsf-min-price');
			this.$maxPrice = $('#c7wsf-max-price');
			this.$sortSelect = $('#c7wsf-sort');
			this.$applyFilters = $('#c7wsf-apply-filters');
			this.$clearFilters = $('#c7wsf-clear-filters');
			this.$productsContainer = $('.c7wsf-products-container');
			this.$pagination = $('.c7wsf-pagination');
			this.$loading = $('.c7wsf-loading');
			this.$resultsInfo = $('.c7wsf-results-info');
		}

		bindEvents() {
			// Search button
			this.$searchBtn.on('click', () => this.handleSearch());

			// Enter key in search input
			this.$searchInput.on('keypress', (e) => {
				if (e.which === 13) {
					this.handleSearch();
				}
			});

			// Filter selects
			$('.c7wsf-filter-select').on('change', () => {
				if (this.$applyFilters.length === 0) {
					this.handleSearch();
				}
			});

			// Apply filters button
			this.$applyFilters.on('click', () => this.handleSearch());

			// Clear filters button
			this.$clearFilters.on('click', () => this.clearFilters());

			// Sort select
			this.$sortSelect.on('change', () => this.handleSearch());

			// Price inputs
			this.$minPrice.on('change', () => {
				if (this.$applyFilters.length === 0) {
					this.handleSearch();
				}
			});
			this.$maxPrice.on('change', () => {
				if (this.$applyFilters.length === 0) {
					this.handleSearch();
				}
			});
		}

		loadFilterOptions() {
			$.ajax({
				url: c7wsfAjax.ajaxurl,
				type: 'POST',
				data: {
					action: 'c7wsf_get_filter_options',
					nonce: c7wsfAjax.nonce
				},
				success: (response) => {
					if (response.success && response.data) {
						this.filterOptions = response.data;
						this.populateFilterSelects();
					}
				}
			});
		}

		populateFilterSelects() {
			// Populate varietals
			if (this.filterOptions.varietals && this.$varietalSelect.length) {
				this.$varietalSelect.find('option:not(:first)').remove();
				this.filterOptions.varietals.forEach((varietal) => {
					this.$varietalSelect.append(
						$('<option></option>').val(varietal).text(varietal)
					);
				});
			}

			// Populate types
			if (this.filterOptions.types && this.$typeSelect.length) {
				this.$typeSelect.find('option:not(:first)').remove();
				this.filterOptions.types.forEach((type) => {
					this.$typeSelect.append(
						$('<option></option>').val(type).text(type)
					);
				});
			}

			// Populate vintages
			if (this.filterOptions.vintages && this.$vintageSelect.length) {
				this.$vintageSelect.find('option:not(:first)').remove();
				this.filterOptions.vintages.forEach((vintage) => {
					this.$vintageSelect.append(
						$('<option></option>').val(vintage).text(vintage)
					);
				});
			}
		}

		handleSearch(page = 1) {
			this.currentPage = page;
			this.performSearch();
		}

		performSearch() {
			if (this.isLoading) {
				return;
			}

			this.isLoading = true;
			this.showLoading();

			const data = {
				action: 'c7wsf_search_wines',
				nonce: c7wsfAjax.nonce,
				page: this.currentPage
			};

			// Add search term
			if (this.$searchInput.length && this.$searchInput.val()) {
				data.search = this.$searchInput.val();
			}

			// Add filters
			if (this.$varietalSelect.length && this.$varietalSelect.val()) {
				data.varietal = this.$varietalSelect.val();
			}

			if (this.$typeSelect.length && this.$typeSelect.val()) {
				data.type = this.$typeSelect.val();
			}

			if (this.$vintageSelect.length && this.$vintageSelect.val()) {
				data.vintage = this.$vintageSelect.val();
			}

			if (this.$minPrice.length && this.$minPrice.val()) {
				data.min_price = this.$minPrice.val();
			}

			if (this.$maxPrice.length && this.$maxPrice.val()) {
				data.max_price = this.$maxPrice.val();
			}

			// Add sort
			if (this.$sortSelect.length && this.$sortSelect.val()) {
				data.sort = this.$sortSelect.val();
			}

			$.ajax({
				url: c7wsfAjax.ajaxurl,
				type: 'POST',
				data: data,
				success: (response) => {
					this.hideLoading();
					this.isLoading = false;

					if (response.success && response.data) {
						this.displayResults(response.data);
					} else {
						this.showError(response.data ? response.data.message : 'An error occurred');
					}
				},
				error: (xhr, status, error) => {
					this.hideLoading();
					this.isLoading = false;
					this.showError('Failed to load wines. Please try again.');
					console.error('AJAX Error:', error);
				}
			});
		}

		displayResults(data) {
			// Display products
			this.$productsContainer.html(data.html);

			// Update results info
			const resultsText = data.total > 0 
				? `Showing ${data.products.length} of ${data.total} wines`
				: 'No wines found';
			this.$resultsInfo.find('.c7wsf-results-count').text(resultsText);

			// Update pagination
			this.renderPagination(data.page, data.totalPages, data.total);

			// Scroll to results
			$('html, body').animate({
				scrollTop: this.container.offset().top - 100
			}, 500);

			// Reinitialize Commerce7 widgets if they exist
			if (window.Commerce7 && typeof window.Commerce7.init === 'function') {
				window.Commerce7.init();
			}
		}

		renderPagination(currentPage, totalPages, totalItems) {
			if (totalPages <= 1) {
				this.$pagination.empty();
				return;
			}

			let html = '';

			// Previous button
			html += `<button class="c7wsf-page-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>
				&laquo; Previous
			</button>`;

			// Page numbers
			const maxPagesToShow = 5;
			let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
			let endPage = Math.min(totalPages, startPage + maxPagesToShow - 1);

			if (endPage - startPage < maxPagesToShow - 1) {
				startPage = Math.max(1, endPage - maxPagesToShow + 1);
			}

			// First page
			if (startPage > 1) {
				html += `<button class="c7wsf-page-btn" data-page="1">1</button>`;
				if (startPage > 2) {
					html += `<span>...</span>`;
				}
			}

			// Page numbers
			for (let i = startPage; i <= endPage; i++) {
				html += `<button class="c7wsf-page-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">
					${i}
				</button>`;
			}

			// Last page
			if (endPage < totalPages) {
				if (endPage < totalPages - 1) {
					html += `<span>...</span>`;
				}
				html += `<button class="c7wsf-page-btn" data-page="${totalPages}">${totalPages}</button>`;
			}

			// Next button
			html += `<button class="c7wsf-page-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>
				Next &raquo;
			</button>`;

			this.$pagination.html(html);

			// Bind pagination click events
			$('.c7wsf-page-btn').on('click', (e) => {
				const page = parseInt($(e.currentTarget).data('page'));
				if (page && page !== currentPage) {
					this.handleSearch(page);
				}
			});
		}

		clearFilters() {
			this.$searchInput.val('');
			this.$varietalSelect.val('');
			this.$typeSelect.val('');
			this.$vintageSelect.val('');
			this.$minPrice.val('');
			this.$maxPrice.val('');
			this.handleSearch();
		}

		showLoading() {
			this.$loading.show();
			this.$productsContainer.hide();
			this.$pagination.hide();
		}

		hideLoading() {
			this.$loading.hide();
			this.$productsContainer.show();
			this.$pagination.show();
		}

		showError(message) {
			this.$productsContainer.html(
				`<div class="c7wsf-error">${message}</div>`
			);
		}
	}

	// Initialize on document ready
	$(document).ready(function() {
		new C7WineSearch();
	});

})(jQuery);
