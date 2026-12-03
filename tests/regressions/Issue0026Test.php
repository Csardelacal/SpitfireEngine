<?php namespace tests\spitfire\regressions;

use magic3w\http\url\reflection\URLReflection;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use spitfire\http\Headers;
use spitfire\http\request\handler\RouterClosureRequestHandler;
use spitfire\http\Request;
use spitfire\http\Response;
use spitfire\core\router\RoutePattern;
use spitfire\io\stream\Stream;

class Issue0026Test extends TestCase
{
	/**
	 * Up until now, when performing a request, the application would mess up the request.
	 *
	 * @see https://github.com/Csardelacal/SpitfireEngine/issues/26
	 */
	public function testIssue1()
	{
		$route = new RoutePattern('/{test}/');
		$handler = new RouterClosureRequestHandler($route, function (string $test) {
			return new Response(Stream::fromString($test));
		});
		
		$request = new Request(
			'GET',
			new URLReflection('https', 'localhost', 443, '/test/', 'hello=world'),
			new Headers(),
			[],
			[],
			Stream::fromString(''),
			[]
		);
		
		$result = $handler->handle($request);
		$this->assertInstanceOf(ResponseInterface::class, $result);
		$this->assertEquals('test', $result->getBody()->getContents());
	}
}
