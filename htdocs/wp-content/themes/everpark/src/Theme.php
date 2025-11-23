<?php
/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark;

use WP_Block_Bindings_Registry;
use WP_Block_Patterns_Registry;
use WP_Block_Pattern_Categories_Registry;
use WP_Block_Styles_Registry;
use WP_Block_Type_Registry;

use Everpark\Contracts\{Bootable, Container};

/**
 * Initialize theme.
 */

class Theme implements Bootable, Container
{

  /**
   * Stored definitions of single instances.
   */
	private array $instances = [];

  /**
	 * Registers the default bindings for the theme.
	 */
	public function __construct()
	{
		$this->registerDefaultBindings();
	}

  /**
	 * Calls the `boot()` method of bootable classes that have been added to
	 * the container.
	 */
  public function boot(): void
  {
    foreach ($this->instances as $binding) {
			$binding instanceof Bootable && $binding->boot();
		}
	}

  /**
	 * {@inheritdoc}
	 */
	public function instance(string $abstract, mixed $instance): void
	{
		$this->instances[$abstract] = $instance;
	}

	/**
	 * {@inheritdoc}
	 */
	public function get(string $abstract): mixed
	{
		return $this->has($abstract) ? $this->instances[$abstract] : null;
	}

	/**
	 * {@inheritdoc}
	 */
	public function has(string $abstract): bool
	{
		return isset($this->instances[$abstract]);
	}

	/**
	 * Register the default bindings for the theme.
	*/
	private function registerDefaultBindings(): void
  {

    $this->instance('patterns', new Patterns(
			WP_Block_Patterns_Registry::get_instance(),
			WP_Block_Pattern_Categories_Registry::get_instance(),
			WP_Block_Type_Registry::get_instance()
		));

    $this->instance('block.assets', new Block\Assets());
    $this->instance('frontend', new Frontend());
    $this->instance('editor',   new Editor());

    $this->instance('block.types', new Block\Types(
      WP_Block_Type_Registry::get_instance()
    ));





  }
}
