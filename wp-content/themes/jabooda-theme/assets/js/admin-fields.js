/**
 * Jabooda field UI: tabs, repeaters, media picker, template-dependent meta box.
 */
(function ($) {
	'use strict';

	/* Tabs ---------------------------------------------------------------- */
	$(document).on('click', '.jbf-tabs__nav a', function (e) {
		e.preventDefault();
		var $tabs = $(this).closest('.jbf-tabs');
		$tabs.find('.jbf-tabs__nav a').removeClass('is-active');
		$(this).addClass('is-active');
		$tabs.find('.jbf-tabs__panel').removeClass('is-active');
		$tabs.find($(this).attr('href')).addClass('is-active');
		try { window.localStorage.setItem('jbfTab-' + $tabs.find('.jbf-tabs__nav a').first().attr('href'), $(this).attr('href')); } catch (err) {}
	});
	$(function () {
		$('.jbf-tabs').each(function () {
			var key = 'jbfTab-' + $(this).find('.jbf-tabs__nav a').first().attr('href');
			var last = null;
			try { last = window.localStorage.getItem(key); } catch (err) {}
			if (last) {
				$(this).find('.jbf-tabs__nav a[href="' + last + '"]').trigger('click');
			}
		});
	});

	/* Repeaters ----------------------------------------------------------- */
	function initSortable($ctx) {
		$ctx.find('.jbf-repeater__rows').each(function () {
			if ($(this).data('ui-sortable')) {
				return;
			}
			$(this).sortable({ handle: '.jbf-row__handle', axis: 'y', placeholder: 'jbf-row-placeholder', forcePlaceholderSize: true });
		});
	}
	$(function () { initSortable($(document)); });

	$(document).on('click', '.jbf-repeater__add', function () {
		var $rep = $(this).closest('.jbf-repeater');
		var tpl = $rep.children('.jbf-repeater__tpl').html().replace(/<\\\/script>/g, '</script>');
		var idx = 'n' + Date.now();
		var $row = $(tpl.split('__INDEX__').join(idx));
		$rep.children('.jbf-repeater__rows').append($row);
		$row.find('input, textarea').first().trigger('focus');
	});

	$(document).on('click', '.jbf-row__remove', function () {
		if (window.confirm(window.jbAdmin ? window.jbAdmin.confirmRemove : 'Remove?')) {
			$(this).closest('.jbf-row').remove();
		}
	});

	$(document).on('click', '.jbf-row__toggle', function () {
		$(this).closest('.jbf-row').toggleClass('is-open');
	});

	// Keep the row title in sync with its title field.
	$(document).on('input', '.jbf-row input[type="text"], .jbf-row textarea', function () {
		var $row = $(this).closest('.jbf-row');
		var $title = $row.find('> .jbf-row__head .jbf-row__title');
		var field = $title.data('title-field');
		if (!field) {
			return;
		}
		var name = $(this).attr('name') || '';
		if (name.slice(-(field.length + 2)) === '[' + field + ']') {
			$title.text($('<div>').html($(this).val()).text() || '…');
		}
	});

	/* Media picker -------------------------------------------------------- */
	$(document).on('click', '.jbf-image__choose', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.jbf-image');
		var frame = wp.media({
			title: window.jbAdmin ? window.jbAdmin.chooseImage : 'Choose image',
			button: { text: window.jbAdmin ? window.jbAdmin.useImage : 'Use this image' },
			library: { type: 'image' },
			multiple: false
		});
		frame.on('select', function () {
			var att = frame.state().get('selection').first().toJSON();
			var url = att.sizes && att.sizes.medium ? att.sizes.medium.url : att.url;
			$wrap.find('input[type="hidden"]').val(att.id).trigger('change');
			$wrap.find('.jbf-image__preview').html('<img src="' + url + '" alt="">');
			$wrap.find('.jbf-image__remove').prop('hidden', false);
			$wrap.find('.jbf-image__badge').prop('hidden', true);
		});
		frame.open();
	});

	$(document).on('click', '.jbf-image__remove', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.jbf-image');
		var def = $wrap.data('default-src');
		$wrap.find('input[type="hidden"]').val('').trigger('change');
		$wrap.find('.jbf-image__preview').html(def ? '<img src="' + def + '" alt="">' : '');
		$(this).prop('hidden', true);
		$wrap.find('.jbf-image__badge').prop('hidden', !def);
	});

	/* Show only the field box of the selected page template ---------------- */
	function setTemplate(tpl) {
		var any = false;
		$('.jb-tpl-box').each(function () {
			var match = $(this).find('.jb-tpl-inner').data('template') === tpl;
			$(this).toggleClass('jb-hidden-box', !match);
			any = any || match;
		});
		$('body').toggleClass('jb-fields-template', any);
		$('.jb-page-opts-box').toggleClass('jb-hidden-box', any);
	}
	// Classic editor.
	$(document).on('change', '#page_template', function () {
		setTemplate($(this).val());
	});
	$(function () {
		if ($('#page_template').length) {
			setTemplate($('#page_template').val());
		}
	});
	// Block editor (pages not yet using a field template).
	if (window.wp && wp.data && wp.data.subscribe) {
		var last;
		wp.data.subscribe(function () {
			var editor = wp.data.select('core/editor');
			if (!editor || !editor.getEditedPostAttribute) {
				return;
			}
			var current = editor.getEditedPostAttribute('template');
			if (current !== last) {
				last = current;
				setTemplate(current);
			}
		});
	}
})(jQuery);
