<?php
/** Remaining Home sections + publish */
require_once __DIR__ . '/indus-build-home.php';

function indus_build_remaining_sections(): array {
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

	$sections = [];

	// SERVICES
	$services = [
		['fas fa-home', 'Residential RO Systems', 'Multi-stage RO purifiers designed for safe, great-tasting drinking water at home.'],
		['fas fa-industry', 'Industrial RO Plants', 'High-capacity plants engineered for factories, hotels, and large commercial facilities.'],
		['fas fa-water', 'Water Softeners', 'Reduce hardness, protect appliances, and improve skin and laundry results.'],
		['fas fa-sun', 'UV & UF Systems', 'Chemical-free disinfection and ultrafiltration for bacteria and cyst removal.'],
		['fas fa-tools', 'AMC Maintenance', 'Annual maintenance contracts that keep systems efficient with scheduled service visits.'],
		['fas fa-flask', 'Water Quality Testing', 'Accurate lab-backed testing to recommend the right treatment for your water source.'],
	];
	$service_cards = [];
	foreach ($services as $s) {
		$service_cards[] = indus_container([
			'width' => ['unit'=>'%','size'=>31,'sizes'=>[]],
			'width_tablet' => ['unit'=>'%','size'=>48,'sizes'=>[]],
			'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
			'background_background' => 'classic',
			'background_color' => '#FFFFFF',
			'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
			'box_shadow_box_shadow_type' => 'yes',
			'box_shadow_box_shadow' => ['horizontal'=>0,'vertical'=>8,'blur'=>30,'spread'=>0,'color'=>'rgba(13,110,253,0.08)'],
			'padding' => indus_pad(28, 24, 28, 24),
			'css_classes' => 'indus-card',
		], [
			indus_widget('icon-box', [
				'selected_icon' => ['value' => $s[0], 'library' => 'fa-solid'],
				'title_text' => $s[1],
				'description_text' => $s[2],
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
				'title' => 'Our Services',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
			]),
			indus_container([
				'flex_direction' => 'row',
				'flex_wrap' => 'wrap',
				'flex_gap' => indus_gap(24),
				'flex_justify_content' => 'center',
			], $service_cards, true),
		], true),
	]);

	// WHY CHOOSE US
	$why = [
		['fas fa-user-check', 'Certified Engineers', 'Qualified technicians for precise installation and reliable servicing.'],
		['fas fa-bolt', 'Quick Installation', 'Fast, clean installs with minimal disruption to your routine.'],
		['fas fa-rupee-sign', 'Affordable Pricing', 'Transparent packages designed for lasting value.'],
		['fas fa-shield-alt', 'Quality Guarantee', 'Genuine parts and workmanship you can trust.'],
	];
	$why_cards = [];
	foreach ($why as $w) {
		$why_cards[] = indus_container([
			'width' => ['unit'=>'%','size'=>23,'sizes'=>[]],
			'width_tablet' => ['unit'=>'%','size'=>48,'sizes'=>[]],
			'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
			'background_background' => 'classic',
			'background_color' => '#FFFFFF',
			'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
			'padding' => indus_pad(28, 20, 28, 20),
			'css_classes' => 'indus-card',
		], [
			indus_widget('icon-box', [
				'selected_icon' => ['value' => $w[0], 'library' => 'fa-solid'],
				'title_text' => $w[1],
				'description_text' => $w[2],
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
		'background_color' => '#0D6EFD',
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
				'title' => 'Why Choose Us',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#FFFFFF',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
			]),
			indus_container([
				'flex_direction' => 'row',
				'flex_wrap' => 'wrap',
				'flex_gap' => indus_gap(20),
				'flex_justify_content' => 'center',
			], $why_cards, true),
		], true),
	]);

	// PRODUCTS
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
				'title' => 'Product Highlights',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
			]),
			indus_widget('shortcode', ['shortcode' => '[indus_product_cards]']),
		], true),
	]);

	// PROCESS
	$steps = [
		['1', 'Book Consultation', 'Schedule a free call with our water experts.'],
		['2', 'Water Analysis', 'We test your water and recommend the right solution.'],
		['3', 'Installation', 'Certified engineers install your system quickly and cleanly.'],
		['4', 'After Sales Support', 'Ongoing AMC, filters, and 24/7 support when you need us.'],
	];
	$step_cards = [];
	foreach ($steps as $st) {
		$step_cards[] = indus_container([
			'width' => ['unit'=>'%','size'=>23,'sizes'=>[]],
			'width_tablet' => ['unit'=>'%','size'=>48,'sizes'=>[]],
			'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
			'background_background' => 'classic',
			'background_color' => '#FFFFFF',
			'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
			'padding' => indus_pad(28, 22, 28, 22),
			'box_shadow_box_shadow_type' => 'yes',
			'box_shadow_box_shadow' => ['horizontal'=>0,'vertical'=>8,'blur'=>30,'spread'=>0,'color'=>'rgba(13,110,253,0.08)'],
			'css_classes' => 'indus-card',
		], [
			indus_widget('heading', [
				'title' => $st[0],
				'header_size' => 'h3',
				'title_color' => '#0D6EFD',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>40,'sizes'=>[]],
			]),
			indus_widget('heading', [
				'title' => $st[1],
				'header_size' => 'h3',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>20,'sizes'=>[]],
			]),
			indus_widget('text-editor', [
				'editor' => '<p>'.$st[2].'</p>',
				'text_color' => '#475569',
			]),
		], true);
	}
	$sections[] = indus_container([
		'content_width' => 'full',
		'background_background' => 'classic',
		'background_color' => '#EAF7FF',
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
				'title' => 'Our Process',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
			]),
			indus_container([
				'flex_direction' => 'row',
				'flex_wrap' => 'wrap',
				'flex_gap' => indus_gap(20),
				'flex_justify_content' => 'center',
			], $step_cards, true),
		], true),
	]);

	// TESTIMONIALS
	$reviews = [
		[$t1, 23, 'Rajesh Kumar', 'Mumbai', 'Our RO installation was quick and the water taste improved immediately. Excellent service team.'],
		[$t2, 24, 'Priya Sharma', 'Pune', 'Professional consultation and transparent pricing. The softener solved our hard-water issues.'],
		[$t3, 25, 'Amit Patel', 'Ahmedabad', 'Industrial RO plant running smoothly with their AMC support. Highly recommended.'],
	];
	$review_cards = [];
	foreach ($reviews as $r) {
		$review_cards[] = indus_container([
			'width' => ['unit'=>'%','size'=>31,'sizes'=>[]],
			'width_tablet' => ['unit'=>'%','size'=>48,'sizes'=>[]],
			'width_mobile' => ['unit'=>'%','size'=>100,'sizes'=>[]],
			'background_background' => 'classic',
			'background_color' => '#FFFFFF',
			'border_radius' => ['unit'=>'px','top'=>'16','right'=>'16','bottom'=>'16','left'=>'16','isLinked'=>true],
			'padding' => indus_pad(28, 24, 28, 24),
			'box_shadow_box_shadow_type' => 'yes',
			'box_shadow_box_shadow' => ['horizontal'=>0,'vertical'=>8,'blur'=>30,'spread'=>0,'color'=>'rgba(13,110,253,0.08)'],
			'css_classes' => 'indus-card',
			'flex_direction' => 'column',
			'flex_gap' => indus_gap(12),
		], [
			indus_widget('image', [
				'image' => ['url' => $r[0], 'id' => $r[1], 'alt' => $r[2].' customer testimonial photo', 'source' => 'library'],
				'image_size' => 'thumbnail',
				'width' => ['unit'=>'px','size'=>72,'sizes'=>[]],
				'border_radius' => ['unit'=>'%','top'=>'50','right'=>'50','bottom'=>'50','left'=>'50','isLinked'=>true],
			]),
			indus_widget('html', ['html' => '<div class="indus-stars" aria-label="5 star rating">★★★★★</div>']),
			indus_widget('text-editor', [
				'editor' => '<p>“'.$r[4].'”</p>',
				'text_color' => '#475569',
			]),
			indus_widget('heading', [
				'title' => $r[2],
				'header_size' => 'h3',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>18,'sizes'=>[]],
			]),
			indus_widget('text-editor', [
				'editor' => '<p>'.$r[3].'</p>',
				'text_color' => '#64748B',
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
				'title' => 'What Our Customers Say',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
			]),
			indus_container([
				'flex_direction' => 'row',
				'flex_wrap' => 'wrap',
				'flex_gap' => indus_gap(24),
				'flex_justify_content' => 'center',
			], $review_cards, true),
		], true),
	]);

	// BLOG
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
			'flex_direction' => 'column',
			'flex_gap' => indus_gap(40),
		], [
			indus_widget('heading', [
				'title' => 'Latest Articles',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#1E293B',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>36,'sizes'=>[]],
			]),
			indus_widget('shortcode', ['shortcode' => '[indus_blog_cards]']),
		], true),
	]);

	// CTA
	$sections[] = indus_container([
		'content_width' => 'full',
		'background_background' => 'classic',
		'background_color' => '#0D6EFD',
		'padding' => indus_pad(80, 20, 80, 20),
		'css_classes' => 'indus-section',
	], [
		indus_container([
			'content_width' => 'boxed',
			'boxed_width' => ['unit'=>'px','size'=>900,'sizes'=>[]],
			'flex_direction' => 'column',
			'flex_align_items' => 'center',
			'flex_gap' => indus_gap(18),
		], [
			indus_widget('heading', [
				'title' => 'Need Pure Water?',
				'header_size' => 'h2',
				'align' => 'center',
				'title_color' => '#FFFFFF',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Poppins',
				'typography_font_weight' => '700',
				'typography_font_size' => ['unit'=>'px','size'=>40,'sizes'=>[]],
			]),
			indus_widget('text-editor', [
				'editor' => '<p style="text-align:center;color:#EAF7FF;">Speak with our experts today.</p>',
			]),
			indus_widget('button', [
				'text' => 'Call Now',
				'link' => ['url' => 'tel:+919876543210', 'is_external' => '', 'nofollow' => ''],
				'align' => 'center',
				'background_color' => '#FFFFFF',
				'button_text_color' => '#0D6EFD',
				'border_radius' => ['unit'=>'px','top'=>'12','right'=>'12','bottom'=>'12','left'=>'12','isLinked'=>true],
				'typography_typography' => 'custom',
				'typography_font_family' => 'Inter',
				'typography_font_weight' => '600',
			]),
		], true),
	]);

	// FOOTER
	$sections[] = indus_container([
		'content_width' => 'full',
		'background_background' => 'classic',
		'background_color' => '#0B1F3A',
		'padding' => indus_pad(64, 20, 40, 20),
	], [
		indus_container([
			'content_width' => 'boxed',
			'boxed_width' => ['unit'=>'px','size'=>1200,'sizes'=>[]],
		], [
			indus_widget('shortcode', ['shortcode' => '[indus_footer]']),
		], true),
	]);

	return $sections;
}

function indus_publish_home_page(): array {
	$part1 = indus_build_home_page();
	$part2 = indus_build_remaining_sections();
	$elements = array_merge($part1['sections_so_far'], $part2);

	$existing = get_page_by_path('home');
	if ($existing) {
		$page_id = $existing->ID;
		wp_update_post(['ID' => $page_id, 'post_title' => 'Home', 'post_status' => 'publish']);
	} else {
		$page_id = wp_insert_post([
			'post_title' => 'Home',
			'post_name' => 'home',
			'post_status' => 'publish',
			'post_type' => 'page',
			'post_content' => '',
		]);
	}

	update_post_meta($page_id, '_wp_page_template', 'elementor_header_footer');
	update_post_meta($page_id, '_elementor_edit_mode', 'builder');
	update_post_meta($page_id, '_elementor_template_type', 'wp-page');
	update_post_meta($page_id, '_elementor_version', ELEMENTOR_VERSION);
	update_post_meta($page_id, '_elementor_page_settings', [
		'hide_title' => 'yes',
	]);

	$document = \Elementor\Plugin::$instance->documents->get($page_id, false);
	if (!$document) {
		return ['error' => 'Could not load Elementor document', 'page_id' => $page_id];
	}

	$document->save([
		'elements' => $elements,
		'settings' => [
			'post_status' => 'publish',
			'hide_title' => 'yes',
		],
	]);

	// Set as homepage
	update_option('show_on_front', 'page');
	update_option('page_on_front', $page_id);

	// Ensure posts page exists for blog links
	$blog = get_page_by_path('blog');
	if (!$blog) {
		$blog_id = wp_insert_post([
			'post_title' => 'Blog',
			'post_name' => 'blog',
			'post_status' => 'publish',
			'post_type' => 'page',
		]);
	} else {
		$blog_id = $blog->ID;
	}
	update_option('page_for_posts', $blog_id);

	// Nav menu
	$menu_name = 'Primary Menu';
	$menu = wp_get_nav_menu_object($menu_name);
	if (!$menu) {
		$menu_id = wp_create_nav_menu($menu_name);
	} else {
		$menu_id = (int) $menu->term_id;
	}
	$items = wp_get_nav_menu_items($menu_id);
	if (empty($items)) {
		$links = [
			['Home', get_permalink($page_id)],
			['About Us', home_url('/about-us/')],
			['Shop', wc_get_page_permalink('shop')],
			['Cart', wc_get_cart_url()],
			['Blog', get_permalink($blog_id)],
		];
		foreach ($links as $i => $link) {
			wp_update_nav_menu_item($menu_id, 0, [
				'menu-item-title' => $link[0],
				'menu-item-url' => $link[1],
				'menu-item-status' => 'publish',
				'menu-item-position' => $i + 1,
				'menu-item-type' => 'custom',
			]);
		}
	}
	$locations = get_theme_mod('nav_menu_locations');
	if (!is_array($locations)) $locations = [];
	$locations['primary'] = $menu_id;
	set_theme_mod('nav_menu_locations', $locations);

	// Clear Elementor CSS cache
	if (class_exists('\\Elementor\\Plugin')) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	return [
		'page_id' => $page_id,
		'url' => get_permalink($page_id),
		'home_url' => home_url('/'),
		'sections' => count($elements),
		'blog_id' => $blog_id,
		'menu_id' => $menu_id,
		'front' => (int) get_option('page_on_front'),
	];
}
