<?php
/**
 * Title: Leitungsteam
 * Slug: dpsg-stamm/leitungsteam
 * Categories: team, featured
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:heading {"textAlign":"center","textColor":"dpsg-blau"} -->
<h2 class="wp-block-heading has-text-align-center has-dpsg-blau-color has-text-color">Unser Leitungsteam</h2>
<!-- /wp:heading -->
<!-- wp:spacer {"height":"20px"} -->
<div style="height:20px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"align":"center","width":"200px","aspectRatio":"1/1","scale":"cover","style":{"border":{"radius":"50%"}}} -->
<figure class="wp-block-image aligncenter is-resized has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/avatar.svg' ); ?>" alt="" style="border-radius:50%;width:200px;object-fit:cover;aspect-ratio:1/1"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">Max Mustermann</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Stammesvorstand</strong><br><a href="mailto:max@example.org">max@example.org</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"align":"center","width":"200px","aspectRatio":"1/1","scale":"cover","style":{"border":{"radius":"50%"}}} -->
<figure class="wp-block-image aligncenter is-resized has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/avatar.svg' ); ?>" alt="" style="border-radius:50%;width:200px;object-fit:cover;aspect-ratio:1/1"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">Anna Schmidt</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Stammesvorstand</strong><br><a href="mailto:anna@example.org">anna@example.org</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"align":"center","width":"200px","aspectRatio":"1/1","scale":"cover","style":{"border":{"radius":"50%"}}} -->
<figure class="wp-block-image aligncenter is-resized has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/avatar.svg' ); ?>" alt="" style="border-radius:50%;width:200px;object-fit:cover;aspect-ratio:1/1"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">Julia Meyer</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Stammeskuratin</strong><br><a href="mailto:julia@example.org">julia@example.org</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
