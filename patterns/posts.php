<?php
/**
 * Title: DPSG Beitragsliste
 * Slug: dpsg-stamm/posts
 * Categories: query
 * Inserter: no
 *
 * Beitragsliste für templates/home.html (Beitragsseite) und archive.html
 * (Kategorien, Schlagwörter, Autor*innen, Datum). Zeigt die Beiträge der
 * aktuellen Seite (inherit) als Karten wie im Bereich „Aktuelle Meldungen“
 * der Startseite, mit Seitennavigation.
 *
 * Bis v1.1.4 fehlte home.html im Child-Theme; die Beitragsseite zeigte dann
 * die Demo-Startseite von Twenty Twenty-Four statt der Beiträge.
 *
 * @package DPSG_Stamm
 * @since   1.1.5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:query {"queryId":2,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query">
<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"1.5rem"}}} /-->
<!-- wp:post-date /-->
<!-- wp:post-excerpt {"moreText":"Weiterlesen ➔"} /-->
<!-- /wp:post-template -->

<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"Neuere Meldungen"} /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next {"label":"Ältere Meldungen"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Hier gibt es noch keine Meldungen.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
