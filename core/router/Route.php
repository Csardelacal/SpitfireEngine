<?php namespace spitfire\core\router;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use spitfire\core\router\exceptions\RouterCompilerException;
use spitfire\core\router\exceptions\RouterMatchingException;

/**
 * A route is a class that rewrites a URL path (route) that matches a
 * route or pattern (old_route) into a new route that the system can
 * use (new_route) to handle the current request.
 *
 * A Route will only accept Closures, Responses or Paths (including arrays that
 * can be interpreted as Paths by the translation class) as the target.
 *
 * METHOD FLAGS: The range between METHOD_GET and the union of all options
 *
 * @author César de la Cal <cesar@magic3w.com>
 * @phpstan-type METHOD_FLAGS = int<1,127>
 */
class Route
{
	/**
	 * These constants are meant for evaluating if a request should be answered
	 * depending on if the request is done via HTTP(S). This is especially useful
	 * when your application wants to enforce HTTPS for certain requests.
	 */
	const PROTO_HTTP    = 0x01;
	const PROTO_HTTPS   = 0x02;
	const PROTO_ANY     = 0x03;
	
	/**
	 * These constants are intended to allow routes to react differently depending
	 * on the METHOD used to issue the request the server is receiving. Spitfire
	 * accepts any of the standard GET, POST, PUT, DELETE, PATCH, HEAD and OPTIONS
	 * methods.
	 */
	const METHOD_GET     = 0x01;
	const METHOD_POST    = 0x02;
	const METHOD_PUT     = 0x04;
	const METHOD_DELETE  = 0x08;
	const METHOD_PATCH   = 0x10;
	const METHOD_HEAD    = 0x20;
	const METHOD_OPTIONS = 0x40;
	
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
	
	/**
	 * @var RoutePattern
	 */
	private $pattern;
	
	/**
	 *
	 * @var RequestHandlerInterface
	 */
	private RequestHandlerInterface $newRoute;
	
	/**
	 * The HTTP method(s) that this route will respond to. The range of possible values is
	 * from 0 to 0x7F, representing the combination of supported HTTP methods.
	 *
	 * @var METHOD_FLAGS
	 */
	private int $method;
	
	/**
	 * A route is a pattern Spitfire uses to redirect an URL to something else.
	 * It can 'redirect' (without it being a 302) a request to a new URL, it can
	 * directly send back a response or assign a custom controller, action and
	 * object to the request.
	 *
	 * @param RoutePattern $pattern
	 * @param RequestHandlerInterface $new_route
	 * @param METHOD_FLAGS $method
	 */
	public function __construct(RoutePattern $pattern, RequestHandlerInterface $new_route, int $method)
	{
		$this->pattern   = $pattern;
		$this->newRoute  = $new_route;
		$this->method    = $method;
	}
	
	public function getName() :? string
	{
		return $this->name;
	}
	
	public function setName(string $name) : Route
	{
		$this->name = $name;
		return $this;
	}
	
	/**
	 * Checks whether a certain method applies to this route. The route can accept
	 * as many protocols as it wants. The protocols are converted to hex integers
	 * and are AND'd to check whether the selected protocol is included in the
	 * list of admitted ones.
	 *
	 * @throws RouterMatchingException If the method is invalid.
	 * @param self::METHOD_*|string $method
	 * @return boolean
	 */
	public function testMethod($method)
	{
		if (!is_numeric($method)) {
			switch ($method) {
				case 'GET':
					$method = self::METHOD_GET;
					break;
				case 'POST':
					$method = self::METHOD_POST;
					break;
				case 'HEAD':
					$method = self::METHOD_HEAD;
					break;
				case 'PUT':
					$method = self::METHOD_PUT;
					break;
				case 'DELETE':
					$method = self::METHOD_DELETE;
					break;
				case 'OPTIONS':
					$method = self::METHOD_OPTIONS;
					break;
				case 'PATCH':
					$method = self::METHOD_PATCH;
					break;
				default:
					throw new RouterMatchingException('Invalid HTTP method', 2112101439);
			}
		}
		return (bool)($this->method & $method);
	}
	
	/**
	 * @throws RouterMatchingException If the request method is invalid.
	 * @throws RouterCompilerException If the URI pattern cannot be compiled into a regular expression.
	 */
	public function test(ServerRequestInterface $request) : bool
	{
		
		if ($this->testMethod($request->getMethod()) === false) {
			return false;
		}
		
		if ($this->pattern->test($request->getUri()->getPath()) === null) {
			return false;
		}
		
		return true;
	}
	
	/**
	 *
	 * @return RequestHandlerInterface
	 */
	public function getTarget() : RequestHandlerInterface
	{
		return $this->newRoute;
	}
	
	/**
	 *
	 * @return RoutePattern
	 */
	public function getSource()
	{
		return $this->pattern;
	}
	
	public function where(string $var, string $pattern) : self
	{
		$this->pattern->where($var, $pattern);
		return $this;
	}
}
