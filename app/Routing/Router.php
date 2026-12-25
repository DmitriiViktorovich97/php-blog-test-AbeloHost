<?php

declare(strict_types=1);

namespace App\Routing;

final class Router
{
    /**
     * @var array<int, array{method: string, pattern: string, handler: callable}>
     */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add("GET", $path, $handler);
    }

    private function add(string $method, string $path, callable $handler): void
    {
        if ($path === "" || $path[0] !== "/")
            throw new \InvalidArgumentException("Route path must start with /.");

        $segments = explode("/", trim($path, "/"));
        $regexSegments = [];

        foreach ($segments as $segment)
        {
            if (preg_match("/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/", $segment, $matches) === 1)
            {
                $regexSegments[] = "(?P<" . $matches[1] . ">[^/]+)";
                continue;
            }

            $regexSegments[] = preg_quote($segment, "#");
        }

        $pattern = $path === "/"
            ? "#^/$#D"
            : "#^/" . implode("/", $regexSegments) . "/?$#D";

        $this->routes[] = [
            "method"  => $method,
            "pattern" => $pattern,
            "handler" => $handler,
        ];
    }

    public function dispatch(string $method, string $uri, callable $notFoundHandler): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        if (!is_string($path) || $path === "" || preg_match("/%(?![0-9a-fA-F]{2})/", $path) === 1)
        {
            http_response_code(400);
            echo "Некорректный адрес запроса.";
            return;
        }

        $path = rawurldecode($path);
        $path = $path === "/" ? "/" : rtrim($path, "/");

        $method = strtoupper($method);
        $pathMatched = false;

        foreach ($this->routes as $route)
        {
            if (preg_match($route["pattern"], $path, $matches) !== 1) continue;

            $pathMatched = true;

            if ($route["method"] !== $method) continue;

            $parameters = [];

            foreach ($matches as $key => $value)
                if (is_string($key)) $parameters[$key] = $value;

            ($route["handler"])(...array_values($parameters));
            return;
        }

        if ($pathMatched)
        {
            header("Allow: GET");
            http_response_code(405);
            echo "Метод запроса не поддерживается.";
            return;
        }

        http_response_code(404);
        $notFoundHandler();
    }
}
