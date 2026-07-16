<?php
/**
 * Build Indus Water Home page (Elementor containers).
 * Run via: include and call indus_build_home_page();
 */

if (!function_exists('indus_eid')) {
	function indus_eid() {
		return substr(bin2hex(random_bytes(4)), 0, 7);
	}
	function indus_container(array $settings, array $elements = [], bool $is_inner = false): array {
		return [
			'id' => indus_eid(),
			'elType' => 'container',
			'isInner' => $is_inner,
			'settings' => $settings,
			'elements' => $elements,
		];
	}
	function indus_widget(string $type, array $settings): array {
		return [
			'id' => indus_eid(),
			'elType' => 'widget',
			'widgetType' => $type,
			'settings' => $settings,
			'elements' => [],
		];
	}
	function indus_pad($t, $r, $b, $l) {
		return ['unit'=>'px','top'=>(string)$t,'right'=>(string)$r,'bottom'=>(string)$b,'left'=>(string)$l,'isLinked'=>false];
	}
	function indus_gap($size = 24) {
		return ['unit'=>'px','size'=>$size,'sizes'=>[]];
	}
}

function indus_build_home_page(): array {
	$hero_url = wp_get_attachment_url(17);
	$about_url = wp_get_attachment_url(18);
	$t1 = wp_get_attachment_url(23);
	$t2 = wp_get_attachment_url(24);
	$t3 = wp_get_attachment_url(25);

	$primary_btn = [
		'background_color' => '#0D6EFD',
		'button_text_color' => '#FFFFFF',
		'border_radius' => ['unit'=>'px','top'=>'12','right'=>'12','bottom'=>'12','left'=>'12','isLinked'=>true],
		'typography_typography' => 'custom',
		'typography_font_family' => 'Inter',
		'typography_font_weight' => '600',
	];
	$outline_btn = array_merge($primary_btn, [
		'background_color' => '#FFFFFF',
		'button_text_color' => '#0D6EFD',
		'border_border' => 'solid',
		'border_width' => ['unit'=>'px','top'=>'2','right'=>'2','bottom'=>'2','left'=>'2','isLinked'=>true],
		'border_color' => '#0D6EFD',
	]);

	$sections = [];

	// ===== HEADER =====
	$sections[] = indus_container([
		'content_width' => 'full',
		'flex_direction' => 'column',
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'padding' => indus_pad(0, 0, 0, 0),
		'css_classes' => 'indus-sticky-header',
	], [
		indus_container([
			'content_width' => 'boxed',
			'boxed_width' => ['unit'=>'px','size'=>1200,'sizes'=>[]],
			'padding' => indus_pad(0, 20, 0, 20),
		], [
			indus_widget('shortcode', ['shortcode' => '[indus_header]']),
		], true),
	]);

	// ===== HERO =====
	$sections[] = indus_container([
		'content_width' => 'full',
		'flex_direction' => 'column',
		'background_background' => 'classic',
		'background_color' => '#EAF7FF',
		'padding' => indus_pad(80, 20, 80, 20),
		'css_classes' => 'indus-section',
	], [
		indus_container([
			'content_width' => 'boxed',
			'boxed_width' => ['unit'=>'px','size'=>1200,'sizes'=>[]],
			'flex_direction' => 'row',
			'flex_align_items' => 'center',
			'flex_gap' => indus_gap(40),
			'flex_wrap' => 'wrap',
		], [
			indus_container([
				'content_width' => 'full',
				'width' => ['unit'=>'%','size'=>48,'sizes'=>[]],
				'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
				'flex_direction' => 'column',
				'flex_gap' => indus_gap(18),
			], [
				indus_widget('html', ['html' => '<span class="indus-badge">Trusted Water Experts</span>']),
				indus_widget('heading', [
					'title' => "Pure Water.\nHealthy Living.",
					'header_size' => 'h1',
					'title_color' => '#1E293B',
					'typography_typography' => 'custom',
					'typography_font_family' => 'Poppins',
					'typography_font_weight' => '700',
					'typography_font_size' => ['unit'=>'px','size'=>56,'sizes'=>[]],
					'typography_font_size_tablet' => ['unit'=>'px','size'=>42,'sizes'=>[]],
					'typography_font_size_mobile' => ['unit'=>'px','size'=>34,'sizes'=>[]],
					'typography_line_height' => ['unit'=>'em','size'=>1.15,'sizes'=>[]],
				]),
				indus_widget('text-editor', [
					'editor' => '<p>We provide advanced residential and commercial water treatment solutions including RO systems, water softeners, filtration plants, and annual maintenance services.</p>',
					'text_color' => '#1E293B',
					'typography_typography' => 'custom',
					'typography_font_family' => 'Inter',
					'typography_font_size' => ['unit'=>'px','size'=>17,'sizes'=>[]],
				]),
				indus_container([
					'content_width' => 'full',
					'flex_direction' => 'row',
					'flex_gap' => indus_gap(14),
					'flex_wrap' => 'wrap',
				], [
					indus_widget('button', array_merge($primary_btn, [
						'text' => 'Get Free Consultation',
						'link' => ['url' => 'tel:+919876543210', 'is_external' => '', 'nofollow' => ''],
					])),
					indus_widget('button', array_merge($outline_btn, [
						'text' => 'View Products',
						'link' => ['url' => wc_get_page_permalink('shop'), 'is_external' => '', 'nofollow' => ''],
					])),
				], true),
			], true),
			indus_container([
				'content_width' => 'full',
				'width' => ['unit'=>'%','size'=>48,'sizes'=>[]],
				'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
				'background_background' => 'classic',
				'background_color' => '#FFFFFF',
				'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
				'box_shadow_box_shadow_type' => 'yes',
				'box_shadow_box_shadow' => ['horizontal'=>0,'vertical'=>12,'blur'=>40,'spread'=>0,'color'=>'rgba(13,110,253,0.15)'],
				'padding' => indus_pad(16, 16, 16, 16),
				'overflow' => 'hidden',
				'css_classes' => 'indus-card',
			], [
				indus_widget('image', [
					'image' => ['url' => $hero_url, 'id' => 17, 'alt' => 'Modern RO water purifier with clean blue water', 'source' => 'library'],
					'image_size' => 'large',
					'align' => 'center',
					'border_radius' => ['unit'=>'px','top'=>'12','right'=>'12','bottom'=>'12','left'=>'12','isLinked'=>true],
				]),
			], true),
		], true),
	]);

	// ===== TRUST =====
	$trust_items = [
		['icon' => 'fas fa-tint', 'title' => '99.9% Pure Water', 'desc' => 'Laboratory-tested purification for safer drinking water every day.'],
		['icon' => 'fas fa-certificate', 'title' => 'Certified Equipment', 'desc' => 'ISI and industry-certified systems installed by trained technicians.'],
		['icon' => 'fas fa-headset', 'title' => '24/7 Support', 'desc' => 'Round-the-clock assistance for service requests and emergencies.'],
		['icon' => 'fas fa-award', 'title' => '10+ Years Experience', 'desc' => 'A decade of trusted water treatment for homes and businesses.'],
	];
	$trust_cards = [];
	foreach ($trust_items as $item) {
		$trust_cards[] = indus_container([
			'content_width' => 'full',
			'width' => ['unit'=>'%','size'=>23,'sizes'=>[]],
			'width_tablet' => ['unit'=>'%','size'=>48,'sizes'=>[]],
			'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
			'background_background' => 'classic',
			'background_color' => '#FFFFFF',
			'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
			'box_shadow_box_shadow_type' => 'yes',
			'box_shadow_box_shadow' => ['horizontal'=>0,'vertical'=>8,'blur'=>30,'spread'=>0,'color'=>'rgba(13,110,253,0.08)'],
			'padding' => indus_pad(28, 22, 28, 22),
			'css_classes' => 'indus-card',
		], [
			indus_widget('icon-box', [
				'selected_icon' => ['value' => $item['icon'], 'library' => 'fa-solid'],
				'title_text' => $item['title'],
				'description_text' => $item['desc'],
				'position' => 'top',
				'title_size' => 'h3',
				'primary_color' => '#0D6EFD',
				'title_color' => '#1E293B',
				'description_color' => '#475569',
			]),
		], true);
	}
	$sections[] = indus_container([
		'content_width' => 'full',
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'padding' => indus_pad(80, 20, 80, 20),
		'css_classes' => 'indus-section',
	], [
		indus_container([
			'content_width' => 'boxed',
			'boxed_width' => ['unit'=>'px','size'=>1200,'sizes'=>[]],
			'flex_direction' => 'column',
			'flex_gap' => indus_gap(40),
		], [
			indus_widget('heading', [
				'title' => 'Trusted by 5000+ Families',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
			]),
			indus_container([
				'content_width' => 'full',
				'flex_direction' => 'row',
				'flex_gap' => indus_gap(20),
				'flex_wrap' => 'wrap',
				'flex_justify_content' => 'center',
			], $trust_cards, true),
		], true),
	]);

	// ===== ABOUT =====
	$sections[] = indus_container([
		'content_width' => 'full',
		'background_background' => 'classic',
		'background_color' => '#F8FBFF',
		'padding' => indus_pad(80, 20, 80, 20),
		'css_classes' => 'indus-section',
	], [
		indus_container([
			'content_width' => 'boxed',
			'boxed_width' => ['unit'=>'px','size'=>1200,'sizes'=>[]],
			'flex_direction' => 'row',
			'flex_align_items' => 'center',
			'flex_gap' => indus_gap(40),
			'flex_wrap' => 'wrap',
		], [
			indus_container([
				'width' => ['unit'=>'%','size'=>48,'sizes'=>[]],
				'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
				'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
				'overflow' => 'hidden',
			], [
				indus_widget('image', [
					'image' => ['url' => $about_url, 'id' => 18, 'alt' => 'Professional water treatment and purification facility', 'source' => 'library'],
					'image_size' => 'large',
					'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
				]),
			], true),
			indus_container([
				'width' => ['unit'=>'%','size'=>48,'sizes'=>[]],
				'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
				'flex_direction' => 'column',
				'flex_gap' => indus_gap(18),
			], [
				indus_widget('heading', [
					'title' => 'Who We Are',
					'header_size' => 'h2',
					'title_color' => '#1E293B',
					'typography_typography' => 'custom',
					'typography_font_family' => 'Poppins',
					'typography_font_weight' => '700',
					'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
				]),
				indus_widget('text-editor', [
					'editor' => '<p>We specialize in complete water purification and treatment solutions for homes, apartments, industries, hospitals, hotels, and commercial spaces.</p>',
					'text_color' => '#1E293B',
				]),
				indus_widget('button', array_merge($primary_btn, [
					'text' => 'Learn More',
					'link' => ['url' => home_url('/about-us/'), 'is_external' => '', 'nofollow' => ''],
				])),
			], true),
		], true),
	]);

	return ['partial' => true, 'count' => count($sections), 'sections_so_far' => $sections, 'hero_url' => $hero_url];
}
