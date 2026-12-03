<?php

declare(strict_types=1);
namespace spitfire\core\router;

use spitfire\core\router\exceptions\RouterMatchingException;

/*
 * The MIT License
 *
 * Copyright 2017 César de la Cal Bretschneider <cesar@magic3w.com>.
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 */

/**
 * A RoutePatternBuilder turns a RoutePattern back into a concrete URL by
 * substituting its named variables with the values it's given.
 */
class RoutePatternBuilder
{
	/**
	 * The pattern this builder reverses into concrete URLs.
	 *
	 * @var RoutePattern
	 */
	private RoutePattern $pattern;
	
	/**
	 * @param RoutePattern $pattern
	 */
	public function __construct(RoutePattern $pattern)
	{
		$this->pattern = $pattern;
	}
	
	/**
	 * Takes a parameter list and constructs a string URI from the combination
	 * of patterns and parameters.
	 *
	 * @param string[] $parameters
	 * @return ?string
	 * @throws RouterMatchingException
	 */
	public function reverse($parameters) : ?string
	{
		$pattern = $this->pattern->getPattern();
		
		return preg_replace_callback(
			'/\{([^\}]+)\}/',
			function (array $match) use ($parameters, $pattern) : string {
				$pieces = explode(':', $match[1], 2);
				$variable = reset($pieces);
				
				/**
				 * The default value for the variable, if specified should be used if the variable is not present in the
				 * parameters array.
				 */
				$default = $pieces[1]?? null;
				
				if (!array_key_exists($variable, $parameters) && $default === null) {
					throw new RouterMatchingException(
						sprintf('Undefined URL variable %s in %s', $variable, $pattern),
						2110141646
					);
				}
				
				$_ret = $parameters[$variable]?? $default;
				assert(is_string($_ret), 'The variable must be a string');
				return $_ret;
			},
			$pattern
		);
	}
}
