/**
 * Property Carousel Shortcode - Dynamic Version
 * Usage: [property_carousel]
 *
 * Query: post_type = listing, featured = 1, *featured_sale_or_rental = "featured rental"
 * ACF Fields used: property_name, neighborhood, price, beds, baths, main_image
 */
function mazatlan_property_carousel_shortcode() {

    // ── Query ──────────────────────────────────────────────────────────────────
    $args = array(
        'post_type'      => 'listing',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => array(
            'relation' => 'AND',
            array(
                'key'     => 'featured',
                'value'   => '1',
                'compare' => '=',
            ),
            array(
                'key'     => '*featured_sale_or_rental',
                'value'   => 'featured rental',
                'compare' => '=',
            ),
        ),
    );

    $query = new WP_Query( $args );

    // Bail silently if nothing found
    if ( ! $query->have_posts() ) {
        return '';
    }

    // ── Build data array from posts ────────────────────────────────────────────
    $properties = array();

    while ( $query->have_posts() ) {
        $query->the_post();
        $post_id = get_the_ID();

        // ACF fields
        $property_name = get_field( 'property_name', $post_id );
        $neighborhood  = get_field( 'neighborhood',  $post_id );
        $price         = get_field( 'price',         $post_id );
        $beds          = get_field( 'beds',          $post_id );
        $baths         = get_field( 'baths',         $post_id );
        $main_image_id = get_field( 'main_image',    $post_id ); // returns ID

        // Image URL — ACF image field → wp_get_attachment_image_url; fall back to featured image
        if ( $main_image_id ) {
            $image_url = wp_get_attachment_image_url( $main_image_id, 'large' );
        } else {
            $image_url = get_the_post_thumbnail_url( $post_id, 'large' );
        }

        // Final fallback placeholder so the card never breaks
        if ( ! $image_url ) {
            $image_url = 'https://via.placeholder.com/800x600/111111/444444?text=No+Image';
        }

        $properties[] = array(
            'id'            => $post_id,
            'url'           => get_permalink( $post_id ),
            'title'         => $property_name ?: get_the_title(),
            'neighborhood'  => $neighborhood  ?: '',
            'price'         => $price         ?: '',
            'beds'          => $beds          ?: '',
            'baths'         => $baths         ?: '',
            'image'         => esc_url( $image_url ),
            'alt'           => esc_attr( $property_name ?: get_the_title() ),
        );
    }

    wp_reset_postdata();

    $total = count( $properties );

    // Start centered on the middle card
    $start_index = (int) floor( $total / 2 );

    // ── Position helper (used for initial inline styles) ───────────────────────
    // Positions: 0 = center (active), ±1 = adjacent, ±2 = far, beyond = hidden
    // We compute each card's position relative to $start_index
    $positions = array();
    foreach ( $properties as $i => $prop ) {
        $positions[ $i ] = $i - $start_index;
    }

    ob_start();
    ?>

<section class="property-carousel-section sm:py-24 pt-16 pb-16 relative bg-black">
  <div class="sm:px-6 lg:px-8 max-w-7xl mr-auto ml-auto pr-4 pl-4">

    <!-- Badge -->
    <div class="animate-in mx-auto max-w-3xl text-center mb-16">
      <span class="inline-flex items-center gap-1 rounded-full bg-[#FF5F05]/10 px-2 py-1 text-[11px] text-[#FF5F05] ring-1 ring-[#FF5F05]/20 uppercase tracking-tight">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
          <rect width="16" height="20" x="4" y="2" rx="2" ry="2"/>
          <path d="M9 22v-4h6v4"/>
          <path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/>
          <path d="M12 10h.01"/><path d="M12 14h.01"/>
          <path d="M16 10h.01"/><path d="M16 14h.01"/>
          <path d="M8 10h.01"/><path d="M8 14h.01"/>
        </svg>
        Featured Rentals
      </span>
    </div>

    <!-- Carousel -->
    <div class="flex mt-16 relative items-center justify-center" style="perspective: 1500px;">

      <button id="teamPrevBtn"
        class="absolute left-4 z-20 inline-flex h-12 w-12 items-center justify-center rounded-full bg-black/50 ring-1 ring-white/10 hover:bg-white/5 transition text-white"
        aria-label="Previous">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
          <path d="m15 18-6-6 6-6"/>
        </svg>
      </button>

      <div class="relative w-full max-w-2xl h-[625px] flex items-center justify-center">
        <div class="flex transition-transform duration-500 ease-out absolute top-0 right-0 bottom-0 left-0 items-center justify-center"
             style="transform-style: preserve-3d;" id="carouselTrack">

          <?php foreach ( $properties as $i => $prop ) :
            $rel = $positions[ $i ];

            // Compute initial inline styles per position
            if ( $rel === 0 ) {
                $transform = 'translateX(0px) scale(1) rotateY(0deg)';
                $opacity   = '1';
                $filter    = 'brightness(1)';
                $z         = 10;
                $shadow    = '0 20px 60px rgba(255,95,5,0.3)';
                $ring      = 'ring-2 ring-[#FF5F05]/40 bg-[#FF5F05]/10';
            } elseif ( $rel === -1 ) {
                $transform = 'translateX(-225px) scale(0.9) rotateY(10deg)';
                $opacity   = '0.6';
                $filter    = 'brightness(0.75)';
                $z         = 5;
                $shadow    = '';
                $ring      = 'ring-1 ring-white/10';
            } elseif ( $rel === 1 ) {
                $transform = 'translateX(225px) scale(0.9) rotateY(-10deg)';
                $opacity   = '0.6';
                $filter    = 'brightness(0.75)';
                $z         = 5;
                $shadow    = '';
                $ring      = 'ring-1 ring-white/10';
            } elseif ( $rel === -2 ) {
                $transform = 'translateX(-450px) scale(0.85) rotateY(20deg)';
                $opacity   = '0.4';
                $filter    = 'brightness(0.6)';
                $z         = 2;
                $shadow    = '';
                $ring      = 'ring-1 ring-white/10';
            } elseif ( $rel === 2 ) {
                $transform = 'translateX(450px) scale(0.85) rotateY(-20deg)';
                $opacity   = '0.4';
                $filter    = 'brightness(0.6)';
                $z         = 2;
                $shadow    = '';
                $ring      = 'ring-1 ring-white/10';
            } else {
                $tx        = $rel * 225;
                $ry        = -$rel * 15;
                $transform = "translateX({$tx}px) scale(0.75) rotateY({$ry}deg)";
                $opacity   = '0';
                $filter    = 'brightness(0.5)';
                $z         = 1;
                $shadow    = '';
                $ring      = 'ring-1 ring-white/10';
            }

            $inline = "transform:{$transform}; opacity:{$opacity}; filter:{$filter}; z-index:{$z};";
            if ( $shadow ) {
                $inline .= " box-shadow:{$shadow};";
            }

            // Build bed / bath / price line
            $meta_parts = array();
            if ( $prop['beds']  ) $meta_parts[] = $prop['beds']  . ' Bed';
            if ( $prop['baths'] ) $meta_parts[] = $prop['baths'] . ' Bath';
            if ( $prop['price'] ) $meta_parts[] = '$' . $prop['price'] . ' MXN';
            $meta_line = implode( ' &bull; ', $meta_parts );
          ?>

          <?php /* 
            ── Card ──────────────────────────────────────────────────────────────
            Behaviour:
              • Non-active card  → clicking rotates it to center (JS handles this)
              • Active / center card → navigates to listing permalink
            The entire card is wrapped in <a>. JS intercepts clicks on non-active
            cards, calls e.preventDefault() and rotates instead.
          */ ?>
          <a href="<?php echo esc_url( $prop['url'] ); ?>"
             class="carousel-card absolute w-[400px] h-[575px] rounded-2xl overflow-hidden <?php echo $ring; ?> transition-all duration-500 block cursor-pointer"
             data-index="<?php echo $i; ?>"
             data-url="<?php echo esc_url( $prop['url'] ); ?>"
             style="<?php echo $inline; ?>"
             aria-label="View <?php echo esc_attr( $prop['title'] ); ?>">

            <img src="<?php echo $prop['image']; ?>"
                 alt="<?php echo $prop['alt']; ?>"
                 class="h-full w-full object-cover">

            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"></div>

            <?php if ( $rel === 0 ) : ?>
            <div class="absolute top-6 right-6">
              <div class="inline-flex items-center gap-1 rounded-full bg-[#FF5F05] px-3 py-1.5 text-xs font-medium text-white">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
                Featured
              </div>
            </div>
            <?php endif; ?>

            <div class="absolute bottom-0 left-0 right-0 px-4 pb-4">
              <div class="rounded-xl bg-white/10 px-4 py-3 ring-1 ring-white/20 backdrop-blur-md">
                <?php if ( $meta_line ) : ?>
                <div class="inline-flex items-center gap-2 text-xs mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3 text-[#FF5F05]">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                  </svg>
                  <span class="text-white"><?php echo $meta_line; ?></span>
                </div>
                <?php endif; ?>
                <p class="text-3xl font-bold text-white tracking-tight mb-1">
                  <?php echo esc_html( $prop['title'] ); ?>
                </p>
                <?php if ( $prop['neighborhood'] ) : ?>
                <p class="text-sm text-neutral-300">
                  <?php echo esc_html( $prop['neighborhood'] ); ?>
                </p>
                <?php endif; ?>
              </div>
            </div>

          </a>

          <?php endforeach; ?>

        </div>
      </div>

      <button id="teamNextBtn"
        class="absolute right-4 z-20 inline-flex h-12 w-12 items-center justify-center rounded-full bg-black/50 ring-1 ring-white/10 hover:bg-white/5 transition text-white"
        aria-label="Next">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
          <path d="m9 18 6-6-6-6"/>
        </svg>
      </button>

    </div>
  </div>

  <script>
  (function () {
    const total       = <?php echo $total; ?>;
    let currentIndex  = <?php echo $start_index; ?>;

    const prevBtn     = document.getElementById('teamPrevBtn');
    const nextBtn     = document.getElementById('teamNextBtn');
    const cards       = document.querySelectorAll('.carousel-card');

    // ── Position state per relative offset ────────────────────────────────────
    function getPositionStyles(rel) {
      if (rel === 0)       return { tx: 0,    scale: 1,    ry: 0,    opacity: 1,   brightness: 1,    z: 10, shadow: '0 20px 60px rgba(255,95,5,0.3)', active: true };
      if (rel === -1)      return { tx: -225, scale: 0.9,  ry: 10,   opacity: 0.6, brightness: 0.75, z: 5,  shadow: '',                               active: false };
      if (rel === 1)       return { tx: 225,  scale: 0.9,  ry: -10,  opacity: 0.6, brightness: 0.75, z: 5,  shadow: '',                               active: false };
      if (rel === -2)      return { tx: -450, scale: 0.85, ry: 20,   opacity: 0.4, brightness: 0.6,  z: 2,  shadow: '',                               active: false };
      if (rel === 2)       return { tx: 450,  scale: 0.85, ry: -20,  opacity: 0.4, brightness: 0.6,  z: 2,  shadow: '',                               active: false };
      return               { tx: rel * 225, scale: 0.75, ry: -rel * 15, opacity: 0, brightness: 0.5, z: 1,  shadow: '',                               active: false };
    }

    // ── Apply styles to all cards ──────────────────────────────────────────────
    function updateCarousel() {
      cards.forEach((card, i) => {
        const rel = i - currentIndex;
        const p   = getPositionStyles(rel);

        card.style.transform  = `translateX(${p.tx}px) scale(${p.scale}) rotateY(${p.ry}deg)`;
        card.style.opacity    = p.opacity;
        card.style.filter     = `brightness(${p.brightness})`;
        card.style.zIndex     = p.z;
        card.style.boxShadow  = p.shadow;

        // Ring / bg classes
        const base = 'carousel-card absolute w-[400px] h-[575px] rounded-2xl overflow-hidden transition-all duration-500 block cursor-pointer';
        if (p.active) {
          card.className = `${base} ring-2 ring-[#FF5F05]/40 bg-[#FF5F05]/10`;
        } else {
          card.className = `${base} ring-1 ring-white/10`;
        }

        // Show / hide "Featured" badge — only on active card
        const badge = card.querySelector('.featured-badge');
        if (badge) badge.style.display = p.active ? 'flex' : 'none';
      });
    }

    // ── Click on any card ──────────────────────────────────────────────────────
    cards.forEach((card, i) => {
      card.addEventListener('click', function (e) {
        if (i !== currentIndex) {
          // Non-active card: rotate to center, don't navigate
          e.preventDefault();
          currentIndex = i;
          updateCarousel();
        }
        // Active card: let the <a> navigate normally — no preventDefault
      });
    });

    // ── Arrow buttons ──────────────────────────────────────────────────────────
    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + total) % total;
        updateCarousel();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % total;
        updateCarousel();
      });
    }

    // Initial render
    updateCarousel();
  })();
  </script>

</section>

    <?php
    return ob_get_clean();
}

// Image sizing fix
add_action('wp_head', function () {
    ?>
    <style>
    .property-carousel-section .carousel-card img {
        object-position: center !important;
        height: 100% !important;
    }
    </style>
    <?php
});

add_shortcode('property_carousel', 'mazatlan_property_carousel_shortcode');
