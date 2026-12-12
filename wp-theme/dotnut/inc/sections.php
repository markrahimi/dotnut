<?php
/**
 * Section registry — the single source for every page section.
 *
 * Each section has a template in template-parts/sections/{slug}.php and a
 * field schema. The schema drives three things:
 *  1. the Elementor widget controls (inc/elementor),
 *  2. the defaults (the original Dot Nut content),
 *  3. the no-Elementor fallback render of imported pages.
 *
 * Field format: key => array( type, label, default [, extra] )
 * Types: text, textarea, url, image, select, switch, number, repeater, product_cat.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * All sections.
 */
function dn_sections() {
	static $s = null;
	if ( null !== $s ) {
		return $s;
	}
	$values_rows = array(
		array( 'title' => '100% Natural', 'text' => 'Only pure nuts.', 'color' => 'green' ),
		array( 'title' => 'No Additives', 'text' => 'Nothing artificial.', 'color' => 'amber' ),
		array( 'title' => 'Rich in Nutrients', 'text' => 'Goodness in every bite.', 'color' => 'purple' ),
		array( 'title' => 'Made with Love', 'text' => 'For you and the planet.', 'color' => 'red' ),
	);
	$value_fields = array(
		'title' => array( 'text', 'Title' ),
		'text'  => array( 'text', 'Text' ),
		'color' => array( 'select', 'Colour', 'green', array( 'options' => array( 'green' => 'Green', 'amber' => 'Amber', 'purple' => 'Purple', 'red' => 'Red' ) ) ),
	);

	$s = array(

		/* ================= HOME ================= */
		'home-hero'          => array(
			'title'  => 'Home — Logo hero',
			'icon'   => 'eicon-logo',
			'fields' => array(
				'tagline' => array( 'text', 'Tagline', 'Taste it once, nothing else will ever compare!' ),
				'cue'     => array( 'text', 'Scroll cue label', 'Scroll' ),
				'cue_url' => array( 'url', 'Scroll cue link', '#range' ),
			),
		),
		'home-range'         => array(
			'title'  => 'Home — Wholesale / Retail',
			'icon'   => 'eicon-columns',
			'fields' => array(
				'w_chip'   => array( 'text', 'Wholesale chip', 'For business' ),
				'w_title'  => array( 'text', 'Wholesale title', 'Wholesale' ),
				'w_sub'    => array( 'text', 'Wholesale subtitle', 'Bulk packs for your business' ),
				'w_btn'    => array( 'text', 'Wholesale button', 'Wholesale enquiries' ),
				'w_url'    => array( 'url', 'Wholesale button link', '{wholesale}#enquiry' ),
				'w_img'    => array( 'image', 'Wholesale image', 'images/range-wholesale.webp' ),
				'w_imgurl' => array( 'url', 'Wholesale image link', '{wholesale}' ),
				'r_chip'   => array( 'text', 'Retail chip', 'For home' ),
				'r_title'  => array( 'text', 'Retail title', 'Retail' ),
				'r_sub'    => array( 'text', 'Retail subtitle', 'Everyday favourites for home' ),
				'r_btn'    => array( 'text', 'Retail button', 'Explore the range' ),
				'r_url'    => array( 'url', 'Retail button link', '{retail}#range' ),
				'r_img'    => array( 'image', 'Retail image', 'images/range-retail.webp' ),
				'r_imgurl' => array( 'url', 'Retail image link', '{retail}' ),
			),
		),
		'home-promise'       => array(
			'title'  => 'Home — Promise + ribbons',
			'icon'   => 'eicon-check-circle',
			'fields' => array(
				'items'        => array( 'repeater', 'Values', $values_rows, $value_fields ),
				'show_ribbons' => array( 'switch', 'Show ribbons', 'yes' ),
				'ribbon_back'  => array( 'textarea', 'Back ribbon (one per line, empty = theme setting)', '' ),
				'ribbon_front' => array( 'textarea', 'Front ribbon (one per line, empty = theme setting)', '' ),
			),
		),
		'home-story'         => array(
			'title'  => 'Home — Our Story (horizontal)',
			'icon'   => 'eicon-slider-push',
			'fields' => array(
				'eyebrow'  => array( 'text', 'Eyebrow', 'From Kerman to Australia' ),
				'title'    => array( 'text', 'Title', 'Our Story' ),
				'from'     => array( 'text', 'Progress start label', 'Kerman' ),
				'to'       => array( 'text', 'Progress end label', 'Australia' ),
				'chapters' => array(
					'repeater',
					'Chapters',
					array(
						array( 'image' => 'images/story/01-kerman.webp', 'title' => 'Rooted in Kerman', 'text' => 'Our story begins in Kerman, Iran — one of the world’s finest pistachio regions. Growing up surrounded by orchards, we learned early what real quality tastes like.', 'alt' => 'Pencil sketch of pistachio orchards in Kerman with a bowl of pistachios' ),
						array( 'image' => 'images/story/02-home.webp', 'title' => 'Inspired by home', 'text' => 'Our founder’s first inspiration came from his mother’s baking. The cookies she made with love became a tradition — and a memory that stayed for life.', 'alt' => 'Pencil sketch of a mother and son baking cookies together' ),
						array( 'image' => 'images/story/03-market.webp', 'title' => 'A small start, a big response', 'text' => 'In Canberra, Azar Dokht Persian Bakery began as a weekend stall at the Old Bus Depot Markets. Our cookies sold out — again and again.', 'alt' => 'Pencil sketch of the Azar Dokht Persian Bakery market stall in Canberra' ),
						array( 'image' => 'images/story/04-shipment.webp', 'title' => 'One question changed everything', 'text' => '“Where do you get your pistachios?” A simple question to a supplier showed us importing from Iran was possible. Months of research later, our first shipment arrived — and Dot Nut began.', 'alt' => 'Pencil sketch of a shipping container being unloaded next to import documents' ),
						array( 'image' => 'images/story/05-paste.webp', 'title' => 'Raising the standard', 'text' => 'We found a gap in Australia — especially in pistachio paste — so we made our own: premium Iranian pistachios, pure, with no additives. Bakers and chocolatiers taste the difference instantly.', 'alt' => 'Pencil sketch of a bowl of pistachios beside a jar of pure pistachio paste' ),
						array( 'image' => 'images/story/06-australia.webp', 'title' => 'From Kerman to Australia', 'text' => 'From a mother’s baking to a thriving Australian business, Dot Nut is how we share the pistachios we grew up with — connecting our heritage with the place we now call home.', 'alt' => 'Pencil sketch of a pistachio branch with a dotted path to a map of Australia' ),
					),
					array(
						'image' => array( 'image', 'Sketch' ),
						'alt'   => array( 'text', 'Image description' ),
						'title' => array( 'text', 'Title' ),
						'text'  => array( 'textarea', 'Text' ),
					),
				),
			),
		),
		'home-friends'       => array(
			'title'  => 'Home — Meet the friends',
			'icon'   => 'eicon-person',
			'fields' => array(
				'title'    => array( 'text', 'Title', 'Meet Dot’s' ),
				'title_2'  => array( 'text', 'Title (accent)', 'Best Friends!' ),
				'lead'     => array( 'textarea', 'Lead', 'Each nut has its own superpower! Together, they bring natural energy, great taste, and lots of fun to your everyday.' ),
				'link'     => array( 'text', 'Link label', 'Learn more about us' ),
				'link_url' => array( 'url', 'Link', '{about}' ),
				'friends'  => array(
					'repeater',
					'Characters',
					array(
						array( 'image' => 'images/friends/pistachio.webp', 'name' => 'Pistachio', 'tag' => 'The cheerful one. Full of color and life!' ),
						array( 'image' => 'images/friends/almond.webp', 'name' => 'Almond', 'tag' => 'The strong one. Packed with protein!' ),
						array( 'image' => 'images/friends/fig.webp', 'name' => 'Fig', 'tag' => 'The sweet one. Bouncy and full of energy!' ),
					),
					array(
						'image' => array( 'image', 'Image' ),
						'name'  => array( 'text', 'Name' ),
						'tag'   => array( 'text', 'Tagline' ),
					),
				),
			),
		),
		'home-products'      => array(
			'title'  => 'Home — Product range (live products)',
			'icon'   => 'eicon-products',
			'fields' => array(
				'eyebrow' => array( 'text', 'Eyebrow', 'Our range' ),
				'title'   => array( 'text', 'Title', 'Pure pistachio,' ),
				'title_2' => array( 'text', 'Title (accent)', 'every size.' ),
				'tab1'    => array( 'text', 'Tab 1 label', 'Wholesale' ),
				'tab1_sm' => array( 'text', 'Tab 1 small', 'For business' ),
				'cat1'    => array( 'product_cat', 'Tab 1 category', 'wholesale' ),
				'tab2'    => array( 'text', 'Tab 2 label', 'Retail' ),
				'tab2_sm' => array( 'text', 'Tab 2 small', 'For home' ),
				'cat2'    => array( 'product_cat', 'Tab 2 category', 'retail' ),
				'limit'   => array( 'number', 'Products per tab', 12 ),
			),
		),
		'home-cta'           => array(
			'title'  => 'Home — CTA banner',
			'icon'   => 'eicon-call-to-action',
			'fields' => array(
				'title'   => array( 'textarea', 'Title', "One Bite,\nPure Joy!" ),
				'text'    => array( 'text', 'Text', 'Real ingredients. Real taste. Real energy for your day.' ),
				'btn'     => array( 'text', 'Button', 'Discover the Taste' ),
				'btn_url' => array( 'url', 'Button link', '#range' ),
				'img1'    => array( 'image', 'Character 1', 'images/friends/cta-pistachio.webp' ),
				'img2'    => array( 'image', 'Character 2', 'images/friends/cta-almond.webp' ),
				'img3'    => array( 'image', 'Character 3', 'images/friends/cta-fig.webp' ),
			),
		),

		/* ================= SHARED ================= */
		'ribbons'            => array(
			'title'  => 'Ribbons band',
			'icon'   => 'eicon-animation-text',
			'fields' => array(
				'back'  => array( 'textarea', 'Back ribbon (one per line, empty = theme setting)', '' ),
				'front' => array( 'textarea', 'Front ribbon (one per line, empty = theme setting)', '' ),
			),
		),
		'image-banner'       => array(
			'title'  => 'Image banner (full artwork)',
			'icon'   => 'eicon-image',
			'fields' => array(
				'image' => array( 'image', 'Artwork', 'images/retail-banner.webp' ),
				'url'   => array( 'url', 'Link', '#range' ),
				'label' => array( 'text', 'Accessible label', 'Good nuts. Great company. Nut spreads and slivered pistachios for your pantry — shop the range' ),
			),
		),
		'banner-slider'      => array(
			'title'  => 'Banner slider (artwork)',
			'icon'   => 'eicon-slides',
			'fields' => array(
				'slides' => array(
					'repeater',
					'Slides',
					array(
						array( 'image' => 'images/slide-previous-batch.webp', 'url' => '#enquiry', 'bg' => '#f3efdc', 'label' => 'Available to order: pistachio paste and slivered pistachios from our previous production batch — enquire now' ),
						array( 'image' => 'images/slide-wholesale.webp', 'url' => '#range', 'bg' => '#f6e7dd', 'label' => 'Wholesale: bulk packs for your business — see the range' ),
					),
					array(
						'image' => array( 'image', 'Artwork' ),
						'url'   => array( 'url', 'Link' ),
						'bg'    => array( 'color', 'Background (letterbox)' ),
						'label' => array( 'text', 'Accessible label' ),
					),
				),
				'interval' => array( 'number', 'Autoplay (seconds)', 6.5 ),
			),
		),
		'page-hero'          => array(
			'title'  => 'Page hero (green, with products)',
			'icon'   => 'eicon-header',
			'fields' => array(
				'chip'     => array( 'text', 'Chip', 'For home' ),
				'title'    => array( 'text', 'Title', 'Retail' ),
				'sub'      => array( 'textarea', 'Subtitle', "Everyday favourites for home.\nReal nuts. Nothing fake." ),
				'btn1'     => array( 'text', 'Button 1', 'Shop the range' ),
				'btn1_url' => array( 'url', 'Button 1 link', '#range' ),
				'btn2'     => array( 'text', 'Button 2', 'Our story' ),
				'btn2_url' => array( 'url', 'Button 2 link', '{home}#story' ),
				'img_back' => array( 'image', 'Product (back)', 'images/cutouts/jar-slivered.webp' ),
				'img_left' => array( 'image', 'Product (left)', 'images/cutouts/jar-pistachio-spread.webp' ),
				'img_right'=> array( 'image', 'Product (right)', 'images/cutouts/jar-almond-coconut.webp' ),
				'badge_1'  => array( 'text', 'Badge small top', 'No' ),
				'badge_2'  => array( 'text', 'Badge big', 'Fillers' ),
				'badge_3'  => array( 'text', 'Badge small bottom', 'Nothing fake' ),
				'ghost'    => array( 'text', 'Ghost word', 'NUT' ),
			),
		),
		'product-grid'       => array(
			'title'  => 'Shop grid — retail cards (live products)',
			'icon'   => 'eicon-products',
			'fields' => array(
				'anchor'   => array( 'text', 'Section ID', 'range' ),
				'eyebrow'  => array( 'text', 'Eyebrow', 'Our range' ),
				'title'    => array( 'text', 'Title', 'Pure pistachio,' ),
				'title_2'  => array( 'text', 'Title (accent)', 'every jar.' ),
				'category' => array( 'product_cat', 'Category', 'retail' ),
				'filters'  => array( 'switch', 'Show filter tabs (sub-categories)', 'yes' ),
				'sort'     => array( 'switch', 'Show sort menu', 'yes' ),
				'limit'    => array( 'number', 'Max products', 24 ),
			),
		),
		'bulk-grid'          => array(
			'title'  => 'Shop grid — wholesale cards (live products)',
			'icon'   => 'eicon-gallery-grid',
			'fields' => array(
				'anchor'   => array( 'text', 'Section ID', 'range' ),
				'eyebrow'  => array( 'text', 'Eyebrow', 'Our wholesale range' ),
				'title'    => array( 'text', 'Title', 'Bulk packs,' ),
				'title_2'  => array( 'text', 'Title (accent)', 'built for business.' ),
				'category' => array( 'product_cat', 'Category', 'wholesale' ),
				'filters'  => array( 'switch', 'Show filter tabs (sub-categories)', 'yes' ),
				'limit'    => array( 'number', 'Max products', 24 ),
				'quote_url'=> array( 'url', 'Quote button link', '#enquiry' ),
				'custom'   => array( 'switch', 'Show “custom size” card', 'yes' ),
				'c_title'  => array( 'text', 'Custom card title', 'Need a different' ),
				'c_title2' => array( 'text', 'Custom card title (accent)', 'size or blend?' ),
				'c_text'   => array( 'textarea', 'Custom card text', 'Tell us what your kitchen needs. We will put together a quote for custom quantities and regular supply.' ),
				'c_btn'    => array( 'text', 'Custom card button', 'Talk to our team' ),
				'c_url'    => array( 'url', 'Custom card link', '#enquiry' ),
			),
		),
		'values-strip'       => array(
			'title'  => 'Values strip',
			'icon'   => 'eicon-check',
			'fields' => array(
				'items' => array( 'repeater', 'Values', $values_rows, $value_fields ),
			),
		),
		'compare'            => array(
			'title'  => 'Compare two products',
			'icon'   => 'eicon-table',
			'fields' => array(
				'eyebrow' => array( 'text', 'Eyebrow', 'Which spread is for you?' ),
				'title'   => array( 'text', 'Title', 'Pure or' ),
				'title_2' => array( 'text', 'Title (accent)', 'lightly sweet?' ),
				'items'   => array(
					'repeater',
					'Products',
					array(
						array( 'product' => 'pistachio-spread', 'rows' => "Pistachio | 100%\nAdded sugar | None\nSize | 250 g\nTaste | Pure, nutty, intense" ),
						array( 'product' => 'sweet-pistachio', 'rows' => "Pistachio | 70%\nAdded sugar | Yes\nSize | 250 g\nTaste | Smooth, rich, lightly sweet" ),
					),
					array(
						'product' => array( 'text', 'Product slug' ),
						'rows'    => array( 'textarea', 'Rows (Label | Value per line)' ),
					),
				),
			),
		),
		'biz-banner'         => array(
			'title'  => 'Business banner (purple strip)',
			'icon'   => 'eicon-info-box',
			'fields' => array(
				'title'   => array( 'text', 'Title', 'Buying for a business?' ),
				'text'    => array( 'text', 'Text', 'Bulk pistachio paste, kernels and slivers in 4.5 kg to 20 kg packs.' ),
				'btn'     => array( 'text', 'Button', 'See wholesale' ),
				'btn_url' => array( 'url', 'Button link', '{wholesale}' ),
			),
		),

		/* ================= WHOLESALE ================= */
		'wholesale-enquiry'  => array(
			'title'  => 'Wholesale enquiry form',
			'icon'   => 'eicon-form-horizontal',
			'fields' => array(
				'anchor'  => array( 'text', 'Section ID', 'enquiry' ),
				'eyebrow' => array( 'text', 'Eyebrow', 'Wholesale enquiries' ),
				'title'   => array( 'text', 'Title', 'Let’s talk' ),
				'title_2' => array( 'text', 'Title (accent)', 'bulk.' ),
				'text'    => array( 'textarea', 'Text', 'Bakers, chocolatiers, cafés and retailers — send us your details and we will get back to you with a quote.' ),
				'based'   => array( 'text', 'Based in', 'Canberra, ACT' ),
				'types'   => array( 'textarea', 'Business types (one per line)', "Bakery\nChocolatier\nCafé / restaurant\nGelato / ice cream\nRetailer / grocer\nDistributor\nOther" ),
				'volumes' => array( 'textarea', 'Monthly volumes (one per line)', "Under 20 kg\n20–100 kg\n100–500 kg\n500 kg+" ),
				'category'=> array( 'product_cat', 'Products to list', 'wholesale' ),
				'button'  => array( 'text', 'Button', 'Submit enquiry' ),
				'note'    => array( 'text', 'Note', 'We usually reply within 1–2 business days.' ),
			),
		),
		'trust-bar'          => array(
			'title'  => 'Trust bar',
			'icon'   => 'eicon-check-circle-o',
			'fields' => array(
				'items' => array(
					'repeater',
					'Items',
					array(
						array( 'title' => 'From Kerman, Iran', 'text' => 'Product of Iran' ),
						array( 'title' => '100% Natural', 'text' => 'No fillers, nothing fake' ),
						array( 'title' => 'No additives', 'text' => 'Pure nuts only' ),
						array( 'title' => '4.5 kg – 20 kg', 'text' => 'Bulk pack sizes' ),
					),
					array(
						'title' => array( 'text', 'Title' ),
						'text'  => array( 'text', 'Text' ),
					),
				),
			),
		),
		'steps'              => array(
			'title'  => 'Steps',
			'icon'   => 'eicon-number-field',
			'fields' => array(
				'eyebrow' => array( 'text', 'Eyebrow', 'How wholesale works' ),
				'title'   => array( 'text', 'Title', 'Three simple steps.' ),
				'items'   => array(
					'repeater',
					'Steps',
					array(
						array( 'title' => 'Send an enquiry', 'text' => 'Tell us the products and quantities you need using the form below.' ),
						array( 'title' => 'Get your quote', 'text' => 'We reply with pricing, pack options and delivery details for your business.' ),
						array( 'title' => 'Confirm & receive', 'text' => 'Approve the quote and your order is packed and shipped to you.' ),
					),
					array(
						'title' => array( 'text', 'Title' ),
						'text'  => array( 'textarea', 'Text' ),
					),
				),
			),
		),

		/* ================= ABOUT ================= */
		'about-hero'         => array(
			'title'  => 'About — Hero (Kerman → Canberra)',
			'icon'   => 'eicon-map-pin',
			'fields' => array(
				'eyebrow'  => array( 'text', 'Eyebrow', 'Our story' ),
				'title'    => array( 'text', 'Title', 'From Kerman' ),
				'title_2'  => array( 'text', 'Title (accent)', 'to Australia.' ),
				'lead'     => array( 'textarea', 'Lead', 'A family story of pistachios, quality and home. We grew up among the orchards of Kerman — and we brought the best of them to Australian kitchens.' ),
				'btn1'     => array( 'text', 'Button 1', 'Read our story' ),
				'btn1_url' => array( 'url', 'Button 1 link', '#journey' ),
				'btn2'     => array( 'text', 'Button 2', 'Shop products' ),
				'btn2_url' => array( 'url', 'Button 2 link', '{retail}' ),
				'from_1'   => array( 'text', 'Stamp 1 top', 'Iran' ),
				'from_2'   => array( 'text', 'Stamp 1 name', 'Kerman' ),
				'from_3'   => array( 'text', 'Stamp 1 bottom', 'Pistachio country' ),
				'to_1'     => array( 'text', 'Stamp 2 top', 'Australia' ),
				'to_2'     => array( 'text', 'Stamp 2 name', 'Canberra' ),
				'to_3'     => array( 'text', 'Stamp 2 bottom', 'Our home now' ),
				'traveller'=> array( 'image', 'Travelling character', 'images/friends/cta-pistachio.webp' ),
			),
		),
		'about-founders'     => array(
			'title'  => 'About — Founders',
			'icon'   => 'eicon-person',
			'fields' => array(
				'photo'     => array( 'image', 'Main photo', 'images/about/founders.webp' ),
				'photo_cap' => array( 'text', 'Main caption', 'Radmehr & Kiana' ),
				'photo_alt' => array( 'text', 'Main photo description', 'Radmehr and Kiana, the founders of Dot Nut' ),
				'side'      => array( 'image', 'Side photo', 'images/story/01-kerman.webp' ),
				'side_cap'  => array( 'text', 'Side caption', 'Kerman' ),
				'eyebrow'   => array( 'text', 'Eyebrow', 'Meet the founders' ),
				'title'     => array( 'text', 'Title', 'A Kerman kid who' ),
				'title_2'   => array( 'text', 'Title (accent)', 'knows his pistachios.' ),
				'text'      => array( 'textarea', 'Text (blank line = new paragraph)', "Radmehr, our founder, comes from Kerman — the heart of Iran’s pistachio country and the place most of its pistachio exports come from. He grew up knowing exactly what a great pistachio looks, smells and tastes like.\n\nIn Australia he noticed something missing: truly high-quality pistachios and pistachio products were hard to find. So he decided to bring the very best from Kerman to Australia." ),
			),
		),
		'about-journey'      => array(
			'title'  => 'About — Journey',
			'icon'   => 'eicon-time-line',
			'fields' => array(
				'anchor'  => array( 'text', 'Section ID', 'journey' ),
				'eyebrow' => array( 'text', 'Eyebrow', 'The journey' ),
				'title'   => array( 'text', 'Title', 'How Dot Nut' ),
				'title_2' => array( 'text', 'Title (accent)', 'began.' ),
				'items'   => array(
					'repeater',
					'Steps',
					array(
						array( 'title' => 'Rooted in Kerman', 'text' => 'Growing up among Kerman’s orchards taught us what real quality tastes like.' ),
						array( 'title' => 'A gap in Australia', 'text' => 'Premium pistachios — and pure pistachio paste — were hard to find here.' ),
						array( 'title' => 'Bringing the best', 'text' => 'We started importing top-grade Iranian pistachios and making pure products.' ),
						array( 'title' => 'Side by side', 'text' => 'Radmehr and Kiana run Dot Nut together, from tastings to every new idea.' ),
						array( 'title' => 'What’s next', 'text' => 'New products, new partners — and more Kerman goodness for Aussie kitchens.' ),
					),
					array(
						'title' => array( 'text', 'Title' ),
						'text'  => array( 'textarea', 'Text' ),
					),
				),
			),
		),
		'about-two'          => array(
			'title'  => 'About — Two people',
			'icon'   => 'eicon-heart',
			'fields' => array(
				'eyebrow' => array( 'text', 'Eyebrow', 'Built by two' ),
				'title'   => array( 'text', 'Title', 'Two people,' ),
				'title_2' => array( 'text', 'Title (accent)', 'one big idea.' ),
				'text'    => array( 'textarea', 'Text', 'Behind every jar is a team of two. Kiana has been by Radmehr’s side from the very first shipment — tasting, packing, planning and dreaming up what Dot Nut can become next. They build this brand together, every single day.' ),
				'photo'   => array( 'image', 'Photo', 'images/about/couple.webp' ),
				'alt'     => array( 'text', 'Photo description', 'Radmehr and Kiana at the Dot Nut market stall' ),
				'name1'   => array( 'text', 'Name 1', 'Radmehr' ),
				'role1'   => array( 'text', 'Role 1', 'Founder' ),
				'name2'   => array( 'text', 'Name 2', 'Kiana' ),
				'role2'   => array( 'text', 'Role 2', 'Partner in everything' ),
			),
		),
		'about-markets'      => array(
			'title'  => 'About — Markets (awning + polaroids)',
			'icon'   => 'eicon-gallery-masonry',
			'fields' => array(
				'awning'  => array( 'switch', 'Show awning', 'yes' ),
				'eyebrow' => array( 'text', 'Eyebrow', 'Where it all started' ),
				'title'   => array( 'text', 'Title', 'Find us at' ),
				'title_2' => array( 'text', 'Title (accent)', 'the markets' ),
				'sub'     => array( 'textarea', 'Subtitle', 'Our first customers met us at a weekend stall in Canberra. We still love talking pistachios face to face.' ),
				'sign_1'  => array( 'text', 'Sign line 1', 'Pistachio' ),
				'sign_2'  => array( 'text', 'Sign line 2', 'tasting today' ),
				'photos'  => array(
					'repeater',
					'Photos',
					array(
						array( 'image' => 'images/about/market-stall.webp', 'caption' => 'Market stall', 'alt' => 'Market stall — Dot Nut table, full of jars' ),
						array( 'image' => 'images/about/market-tasting.webp', 'caption' => 'Tasting', 'alt' => 'Tasting — Customers trying the spread' ),
						array( 'image' => 'images/about/market-founders.webp', 'caption' => 'Behind the stall', 'alt' => 'Behind the stall — Radmehr & Kiana at work' ),
						array( 'image' => 'images/story/03-market.webp', 'caption' => 'Old Bus Depot', 'alt' => 'Old Bus Depot — Canberra markets' ),
					),
					array(
						'image'   => array( 'image', 'Photo' ),
						'caption' => array( 'text', 'Caption' ),
						'alt'     => array( 'text', 'Description' ),
					),
				),
			),
		),
		'about-values'       => array(
			'title'  => 'About — Values',
			'icon'   => 'eicon-bullet-list',
			'fields' => array(
				'eyebrow' => array( 'text', 'Eyebrow', 'What we stand for' ),
				'items'   => array( 'repeater', 'Values', $values_rows, $value_fields ),
			),
		),
		'about-cta'          => array(
			'title'  => 'About — CTA with products',
			'icon'   => 'eicon-call-to-action',
			'fields' => array(
				'eyebrow'  => array( 'text', 'Eyebrow', 'Taste the story' ),
				'title'    => array( 'text', 'Title', 'From our orchards' ),
				'title_2'  => array( 'text', 'Title (accent)', 'to your kitchen.' ),
				'btn1'     => array( 'text', 'Button 1', 'Shop retail' ),
				'btn1_url' => array( 'url', 'Button 1 link', '{retail}' ),
				'btn2'     => array( 'text', 'Button 2', 'Wholesale' ),
				'btn2_url' => array( 'url', 'Button 2 link', '{wholesale}' ),
				'images'   => array(
					'repeater',
					'Products',
					array(
						array( 'image' => 'images/cutouts/jar-slivered.webp' ),
						array( 'image' => 'images/cutouts/jar-pistachio-spread.webp' ),
						array( 'image' => 'images/cutouts/jar-almond-coconut.webp' ),
						array( 'image' => 'images/cutouts/bulk-roasted-pail.webp' ),
					),
					array( 'image' => array( 'image', 'Product cut-out' ) ),
				),
			),
		),

		/* ================= CONTACT ================= */
		'contact-hero'       => array(
			'title'  => 'Contact — Hero (postcard)',
			'icon'   => 'eicon-envelope',
			'fields' => array(
				'eyebrow'  => array( 'text', 'Eyebrow', 'Contact us' ),
				'title'    => array( 'text', 'Title', 'Let’s crack' ),
				'title_2'  => array( 'text', 'Title (accent)', 'a conversation.' ),
				'lead'     => array( 'textarea', 'Lead', 'Questions about a jar, a bulk order, a market stall or a collab idea? We’re a small family team in Canberra and every message is read by a real person.' ),
				'btn1'     => array( 'text', 'Button 1', 'Send a message' ),
				'btn1_url' => array( 'url', 'Button 1 link', '#write' ),
				'btn2'     => array( 'text', 'Button 2 (calls the AU number)', 'Call us' ),
				'card_hi'  => array( 'textarea', 'Postcard greeting', "Salam\n& G’day!" ),
				'card_sign'=> array( 'text', 'Postcard signature', '— the Dot Nut team' ),
				'stamp'    => array( 'text', 'Stamp text', 'Just nut' ),
				'pm_1'     => array( 'text', 'Postmark top', 'Kingston' ),
				'pm_2'     => array( 'text', 'Postmark bottom', 'ACT 2604' ),
				'friend'   => array( 'image', 'Character', 'images/friends/cta-pistachio.webp' ),
			),
		),
		'contact-channels'   => array(
			'title'  => 'Contact — Channel cards',
			'icon'   => 'eicon-call-to-action',
			'fields' => array(
				'email_hint' => array( 'text', 'Email hint', 'Best for orders, quotes and anything with details.' ),
				'au_hint'    => array( 'text', 'Australia hint', 'Canberra · Australian Eastern Time.' ),
				'dubai_hint' => array( 'text', 'Dubai hint', 'For our partners in the Middle East.' ),
				'ig_hint'    => array( 'text', 'Instagram hint', 'Recipes, market days and new batches.' ),
			),
		),
		'contact-form'       => array(
			'title'  => 'Contact — Form + addresses',
			'icon'   => 'eicon-form-horizontal',
			'fields' => array(
				'anchor'   => array( 'text', 'Section ID', 'write' ),
				'eyebrow'  => array( 'text', 'Eyebrow', 'Write to us' ),
				'title'    => array( 'text', 'Title', 'Drop us' ),
				'title_2'  => array( 'text', 'Title (accent)', 'a line.' ),
				'topics'   => array( 'textarea', 'Topics (one per line)', "General question\nRetail order\nWholesale\nMarkets & events\nCollab / media" ),
				'button'   => array( 'text', 'Button', 'Send message' ),
				'note'     => array( 'text', 'Note under button', 'We read every message and usually reply within 1–2 business days.' ),
				'side_eb'  => array( 'text', 'Panel eyebrow', 'Find us' ),
				'side_t'   => array( 'text', 'Panel title', 'Where we are' ),
				'promise1' => array( 'text', 'Promise 1 big', '1–2 days' ),
				'promise1s'=> array( 'text', 'Promise 1 small', 'usual reply time' ),
				'promise2' => array( 'text', 'Promise 2 big', 'Real people' ),
				'promise2s'=> array( 'text', 'Promise 2 small', 'no bots, no call centre' ),
				'friend'   => array( 'image', 'Character', 'images/friends/cta-almond.webp' ),
			),
		),
		'contact-routes'     => array(
			'title'  => 'Contact — Quick routes',
			'icon'   => 'eicon-link',
			'fields' => array(
				'items' => array(
					'repeater',
					'Routes',
					array(
						array( 'image' => 'images/cutouts/bulk-roasted-pail.webp', 'title' => 'Wholesale quote', 'text' => 'Bulk paste, kernels, slivered & figs', 'url' => '{wholesale}#enquiry', 'style' => 'purple' ),
						array( 'image' => 'images/cutouts/jar-pistachio-spread.webp', 'title' => 'Shop the jars', 'text' => 'Build an order and we confirm by email', 'url' => '{retail}#range', 'style' => 'green' ),
						array( 'image' => 'images/friends/cta-fig.webp', 'title' => 'Our story', 'text' => 'From Kerman to Australia', 'url' => '{about}', 'style' => 'cream' ),
					),
					array(
						'image' => array( 'image', 'Image' ),
						'title' => array( 'text', 'Title' ),
						'text'  => array( 'text', 'Text' ),
						'url'   => array( 'url', 'Link' ),
						'style' => array( 'select', 'Style', 'purple', array( 'options' => array( 'purple' => 'Purple', 'green' => 'Green', 'cream' => 'Cream' ) ) ),
					),
				),
			),
		),
		'faq'                => array(
			'title'  => 'FAQ',
			'icon'   => 'eicon-accordion',
			'fields' => array(
				'anchor'  => array( 'text', 'Section ID', 'faq' ),
				'eyebrow' => array( 'text', 'Eyebrow', 'Good to know' ),
				'title'   => array( 'text', 'Title', 'Quick' ),
				'title_2' => array( 'text', 'Title (accent)', 'answers.' ),
				'sub'     => array( 'text', 'Subtitle', 'Can’t find what you need?' ),
				'sub_link'=> array( 'text', 'Subtitle link label', 'Send us a message' ),
				'sub_url' => array( 'url', 'Subtitle link', '{contact}#write' ),
				'items'   => array(
					'repeater',
					'Questions',
					array(
						array( 'q' => 'Can I buy online?', 'a' => 'Yes — add products to your cart and place your order. While prices are on request, we email you a confirmed price, availability and delivery before any payment is taken.' ),
						array( 'q' => 'Where do your pistachios come from?', 'a' => 'From Kerman, the heart of Iran’s pistachio country. Our founder grew up there and picks the product we bring to Australia.' ),
						array( 'q' => 'Do you supply businesses?', 'a' => 'Yes — bakeries, chocolatiers, cafés, gelato makers and retailers. Use the <a href="{wholesale}#enquiry">wholesale form</a> and tell us what you need and roughly how much.' ),
						array( 'q' => 'Roasted or raw?', 'a' => 'Our pistachio paste and kernels come roasted or raw. Choose the one you want on the product page.' ),
						array( 'q' => 'Where can I try before I buy?', 'a' => 'Come and say hello at our market stall in Canberra — we always have a tasting jar open. Follow us on Instagram for market dates.' ),
					),
					array(
						'q' => array( 'text', 'Question' ),
						'a' => array( 'textarea', 'Answer (links allowed)' ),
					),
				),
			),
		),

		/* ================= POLICIES ================= */
		'legal'              => array(
			'title'  => 'Policies (sections + side menu)',
			'icon'   => 'eicon-document-file',
			'fields' => array(
				'eyebrow' => array( 'text', 'Eyebrow', 'The fine print' ),
				'title'   => array( 'text', 'Title', 'Policies' ),
				'title_2' => array( 'text', 'Title (accent)', '& terms.' ),
				'notice'  => array( 'text', 'Notice (empty = hidden)', 'Draft for review — please have these checked before the shop goes live.' ),
				'toc_link'=> array( 'text', 'Side menu link label', 'Questions? Contact us' ),
				'toc_url' => array( 'url', 'Side menu link', '{contact}' ),
				'items'   => array(
					'repeater',
					'Sections',
					array(
						array( 'id' => 'terms', 'title' => 'Terms & conditions', 'body' => "This website is operated by Azardokht Pty Ltd, trading as Dot Nut, of Kingston ACT 2604, Australia. By placing an order you agree to these terms.\n\n### Orders & pricing\nPlacing an order on this website is a request to buy. While prices are shown as “on request”, our team confirms the price by email before any payment is taken. A contract is formed only when we confirm your order and you complete payment.\n\n### Payment\nCard payments are processed securely by Stripe. We never see or store your full card details.\n\n### Product information\nWe take care to describe our products accurately. Natural products can vary slightly in colour and texture from batch to batch. Always check the pack label for ingredients and allergen information.\n\n### Your rights\nNothing in these terms excludes, restricts or modifies any rights you have under the Australian Consumer Law." ),
						array( 'id' => 'shipping', 'title' => 'Shipping & returns', 'body' => "### Delivery\nDelivery options and costs are confirmed by email together with your order price. Wholesale orders are delivered on dates agreed with you.\n\n### Damaged or incorrect items\nIf something arrives damaged or isn’t what you ordered, contact us at info@dotnut.com.au with your order number and a photo and we’ll make it right.\n\n### Change of mind\nBecause our products are food, we can’t accept returns for change of mind once an order has been delivered, unless required by law." ),
						array( 'id' => 'privacy', 'title' => 'Privacy policy', 'body' => "We collect the details you give us — such as your name, email, phone and address — to process your orders, reply to your messages and, if you choose, send you news.\n\n### How we use your information\nWe use your details only to run our business with you. We don’t sell your personal information. We share it only with service providers who help us operate, such as our payment processor (Stripe) and delivery partners.\n\n### Cookies\nThis website uses essential cookies and local storage to remember your cart, favourites and login.\n\n### Access & correction\nYou can view and update your details in <a href=\"{account}\">My account</a>, or ask us to access or delete your information by emailing info@dotnut.com.au." ),
					),
					array(
						'id'    => array( 'text', 'Anchor ID' ),
						'title' => array( 'text', 'Title' ),
						'body'  => array( 'textarea', 'Text (### Sub-heading, blank line = paragraph)' ),
					),
				),
			),
		),
	);
	return apply_filters( 'dn_sections', $s );
}

/**
 * Default settings for a section.
 *
 * @param string $slug Section slug.
 */
function dn_section_defaults( $slug ) {
	$all = dn_sections();
	$out = array();
	if ( empty( $all[ $slug ] ) ) {
		return $out;
	}
	foreach ( $all[ $slug ]['fields'] as $key => $f ) {
		$out[ $key ] = isset( $f[2] ) ? $f[2] : '';
	}
	return $out;
}

/**
 * Normalise a settings value (Elementor arrays → plain values).
 *
 * @param mixed  $value Value.
 * @param string $type  Field type.
 */
function dn_normalise( $value, $type ) {
	if ( 'url' === $type && is_array( $value ) ) {
		return isset( $value['url'] ) ? $value['url'] : '';
	}
	if ( 'image' === $type && is_array( $value ) ) {
		if ( ! empty( $value['id'] ) ) {
			return array( 'id' => (int) $value['id'], 'url' => isset( $value['url'] ) ? $value['url'] : '' );
		}
		return isset( $value['url'] ) ? $value['url'] : '';
	}
	if ( 'switch' === $type ) {
		return 'yes' === $value || true === $value || '1' === $value || 1 === $value;
	}
	return $value;
}

/**
 * Render a section.
 *
 * @param string $slug     Section slug.
 * @param array  $settings Settings (missing keys fall back to defaults).
 */
function dn_section( $slug, $settings = array() ) {
	$all = dn_sections();
	if ( empty( $all[ $slug ] ) ) {
		return;
	}
	$data = array();
	foreach ( $all[ $slug ]['fields'] as $key => $f ) {
		$type  = $f[0];
		$value = array_key_exists( $key, (array) $settings ) && null !== $settings[ $key ] ? $settings[ $key ] : ( isset( $f[2] ) ? $f[2] : '' );
		if ( 'repeater' === $type ) {
			$rows = is_array( $value ) && $value ? $value : ( isset( $f[2] ) ? $f[2] : array() );
			$sub  = isset( $f[3] ) ? $f[3] : array();
			foreach ( $rows as $i => $row ) {
				foreach ( $sub as $sk => $sf ) {
					$rows[ $i ][ $sk ] = dn_normalise( isset( $row[ $sk ] ) ? $row[ $sk ] : ( isset( $sf[2] ) ? $sf[2] : '' ), $sf[0] );
				}
			}
			$value = $rows;
		} else {
			$value = dn_normalise( $value, $type );
		}
		$data[ $key ] = $value;
	}
	get_template_part( 'template-parts/sections/' . $slug, null, array( 's' => $data ) );
}

/**
 * Turn "### Heading / blank-line paragraphs" text into HTML.
 *
 * @param string $text Text.
 */
function dn_richtext( $text ) {
	$html = '';
	foreach ( preg_split( '/\n\s*\n/', trim( (string) $text ) ) as $block ) {
		$lines = preg_split( '/\n/', trim( $block ) );
		$first = array_shift( $lines );
		if ( 0 === strpos( $first, '### ' ) ) {
			$html .= '<h3>' . esc_html( substr( $first, 4 ) ) . '</h3>';
			if ( $lines ) {
				$html .= '<p>' . dn_kses( implode( '<br>', array_map( 'trim', $lines ) ) ) . '</p>';
			}
		} else {
			array_unshift( $lines, $first );
			$html .= '<p>' . dn_kses( implode( '<br>', array_map( 'trim', $lines ) ) ) . '</p>';
		}
	}
	return preg_replace_callback(
		'/(?<![:\w>"\/.@-])[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}(?![^<]*<\/a>)/i',
		fn( $m ) => '<a href="mailto:' . esc_attr( $m[0] ) . '">' . esc_html( $m[0] ) . '</a>',
		$html
	);
}

/**
 * Page layouts used by the importer and by the no-Elementor fallback.
 */
function dn_page_layouts() {
	return array(
		'home'      => array( 'home-hero', 'home-range', 'home-promise', 'home-story', 'home-friends', 'home-products', 'home-cta' ),
		'about'     => array( 'about-hero', 'about-founders', 'about-journey', 'about-two', 'about-markets', 'about-values', 'about-cta', 'ribbons' ),
		'contact'   => array( 'contact-hero', 'contact-channels', 'contact-form', 'contact-routes', 'faq', 'ribbons' ),
		'retail'    => array( 'page-hero', 'product-grid', 'values-strip', 'compare', 'biz-banner', 'ribbons', 'image-banner' ),
		'wholesale' => array( 'banner-slider', 'wholesale-enquiry', 'trust-bar', 'bulk-grid', 'steps', 'ribbons', 'image-banner' ),
		'legal'     => array( 'legal', 'ribbons' ),
	);
}

/**
 * Per-page overrides of section defaults (where one section is reused with different content).
 */
function dn_page_overrides() {
	return array(
		'wholesale' => array(
			'image-banner' => array(
				'image' => 'images/wholesale-end-banner.webp',
				'url'   => '#enquiry',
				'label' => 'Made for big batches: pistachio paste, kernels, slivers and dried figs — get bulk pricing',
			),
		),
	);
}
