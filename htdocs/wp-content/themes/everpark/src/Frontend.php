<?php
/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark;

use Everpark\Contracts\{Bootable};
use Everpark\Tools\Hooks\{Action, Filter, Hookable};


class Frontend implements Bootable
{
  use Hookable;

  /**
	 * Inline CSS limit.
	 *
	 * @todo  Type hint with PHP 8.3+ requirement.
	 */
	protected const INLINE_CSS_LIMIT = 500000;


  /**
   * Boots the component, running its actions/filters.
   */
  #[\Override]
  public function boot(): void
  {
    $this->hookMethods();
  }

  /**
	 * Adds theme support for various WordPress features.
	 *
	 * @return void
	 */
	#[Action('after_setup_theme')]
	public function setup(): void
	{
    // automatic document title
    add_theme_support('title-tag');

    // use HTML5 markup
    add_theme_support('html5', ['comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script', 'editor-styles']);
	}

  /**
	 * Enqueue scripts/styles for the front end.
	 */
	#[Action('wp_enqueue_scripts')]
	public function enqueueAssets(): void
	{
		$asset = include get_parent_theme_file_path('public/css/screen.asset.php');

		// Loads the primary stylesheet.
		wp_enqueue_style(
			'everpark-style',
			get_parent_theme_file_uri('public/css/screen.css'),
			$asset['dependencies'],
			$asset['version']
		);
	}

  /**
	 * Custom inline CSS size limit.
	 */
	#[Filter('styles_inline_size_limit')]
	public function filterInlineStylesLimit(int $total_inline_limit): int
	{
		return max(self::INLINE_CSS_LIMIT, $total_inline_limit);
	}

  /**
	 * Clean up content markup
	 *
	 * @param string $content the html markup of content
	 *
	 * @return string $content the html markup of content
	 */

	#[Action('the_content', 100)]
	public function cleanUpContentMarkup(string $content): string {

		$content = str_replace('<p></p>', '', $content);
		$content = str_replace('<p class="wp-block-paragraph"></p>', '', $content);
		$content = str_replace('<p>&nbsp;</p>', '', $content);
		$content = str_replace('<li></li>', '', $content);
		return $content;

	}

	/**
	 * Register shortcode for hyphenation
	 */
	#[Action('init')]
	public function registerHyphenShortcode(): void
	{
		add_shortcode('tavutus', function($atts, $content = null) {
			return '&shy;';
		});
	}


	/**
	 * Filter the query for the related posts block
	 *
	 * @param array $query The query array
	 * @param array $block The block array
	 *
	 * @return array The filtered query array
	 */

	#[Filter('query_loop_block_query_vars', 10, 2)]
	public function filterQueryLoopBlockQueryVars($query, $block): array
	{
		if (is_single()) {
			$query['post_type'] = 'post';
			$query['order'] = 'DESC';
			$query['orderby'] = 'date';
			$query['post_status'] = 'publish';
			$query['posts_per_page'] = 3;
			$query['post__not_in'] = array(get_the_ID());
		}
		return $query;
	}
}
