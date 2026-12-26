<?php
/**
 * Editorial presentation helpers.
 *
 * @package Poultry Farmer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render native breadcrumbs into an editor-visible marker block.
 *
 * @param string $block_content Rendered block content.
 * @param array  $block         Parsed block data.
 * @return string
 */
function poultryfarmer_render_breadcrumbs( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( false === strpos( $class_name, 'poultryfarmer-breadcrumbs' ) || is_front_page() ) {
		return $block_content;
	}

	$items = array(
		array(
			'label' => __( 'Home', 'poultryfarmer' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$posts_page_id = (int) get_option( 'page_for_posts' );
		$items[]       = array(
			'label' => $posts_page_id ? get_the_title( $posts_page_id ) : __( 'Guides', 'poultryfarmer' ),
			'url'   => $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/guides/' ),
		);
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			$category_link = get_category_link( $categories[0] );
			if ( ! is_wp_error( $category_link ) ) {
				$items[] = array( 'label' => $categories[0]->name, 'url' => $category_link );
			}
		}
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_page() ) {
		$page_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $page_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array( 'label' => get_the_title( $ancestor_id ), 'url' => get_permalink( $ancestor_id ) );
		}
		$items[] = array( 'label' => get_the_title( $page_id ), 'url' => '' );
	}

	if ( count( $items ) < 2 ) {
		return $block_content;
	}

	$parts = array();
	foreach ( $items as $index => $item ) {
		if ( '' !== $item['url'] ) {
			$parts[] = sprintf( '<a href="%1$s">%2$s</a>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
		} else {
			$parts[] = sprintf( '<span aria-current="page">%s</span>', esc_html( $item['label'] ) );
		}
	}

	return '<nav class="poultryfarmer-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'poultryfarmer' ) . '">' . implode( '<span aria-hidden="true">/</span>', $parts ) . '</nav>';
}
add_filter( 'render_block_core/group', 'poultryfarmer_render_breadcrumbs', 9, 2 );

/**
 * Render an author profile only when the author supplied a useful biography.
 *
 * @param string $block_content Rendered block content.
 * @param array  $block         Parsed block data.
 * @return string
 */
function poultryfarmer_render_author_profile( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! is_singular( 'post' ) || false === strpos( $class_name, 'article-author-profile' ) ) {
		return $block_content;
	}

	$author_id = (int) get_post_field( 'post_author', get_queried_object_id() );
	$bio       = trim( (string) get_the_author_meta( 'description', $author_id ) );

	if ( '' === $bio ) {
		return '';
	}

	return sprintf(
		'<aside class="article-author-profile" aria-labelledby="article-author-heading"><p class="phase2b1-eyebrow">%1$s</p><h2 id="article-author-heading">%2$s</h2>%3$s</aside>',
		esc_html__( 'About the author', 'poultryfarmer' ),
		esc_html( get_the_author_meta( 'display_name', $author_id ) ),
		wp_kses_post( wpautop( $bio ) )
	);
}
add_filter( 'render_block_core/group', 'poultryfarmer_render_author_profile', 10, 2 );

/**
 * Render an updated date only when it is later than the publication date.
 *
 * @param string $block_content Rendered block content.
 * @param array  $block         Parsed block data.
 * @return string
 */
function poultryfarmer_render_updated_date( $block_content, $block ) {
	$class_name = $block['attrs']['className'] ?? '';

	if ( ! is_singular( 'post' ) || false === strpos( $class_name, 'article-updated-meta' ) ) {
		return $block_content;
	}

	$post_id   = get_queried_object_id();
	$published = (int) get_post_time( 'U', true, $post_id );
	$modified  = (int) get_post_modified_time( 'U', true, $post_id );

	if ( ! $published || ! $modified || $modified <= $published ) {
		return '';
	}

	return sprintf(
		'<span class="article-updated-meta"><span class="article-meta-separator" aria-hidden="true">·</span><span>%1$s</span><time datetime="%2$s">%3$s</time></span>',
		esc_html__( 'Updated', 'poultryfarmer' ),
		esc_attr( get_post_modified_time( DATE_W3C, true, $post_id ) ),
		esc_html( get_the_modified_date( 'j F Y', $post_id ) )
	);
}
add_filter( 'render_block_core/group', 'poultryfarmer_render_updated_date', 11, 2 );

/**
 * Add an accessible automatic table of contents to qualifying single articles.
 *
 * This filter only processes core/post-content output and does not rewrite
 * unrelated blocks, excerpts, feeds or archive content.
 *
 * @param string $block_content Rendered post-content block.
 * @param array  $block         Parsed block data.
 * @return string
 */
function poultryfarmer_add_article_table_of_contents( $block_content, $block ) {
	if ( ! is_singular( 'post' ) || is_admin() || '' === trim( $block_content ) ) {
		return $block_content;
	}

	if ( ! class_exists( 'DOMDocument' ) ) {
		return $block_content;
	}

	libxml_use_internal_errors( true );
	$dom = new DOMDocument( '1.0', 'UTF-8' );
	$loaded = $dom->loadHTML(
		'<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="pf-article-content-root">' . $block_content . '</div></body></html>',
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);
	libxml_clear_errors();

	if ( ! $loaded ) {
		return $block_content;
	}

	$xpath = new DOMXPath( $dom );
	$root  = $xpath->query( '//*[@id="pf-article-content-root"]' )->item( 0 );

	if ( ! $root instanceof DOMElement ) {
		return $block_content;
	}

	$headings = $xpath->query('.//h2 | .//h3', $root);
	$h2_count = 0;
	$items    = array();
	$current_h2_key = null;

	foreach ( $headings as $heading ) {
		if ( ! $heading instanceof DOMElement ) {
			continue;
		}

		$tag = strtolower( $heading->tagName );
		if ( 'h2' === $tag ) {
			++$h2_count;
		}
	}

	if ( $h2_count < 4 ) {
		return $block_content;
	}

	$used_ids = array();
	$h2_items = array();

	foreach ( $headings as $heading ) {
		if ( ! $heading instanceof DOMElement ) {
			continue;
		}

		$text = trim( preg_replace( '/\s+/u', ' ', $heading->textContent ) );
		if ( '' === $text ) {
			continue;
		}

		$tag = strtolower( $heading->tagName );
		if ( 'h2' !== $tag && 'h3' !== $tag ) {
			continue;
		}

		$existing_id = trim( (string) $heading->getAttribute( 'id' ) );
		if ( '' !== $existing_id && ! isset( $used_ids[ $existing_id ] ) ) {
			$id = $existing_id;
		} else {
			$base = sanitize_title( $text );
			if ( '' === $base ) {
				$base = 'section';
			}
			$id = $base;
			$suffix = 2;
			while ( isset( $used_ids[ $id ] ) ) {
				$id = $base . '-' . $suffix;
				++$suffix;
			}
		}

		$used_ids[ $id ] = true;
		$heading->setAttribute( 'id', $id );

		if ( 'h2' === $tag ) {
			$current_h2_key = count( $h2_items );
			$h2_items[] = array(
				'text' => $text,
				'id'   => $id,
				'h3'   => array(),
			);
		} elseif ( null !== $current_h2_key ) {
			$h2_items[ $current_h2_key ]['h3'][] = array(
				'text' => $text,
				'id'   => $id,
			);
		}
	}

	$details = $dom->createElement( 'details' );
	$details->setAttribute( 'class', 'pf-article-toc' );
	$details->setAttribute( 'data-pf-toc', 'true' );
	$details->setAttribute( 'open', 'open' );

	$summary = $dom->createElement( 'summary' );
	$summary->appendChild( $dom->createTextNode( __( 'In this guide', 'poultryfarmer' ) ) );
	$details->appendChild( $summary );

	$list = $dom->createElement( 'ol' );
	foreach ( $h2_items as $h2_item ) {
		$li = $dom->createElement( 'li' );
		$link = $dom->createElement( 'a', $h2_item['text'] );
		$link->setAttribute( 'href', '#' . $h2_item['id'] );
		$li->appendChild( $link );

		if ( ! empty( $h2_item['h3'] ) ) {
			$sublist = $dom->createElement( 'ol' );
			foreach ( $h2_item['h3'] as $h3_item ) {
				$sli = $dom->createElement( 'li' );
				$slink = $dom->createElement( 'a', $h3_item['text'] );
				$slink->setAttribute( 'href', '#' . $h3_item['id'] );
				$sli->appendChild( $slink );
				$sublist->appendChild( $sli );
			}
			$li->appendChild( $sublist );
		}
		$list->appendChild( $li );
	}
	$details->appendChild( $list );

	$script = $dom->createElement( 'script' );
	$script->setAttribute( 'type', 'text/javascript' );
	$script->appendChild(
		$dom->createTextNode(
			'(function(){var toc=document.querySelector(".pf-article-toc[data-pf-toc]");if(toc&&window.matchMedia&&window.matchMedia("(max-width:782px)").matches){toc.removeAttribute("open");}}());'
		)
	);

	$first_h2 = $xpath->query('.//h2', $root)->item( 0 );
	if ( $first_h2 instanceof DOMElement ) {
		$heading_parent = $first_h2->parentNode;
		if ( $heading_parent instanceof DOMNode ) {
			$heading_parent->insertBefore( $details, $first_h2 );
		}
		$root->appendChild( $script );
	}

	$output = '';
	foreach ( $root->childNodes as $child ) {
		$output .= $dom->saveHTML( $child );
	}

	return $output;
}
add_filter( 'render_block_core/post-content', 'poultryfarmer_add_article_table_of_contents', 20, 2 );
