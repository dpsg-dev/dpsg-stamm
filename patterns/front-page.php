<?php
/**
 * Title: Startseite DPSG
 * Slug: dpsg-stamm/front-page
 * Categories: featured
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-forest.jpg' ); ?>","minHeight":75,"minHeightUnit":"vh","dimRatio":30,"overlayColor":"dpsg-blau","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:75vh"><span aria-hidden="true" class="wp-block-cover__background has-dpsg-blau-background-color has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-forest.jpg' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:heading {"textAlign":"center","level":1,"style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"5rem","fontWeight":"900"}}} -->
<h1 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff;font-size:5rem;font-weight:900">Finde deinen Weg!</h1>
<!-- /wp:heading -->
</div></div>
<!-- /wp:cover -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">

<!-- wp:spacer {"height":"60px"} -->
<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:heading {"textAlign":"center","className":"is-style-default","style":{"typography":{"fontWeight":"900","fontSize":"2.5rem"}},"textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center is-style-default has-dpsg-blau-color has-text-color" style="font-size:2.5rem;font-weight:900">Pfadfinden bei der DPSG</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.2rem","fontWeight":"700"}},"textColor":"dpsg-blau"} -->
<p class="has-text-align-center has-dpsg-blau-color has-text-color" style="font-size:1.2rem;font-weight:700">Gemeinsam unterwegs für morgen!</p>
<!-- /wp:paragraph -->

<!-- wp:spacer {"height":"80px"} -->
<div style="height:80px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/placeholder-1.jpg' ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h3 class="wp-block-heading has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Bibergruppe<br><span style="font-size: 1.1rem; font-weight: normal;">(unter 6 Jahre)</span></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem">In den Bibergruppen lernen die Kinder schon vor dem Einstieg in die Wölflingsstufe das Abenteuer Pfadfinden kennen.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"},"color":{"text":"#810a1a"}}} -->
<p style="color:#810a1a;font-size:0.9rem;font-weight:700"><a href="<?php echo esc_url( dpsg_stamm_page_url( 'stufen' ) ); ?>" style="color:inherit">Bibergruppen ➔</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/placeholder-2.jpg' ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h3 class="wp-block-heading has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Wölflingsstufe<br><span style="font-size: 1.1rem; font-weight: normal;">(ab 6 Jahren)</span></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem">Die Wölflinge entdecken vor allem ihr alltägliches Umfeld und versuchen, es nach ihren Wünschen zu gestalten.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"},"color":{"text":"#810a1a"}}} -->
<p style="color:#810a1a;font-size:0.9rem;font-weight:700"><a href="<?php echo esc_url( dpsg_stamm_page_url( 'stufen' ) ); ?>" style="color:inherit">Wölflingsstufe ➔</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/placeholder-3.jpg' ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h3 class="wp-block-heading has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Jungpfadfinderstufe<br><span style="font-size: 1.1rem; font-weight: normal;">(ab 9 Jahren)</span></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem">Ab 9 Jahren kann man Jungpfadfinder*in werden. In der Jungpfadfinderstufe dreht sich alles um Abenteuer.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"},"color":{"text":"#810a1a"}}} -->
<p style="color:#810a1a;font-size:0.9rem;font-weight:700"><a href="<?php echo esc_url( dpsg_stamm_page_url( 'stufen' ) ); ?>" style="color:inherit">Jungpfadfinderstufe ➔</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:spacer {"height":"20px"} -->
<div style="height:20px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/placeholder-4.jpg' ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h3 class="wp-block-heading has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Pfadistufe<br><span style="font-size: 1.1rem; font-weight: normal;">(ab 12 Jahren)</span></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem">Die Mitgliedschaft in der Pfadistufe beginnt frühestens mit 12 Jahren. Pfadfinder*innen wagen viel.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"},"color":{"text":"#810a1a"}}} -->
<p style="color:#810a1a;font-size:0.9rem;font-weight:700"><a href="<?php echo esc_url( dpsg_stamm_page_url( 'stufen' ) ); ?>" style="color:inherit">Pfadistufe ➔</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/placeholder-5.jpg' ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h3 class="wp-block-heading has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Roverstufe<br><span style="font-size: 1.1rem; font-weight: normal;">(ab 15 Jahren)</span></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem">Rover*innen sind unterwegs – nicht nur zu verschiedenen Orten, sondern auch auf dem Weg zu sich selbst.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"},"color":{"text":"#810a1a"}}} -->
<p style="color:#810a1a;font-size:0.9rem;font-weight:700"><a href="<?php echo esc_url( dpsg_stamm_page_url( 'stufen' ) ); ?>" style="color:inherit">Roverstufe ➔</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/placeholder-6.jpg' ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h3 class="wp-block-heading has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Leiter*innen<br><span style="font-size: 1.1rem; font-weight: normal;">(ab 18 Jahren)</span></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} -->
<p style="font-size:0.9rem">Ab 18 Jahren kann man Leiter*in in der DPSG werden. Die Leitenden bereiten das Pfadfinden altersgerecht vor.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"},"color":{"text":"#810a1a"}}} -->
<p style="color:#810a1a;font-size:0.9rem;font-weight:700"><a href="<?php echo esc_url( dpsg_stamm_page_url( 'kontakt' ) ); ?>" style="color:inherit">Leiter*in werden ➔</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:spacer {"height":"80px"} -->
<div style="height:80px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}},"color":{"background":"#f1f1f1"}}} -->
<div class="wp-block-group alignfull has-background" style="background-color:#f1f1f1;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center has-dpsg-blau-color has-text-color">Aktuelle Meldungen</h2>
<!-- /wp:heading -->
<!-- wp:spacer {"height":"20px"} -->
<div style="height:20px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"1.5rem"}}} /-->
<!-- wp:post-date /-->
<!-- wp:post-excerpt {"moreText":"Weiterlesen ➔"} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
<?php if ( dpsg_stamm_posts_page_url() ) : ?>
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( dpsg_stamm_posts_page_url() ); ?>">Alle Meldungen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<?php endif; ?>
</div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/footer_background.jpg' ); ?>","minHeight":350,"minHeightUnit":"px","dimRatio":60,"overlayColor":"dpsg-blau","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:350px"><span aria-hidden="true" class="wp-block-cover__background has-dpsg-blau-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/footer_background.jpg' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">

<!-- wp:group {"layout":{"type":"constrained"},"style":{"color":{"text":"#ffffff"},"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}}}} -->
<div class="wp-block-group has-text-color" style="color:#ffffff;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","style":{"color":{"text":"#ffffff"}}} -->
<h2 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff">Bereits Pfadi und allzeit bereit?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Du willst einfach nur schnell wissen, was bei uns gerade los ist, oder Mitglied werden?</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"style":{"color":{"background":"#810a1a","text":"#ffffff"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-text-color has-background wp-element-button" href="<?php echo esc_url( dpsg_stamm_page_url( 'kontakt' ) ); ?>" style="color:#ffffff;background-color:#810a1a">Mitglied werden</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->

<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center has-dpsg-blau-color has-text-color">Komm vorbei!</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Du willst vor Ort in der DPSG aktiv werden? Schreib uns oder besuche unsere Gruppenstunden.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( dpsg_stamm_page_url( 'kontakt' ) ); ?>">Kontakt aufnehmen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"color":{"background":"#f1f1f1"},"spacing":{"padding":{"top":"var(--wp--preset--spacing--60)","bottom":"var(--wp--preset--spacing--60)"}}}} -->
<div class="wp-block-group alignfull has-background" style="background-color:#f1f1f1;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"1.5rem"}},"textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center has-dpsg-blau-color has-text-color" style="font-size:1.5rem">Wir gehören dazu</h2>
<!-- /wp:heading -->
<!-- wp:spacer {"height":"20px"} -->
<div style="height:20px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Bundesverband</strong><br><a href="https://dpsg.de">dpsg.de</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Diözese</strong><br><a href="#">Diözesanverband</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Kirchengemeinde</strong><br><a href="#">Pfarrgemeinde</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var(--wp--preset--spacing--40)","bottom":"var(--wp--preset--spacing--40)"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","iconBackgroundColor":"dpsg-blau","iconBackgroundColorValue":"#003056","layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color">
<!-- wp:social-link {"url":"#","service":"instagram"} /-->
<!-- wp:social-link {"url":"#","service":"facebook"} /-->
<!-- wp:social-link {"url":"#","service":"youtube"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
