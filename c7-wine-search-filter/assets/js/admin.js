/**
 * Admin JavaScript for C7 Wine Search & Filter
 */

(function($) {
	'use strict';

	$(document).ready(function() {
		
		// Show/hide API key
		$('.c7wsf-toggle-api-key').on('click', function(e) {
			e.preventDefault();
			const $input = $('input[name="c7wsf_settings[c7_api_key]"]');
			const type = $input.attr('type');
			$input.attr('type', type === 'password' ? 'text' : 'password');
			$(this).text(type === 'password' ? 'Hide' : 'Show');
		});

		// Confirmation for cache clearing
		$('form[action*="c7wsf_clear_cache"]').on('submit', function(e) {
			if (!confirm('Are you sure you want to clear all cached wine data?')) {
				e.preventDefault();
				return false;
			}
		});

		// Settings form validation
		$('form[action="options.php"]').on('submit', function(e) {
			const tenantId = $('input[name="c7wsf_settings[c7_tenant_id]"]').val();
			
			if (!tenantId || tenantId.trim() === '') {
				alert('Please enter a Tenant ID before saving settings.');
				e.preventDefault();
				return false;
			}
		});

		// Select/Deselect all for checkboxes
		$('.c7wsf-select-all').on('click', function(e) {
			e.preventDefault();
			const target = $(this).data('target');
			$(target + ' input[type="checkbox"]').prop('checked', true);
		});

		$('.c7wsf-deselect-all').on('click', function(e) {
			e.preventDefault();
			const target = $(this).data('target');
			$(target + ' input[type="checkbox"]').prop('checked', false);
		});

	});

})(jQuery);
