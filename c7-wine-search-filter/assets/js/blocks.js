/**
 * Gutenberg Block for C7 Wine Search & Filter
 */

(function(wp) {
	const { registerBlockType } = wp.blocks;
	const { InspectorControls } = wp.blockEditor;
	const { PanelBody, SelectControl, ToggleControl } = wp.components;
	const { __ } = wp.i18n;
	const { createElement: el } = wp.element;

	registerBlockType('c7wsf/wine-search', {
		title: __('C7 Wine Search', 'c7-wine-search-filter'),
		description: __('Display a searchable and filterable wine catalog from Commerce7', 'c7-wine-search-filter'),
		icon: 'search',
		category: 'widgets',
		keywords: [
			__('wine', 'c7-wine-search-filter'),
			__('search', 'c7-wine-search-filter'),
			__('commerce7', 'c7-wine-search-filter'),
			__('filter', 'c7-wine-search-filter')
		],
		attributes: {
			layout: {
				type: 'string',
				default: 'grid'
			},
			columns: {
				type: 'string',
				default: '3'
			},
			showFilters: {
				type: 'boolean',
				default: true
			},
			showSearch: {
				type: 'boolean',
				default: true
			},
			showSort: {
				type: 'boolean',
				default: true
			}
		},

		edit: function(props) {
			const { attributes, setAttributes } = props;
			const { layout, columns, showFilters, showSearch, showSort } = attributes;

			return el('div', { className: 'c7wsf-block-editor' }, [
				el(InspectorControls, { key: 'inspector' }, [
					el(PanelBody, {
						key: 'settings',
						title: __('Display Settings', 'c7-wine-search-filter'),
						initialOpen: true
					}, [
						el(SelectControl, {
							label: __('Layout', 'c7-wine-search-filter'),
							value: layout,
							options: [
								{ label: __('Grid', 'c7-wine-search-filter'), value: 'grid' },
								{ label: __('List', 'c7-wine-search-filter'), value: 'list' }
							],
							onChange: function(value) {
								setAttributes({ layout: value });
							}
						}),
						el(SelectControl, {
							label: __('Columns', 'c7-wine-search-filter'),
							value: columns,
							options: [
								{ label: '2', value: '2' },
								{ label: '3', value: '3' },
								{ label: '4', value: '4' }
							],
							onChange: function(value) {
								setAttributes({ columns: value });
							},
							help: __('Number of columns for grid layout', 'c7-wine-search-filter')
						})
					]),
					el(PanelBody, {
						key: 'features',
						title: __('Features', 'c7-wine-search-filter'),
						initialOpen: true
					}, [
						el(ToggleControl, {
							label: __('Show Search Box', 'c7-wine-search-filter'),
							checked: showSearch,
							onChange: function(value) {
								setAttributes({ showSearch: value });
							}
						}),
						el(ToggleControl, {
							label: __('Show Filters', 'c7-wine-search-filter'),
							checked: showFilters,
							onChange: function(value) {
								setAttributes({ showFilters: value });
							}
						}),
						el(ToggleControl, {
							label: __('Show Sort Options', 'c7-wine-search-filter'),
							checked: showSort,
							onChange: function(value) {
								setAttributes({ showSort: value });
							}
						})
					])
				]),
				el('div', {
					key: 'preview',
					className: 'c7wsf-block-preview',
					style: {
						background: '#f8f9fa',
						border: '1px solid #dee2e6',
						borderRadius: '8px',
						padding: '40px 20px',
						textAlign: 'center'
					}
				}, [
					el('div', {
						className: 'dashicons dashicons-search',
						style: {
							fontSize: '48px',
							width: '48px',
							height: '48px',
							color: '#007bff',
							marginBottom: '15px'
						}
					}),
					el('h3', {
						style: {
							margin: '0 0 10px 0',
							fontSize: '20px',
							color: '#333'
						}
					}, __('C7 Wine Search & Filter', 'c7-wine-search-filter')),
					el('p', {
						style: {
							margin: '0 0 20px 0',
							color: '#666'
						}
					}, __('Wine catalog with search and filtering will display here', 'c7-wine-search-filter')),
					el('div', {
						style: {
							background: '#fff',
							border: '1px solid #dee2e6',
							borderRadius: '4px',
							padding: '10px 15px',
							display: 'inline-block',
							fontSize: '14px',
							color: '#495057'
						}
					}, [
						el('strong', {}, __('Layout:', 'c7-wine-search-filter') + ' '),
						el('span', {}, layout === 'grid' ? __('Grid', 'c7-wine-search-filter') : __('List', 'c7-wine-search-filter')),
						' | ',
						el('strong', {}, __('Columns:', 'c7-wine-search-filter') + ' '),
						el('span', {}, columns),
						el('br', {}),
						el('strong', {}, __('Features:', 'c7-wine-search-filter') + ' '),
						showSearch ? __('Search', 'c7-wine-search-filter') + ' ' : '',
						showFilters ? __('Filters', 'c7-wine-search-filter') + ' ' : '',
						showSort ? __('Sort', 'c7-wine-search-filter') : ''
					])
				])
			]);
		},

		save: function() {
			// Server-side rendering
			return null;
		}
	});

})(window.wp);
