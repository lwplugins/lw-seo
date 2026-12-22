<?php
/**
 * Rebuilds the category rules when a collision appears or goes away.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Permalinks;

use LightweightPlugins\SEO\RewriteFlusher;

/**
 * A new page can take the URL of a category, a deleted one can free it. The
 * check runs once at the end of a request that changed content, and flushes
 * the rewrite rules only when the list of skipped categories is different.
 */
final class CollisionWatcher {

	/**
	 * Whether this request changed something that can collide.
	 *
	 * @var bool
	 */
	private bool $changed = false;

	/**
	 * Register the hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'save_post', [ $this, 'post_changed' ], 10, 2 );
		add_action( 'deleted_post', [ $this, 'post_changed' ], 10, 2 );
		add_action( 'created_term', [ $this, 'mark' ], 10, 0 );
		add_action( 'edited_term', [ $this, 'mark' ], 10, 0 );
		add_action( 'delete_term', [ $this, 'mark' ], 10, 0 );

		foreach ( [ 'shop', 'cart', 'checkout', 'myaccount' ] as $page ) {
			add_action( 'update_option_woocommerce_' . $page . '_page_id', [ $this, 'mark' ], 10, 0 );
		}

		add_action( 'shutdown', [ $this, 'check' ] );
	}

	/**
	 * A post was saved, trashed or deleted.
	 *
	 * @param int   $post_id Post ID.
	 * @param mixed $post    Post; plugins that fire save_post themselves may leave it out.
	 * @return void
	 */
	public function post_changed( $post_id, $post = null ): void {
		if ( ! $post instanceof \WP_Post ) {
			$this->mark();
			return;
		}

		if ( 'revision' !== $post->post_type && is_post_type_viewable( $post->post_type ) ) {
			$this->mark();
		}
	}

	/**
	 * Something that can collide with a category changed.
	 *
	 * @return void
	 */
	public function mark(): void {
		$this->changed = true;
	}

	/**
	 * Schedule a rewrite flush when the skipped categories changed.
	 *
	 * @return void
	 */
	public function check(): void {
		if ( ! $this->changed || ! CategoryBase::enabled() ) {
			return;
		}

		$this->changed = false;

		if ( CategoryCollisions::detect( CategoryPaths::categories() ) !== CategoryCollisions::stored() ) {
			set_transient( RewriteFlusher::FLAG, 1, HOUR_IN_SECONDS );
		}
	}
}
