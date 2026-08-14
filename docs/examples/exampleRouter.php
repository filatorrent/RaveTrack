<?php

// .htaccess

/*
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [QSA,L]
*/

declare(strict_types=1); 

// router.php

class Router  
{
    private array $routes = []; 
    
    public function add(string $path, Closure $handler): void
    {
        $this->routes[$path] = $handler;
    }

    public function dispatch(string $path): void
    {
        foreach ($this->routes as $route => $handler) {

            //1️⃣ preg_replace()
            //Je to PHP funkce pro nahrazení části řetězce pomocí regulárního výrazu.

            $pattern = preg_replace("#\{\w+\}#", "([^/]+)", $route);
            // Vezme URL s {něco} a udělá z toho pravidlo, které chytí jakoukoliv hodnotu v té URL.

            if (preg_match("#^$pattern$#", $path, $matches)){

                call_user_func_array($handler, $matches);

                print_r($matches); 
                
                return;
            }
        }

        echo "Page not found"; 
    }
}
 
// index.php

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

require "router/Router.php";

$router = new Router;

$router->add("/RaveTrack/", function(){
  echo "This is homepage";
});

$router->add("/RaveTrack/about", function(){
  echo "This is about me ";
});

$router->add("/RaveTrack/products/{id}", function($id){
  echo "This is page for product $id";
});

$router->add("/RaveTrack/products/{id}/orders/{order_id}", function($id, $order_id){
  echo "This is page for product $id, for order $order_id ";
});

$router->dispatch($path);



// // // string comparison URL router

// class Router  // Třída Router je zodpovědná za směrování požadavků na různé funkce (handlery).
// {
//     private array $routes = [];  // Proměnná $routes bude uchovávat cesty (např. "/home") a jejich příslušné handlery (funkce, které se mají vykonat při přístupu na tuto cestu).
    
//     // Funkce pro přidání nové cesty a jejího handleru do routeru.
//     public function add(string $path, Closure $handler): void
//     {
//         $this->routes[$path] = $handler;  // Přidáme cestu do pole $routes s odpovídajícím handlerem.
//     }

//     // Funkce pro zpracování požadavku na konkrétní cestu.
//     public function dispatch(string $path): void
//     {
//         // Pokud cesta existuje v našem poli $routes, vykonáme její handler.
//         if (array_key_exists($path, $this->routes)){
//             $handler = $this->routes[$path];  // Získáme příslušný handler (funkci) pro danou cestu.
            
//             call_user_func($handler);  // Zavoláme handler pomocí funkce call_user_func.
//         } else {
//             // Pokud daná cesta není definována, vypíšeme zprávu "Page not found" (Stránka nenalezena).
//             echo "Page not found";
//         }
//     }
// }


// // // ukázka simple rooting se switchem DISPACH METOD před změnou

// // získání URL bez hodnot ?=
// $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// switch ($path) {
//   case "/RaveTrack/":
//     echo "This is the homepage";
//     break;

  // case "/RaveTrack/about":
//     echo "This is the about page";
//     break;

//   case "/RaveTrack/contact":
//     echo "This is the contact page";
//     break;

//   default:
//     echo "Page not found";
// }
