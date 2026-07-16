<?php
/**
 * Indus Water Landing — support CSS, fonts, shortcodes.
 */

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'indus-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap',
		[],
		null
	);

	$css = get_option('indus_landing_custom_css', '');
	$css .= <<<'CSS'
:root {
	--indus-primary: #0D6EFD;
	--indus-secondary: #3FA9F5;
	--indus-accent: #EAF7FF;
	--indus-text: #1E293B;
}
body { font-family: Inter, sans-serif; color: var(--indus-text); }
h1,h2,h3,h4,.elementor-heading-title { font-family: Poppins, sans-serif; }
.indus-sticky-header {
	position: sticky; top: 0; z-index: 9999;
	background: #fff;
	box-shadow: 0 2px 20px rgba(13,110,253,.08);
}
.indus-nav {
	display: flex; align-items: center; justify-content: space-between;
	gap: 24px; padding: 14px 0; width: 100%;
}
.indus-nav__brand { display:flex; align-items:center; gap:10px; text-decoration:none; color:var(--indus-text); font-family:Poppins,sans-serif; font-weight:700; font-size:1.15rem; }
.indus-nav__brand svg { width:36px; height:36px; }
.indus-nav__links { display:flex; gap:28px; list-style:none; margin:0; padding:0; }
.indus-nav__links a { text-decoration:none; color:var(--indus-text); font-weight:500; font-size:15px; transition:color .2s; }
.indus-nav__links a:hover { color:var(--indus-primary); }
.indus-nav__cta {
	background:var(--indus-primary); color:#fff !important; text-decoration:none;
	padding:12px 22px; border-radius:12px; font-weight:600; font-size:14px;
	white-space:nowrap; transition:background .2s, transform .2s;
}
.indus-nav__cta:hover { background:#0b5ed7; transform:translateY(-1px); }
.indus-nav__toggle {
	display:none; border:0; background:transparent; cursor:pointer; padding:8px;
}
.indus-nav__toggle span { display:block; width:24px; height:2px; background:var(--indus-text); margin:5px 0; }
.indus-card {
	border-radius:16px; box-shadow:0 8px 30px rgba(13,110,253,.08);
	transition:transform .25s ease, box-shadow .25s ease; background:#fff;
}
.indus-card:hover { transform:translateY(-6px); box-shadow:0 16px 40px rgba(13,110,253,.14); }
.indus-badge {
	display:inline-block; background:var(--indus-accent); color:var(--indus-primary);
	font-weight:600; font-size:13px; padding:8px 14px; border-radius:999px;
}
.indus-stars { color:#F5B400; letter-spacing:2px; font-size:18px; }
.indus-product-grid {
	display:grid; grid-template-columns:repeat(4,1fr); gap:24px;
}
.indus-blog-grids {
	display:grid; grid-template-columns:repeat(3,1fr); gap:28px; align-items:stretch;
}
.indus-blog-grid {
	display:grid; grid-template-columns:1fr; min-width:0;
}
.indus-blog-card, .indus-product-card {
	background:#fff; border-radius:16px; overflow:hidden;
	box-shadow:0 8px 30px rgba(13,110,253,.08); display:flex; flex-direction:column;
	height:100%; border:1px solid rgba(13,110,253,.08);
}
.indus-blog-card img, .indus-product-card img { width:100%; height:220px; object-fit:cover; display:block; }
.indus-blog-card__body, .indus-product-card__body { padding:22px; display:flex; flex-direction:column; gap:12px; flex:1; }
.indus-blog-card h3, .indus-product-card h3 { margin:0; font-size:1.1rem; font-family:Poppins,sans-serif; }
.indus-blog-card a, .indus-product-card a.title-link { color:var(--indus-text); text-decoration:none; }
.indus-price { font-weight:700; color:var(--indus-primary); font-size:1.15rem; }
.indus-btn {
	display:inline-block; text-align:center; background:var(--indus-primary); color:#fff !important;
	text-decoration:none; padding:12px 20px; border-radius:12px; font-weight:600; margin-top:auto;
}
.indus-btn--outline {
	background:transparent; color:var(--indus-primary) !important;
	border:2px solid var(--indus-primary);
}
.indus-footer a { color:#cbd5e1; text-decoration:none; }
.indus-footer a:hover { color:#fff; }
.indus-social { display:flex; gap:12px; }
.indus-social a {
	width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,.12);
	display:flex; align-items:center; justify-content:center; color:#fff;
}
@media (max-width:1024px) {
	.indus-blog-grids { grid-template-columns:repeat(2,1fr); }
	.indus-product-grid { grid-template-columns:repeat(2,1fr); }
}
@media (max-width:767px) {
	.indus-nav__toggle { display:block; }
	.indus-nav__links, .indus-nav__cta-wrap { display:none; width:100%; }
	.indus-nav.is-open .indus-nav__links { display:flex; flex-direction:column; gap:16px; padding:12px 0; }
	.indus-nav.is-open .indus-nav__cta-wrap { display:block; }
	.indus-nav { flex-wrap:wrap; }
	.indus-nav__cta { display:block; text-align:center; width:100%; }
	.indus-blog-grids, .indus-product-grid { grid-template-columns:1fr; }
	.elementor-widget-button .elementor-button { width:100%; }
}
CSS;

	wp_register_style('indus-landing', false);
	wp_enqueue_style('indus-landing');
	wp_add_inline_style('indus-landing', $css);

	wp_add_inline_script('jquery-core', "document.addEventListener('DOMContentLoaded',function(){var n=document.querySelector('.indus-nav');var t=document.querySelector('.indus-nav__toggle');if(t&&n){t.addEventListener('click',function(){n.classList.toggle('is-open');});}});", 'after');
});

add_shortcode('indus_header', function () {
	$home = esc_url(home_url('/'));
	$shop = esc_url(wc_get_page_permalink('shop'));
	$cart = esc_url(wc_get_cart_url());
	$posts_page = (int) get_option('page_for_posts');
	$blog = $posts_page ? esc_url(get_permalink($posts_page)) : esc_url(home_url('/blog/'));
	$about = esc_url(home_url('/about-us/'));
	ob_start();
	?>
	<nav class="indus-nav" aria-label="Primary">
		<a class="indus-nav__brand" href="<?php echo $home; ?>">
			<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<path d="M24 4C24 4 10 18 10 28a14 14 0 0028 0C38 18 24 4 24 4z" fill="#0D6EFD"/>
				<path d="M24 34a6 6 0 01-6-6c0-3 6-10 6-10s6 7 6 10a6 6 0 01-6 6z" fill="#EAF7FF" opacity=".9"/>
			</svg>
			<span>Indus Water</span>
		</a>
		<button class="indus-nav__toggle" type="button" aria-label="Toggle menu"><span></span><span></span><span></span></button>
		<ul class="indus-nav__links">
			<li><a href="<?php echo $home; ?>">Home</a></li>
			<li><a href="<?php echo $about; ?>">About Us</a></li>
			<li><a href="<?php echo $shop; ?>">Shop</a></li>
			<li><a href="<?php echo $cart; ?>">Cart</a></li>
			<li><a href="<?php echo $blog; ?>">Blog</a></li>
		</ul>
		<div class="indus-nav__cta-wrap">
			<a class="indus-nav__cta" href="tel:+919876543210">Contact Us</a>
		</div>
	</nav>
	<?php
	return ob_get_clean();
});

add_shortcode('indus_blog_cards', function () {
	$q = new WP_Query([
		'post_type' => 'post',
		'posts_per_page' => 3,
		'post_status' => 'publish',
		'post__in' => [30, 31, 32],
		'orderby' => 'post__in',
	]);
	ob_start();
	echo '<div class="indus-blog-grids">';
	while ($q->have_posts()) {
		$q->the_post();
		$thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: '';
		echo '<div class="indus-blog-grid">';
		echo '<article class="indus-blog-card">';
		if ($thumb) echo '<img src="'.esc_url($thumb).'" alt="'.esc_attr(get_the_title()).'">';
		echo '<div class="indus-blog-card__body"><h3><a class="title-link" href="'.esc_url(get_permalink()).'">'.esc_html(get_the_title()).'</a></h3>';
		echo '<p>'.esc_html(wp_trim_words(get_the_excerpt() ?: get_the_content(), 18)).'</p>';
		echo '<a class="indus-btn" href="'.esc_url(get_permalink()).'">Read Article</a></div></article>';
		echo '</div>';
	}
	wp_reset_postdata();
	echo '</div>';
	return ob_get_clean();
});

add_shortcode('indus_product_cards', function () {
	if (!function_exists('wc_get_products')) return '';
	$products = wc_get_products(['status'=>'publish','limit'=>4,'orderby'=>'date','order'=>'ASC']);
	ob_start();
	echo '<div class="indus-product-grid">';
	foreach ($products as $product) {
		$img = wp_get_attachment_image_url($product->get_image_id(), 'medium_large');
		echo '<div class="indus-product-card">';
		if ($img) echo '<img src="'.esc_url($img).'" alt="'.esc_attr($product->get_name()).'">';
		echo '<div class="indus-product-card__body"><h3>'.esc_html($product->get_name()).'</h3>';
		echo '<div class="indus-price">'.$product->get_price_html().'</div>';
		echo '<a class="indus-btn" href="'.esc_url($product->add_to_cart_url()).'">Add to Cart</a></div></div>';
	}
	echo '</div>';
	return ob_get_clean();
});

add_shortcode('indus_footer', function () {
	ob_start();
	?>
	<div class="indus-footer" style="color:#cbd5e1;">
		<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:32px;">
			<div>
				<div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;color:#fff;font-family:Poppins,sans-serif;font-weight:700;font-size:1.2rem;">
					<svg width="32" height="32" viewBox="0 0 48 48" aria-hidden="true"><path d="M24 4C24 4 10 18 10 28a14 14 0 0028 0C38 18 24 4 24 4z" fill="#3FA9F5"/></svg>
					Indus Water
				</div>
				<p>Premium water treatment solutions for homes and businesses across India.</p>
				<div class="indus-social" style="margin-top:16px;">
					<a href="#" aria-label="Facebook">f</a>
					<a href="#" aria-label="Instagram">ig</a>
					<a href="#" aria-label="LinkedIn">in</a>
				</div>
			</div>
			<div>
				<strong style="color:#fff;display:block;margin-bottom:12px;">Quick Links</strong>
				<p><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></p>
				<p><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a></p>
				<p><a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">Shop</a></p>
				<p><a href="<?php echo esc_url(get_permalink((int) get_option('page_for_posts')) ?: home_url('/blog/')); ?>">Blog</a></p>
			</div>
			<div>
				<strong style="color:#fff;display:block;margin-bottom:12px;">Services</strong>
				<p>Residential RO Systems</p>
				<p>Industrial RO Plants</p>
				<p>Water Softeners</p>
				<p>AMC Maintenance</p>
			</div>
			<div>
				<strong style="color:#fff;display:block;margin-bottom:12px;">Contact</strong>
				<p>Email: <a href="mailto:hello@induswater.local">hello@induswater.local</a></p>
				<p>Phone: <a href="tel:+919876543210">+91 98765 43210</a></p>
				<p>Address: 12 Clean Water Avenue, Mumbai, India</p>
			</div>
		</div>
		<p style="margin-top:40px;padding-top:20px;border-top:1px solid rgba(255,255,255,.12);font-size:14px;">&copy; <?php echo date('Y'); ?> Indus Water. All rights reserved.</p>
	</div>
	<style>@media(max-width:767px){.indus-footer>div{grid-template-columns:1fr!important}}</style>
	<?php
	return ob_get_clean();
});
