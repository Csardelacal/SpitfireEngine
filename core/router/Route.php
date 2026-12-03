<?php namespace spitfire\core\router;

use Psr\Http\Message\ServerRequestInterface;
use spitfire\exceptions\ApplicationException;

/**
 * A route is a class that rewrites a URL path (route) that matches a
 * route or pattern (old_route) into a new route that the system can
 * use (new_route) to handle the current request.
 *
 * A Route will only accept Closures, Responses or Paths (including arrays that
 * can be interpreted as Paths by the translation class) as the target.
 *
 * @author César de la Cal <cesar@magic3w.com>
 */
class Route extends RewriteRule
{
	/* The PROTO_* and METHOD_* constants are inherited from RewriteRule,
	 * the single source of truth for them — previously Route redeclared
	 * them here, which duplicated every constant and invited drift. */
	
	/**
	 * The name of a route allows the application to quickly look up the route
	 * from a list of available routes when building URLs to other parts of the
	 * application.
	 *
	 * By default, Spitfire will set the controller::action combination as the
	 * name of the route, making it quick to find anonymous routes.
	 *
	 * @var string
	 */
	private $name = null;
	
	public function getName() :? string
	{
		return $this->name;
	}
	
	public function setName(string $name) : Route
	{
		$this->name = $name;
		return $this;
	}
}
