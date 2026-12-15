<?php
// Autoload simples de controllers e models
spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

// Captura a rota acessada na URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove o prefixo da subpasta '/lp3_projeto' da URI
$basePath = '/lp3_projeto';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Garante que a barra inicial exista caso a URI fique vazia (acesso a /lp3_projeto ou /lp3_projeto/)
if (empty($uri)) {
    $uri = '/';
}

// Tabela de Roteamento (Mapeamento de Rotas)
$rotas = [
    '/'                                    => ['controller' => 'HomeController',    'metodo' => 'index'],
    '/empresa'                             => ['controller' => 'HomeController',    'metodo' => 'sobre'],
    '/usuarios'                            => ['controller' => 'UsuarioController',    'metodo' => 'index'],
    '/usuarios/adicionar'                  => ['controller' => 'UsuarioController',    'metodo' => 'adicionar'],
    '/usuarios/editar'                     => ['controller' => 'UsuarioController',    'metodo' => 'editar'],
    '/usuarios/excluir'                    => ['controller' => 'UsuarioController',    'metodo' => 'excluir'],
    '/funcionarios'                        => ['controller' => 'FuncionarioController', 'metodo' => 'index'],
    '/funcionarios/adicionar'              => ['controller' => 'FuncionarioController', 'metodo' => 'adicionar'],
    '/funcionarios/editar'                 => ['controller' => 'FuncionarioController', 'metodo' => 'editar'],
    '/funcionarios/excluir'                => ['controller' => 'FuncionarioController', 'metodo' => 'excluir'],
    '/veiculos'                            => ['controller' => 'VeiculoController', 'metodo' => 'index'],
    '/veiculos/adicionar'                  => ['controller' => 'VeiculoController', 'metodo' => 'adicionar'],
    '/veiculos/editar'                     => ['controller' => 'VeiculoController', 'metodo' => 'editar'],
    '/veiculos/excluir'                    => ['controller' => 'VeiculoController', 'metodo' => 'excluir'],
    '/receitas'             => ['controller' => 'ReceitaController', 'metodo' => 'index'],
    '/receitas/adicionar'   => ['controller' => 'ReceitaController', 'metodo' => 'adicionar'],
    '/receitas/editar'      => ['controller' => 'ReceitaController', 'metodo' => 'editar'],
    '/receitas/excluir'     => ['controller' => 'ReceitaController', 'metodo' => 'excluir'],
'/animais'             => ['controller' => 'AnimalController', 'metodo' => 'index'],
'/animais/adicionar'   => ['controller' => 'AnimalController', 'metodo' => 'adicionar'],
'/animais/editar'      => ['controller' => 'AnimalController', 'metodo' => 'editar'],
'/animais/excluir'     => ['controller' => 'AnimalController', 'metodo' => 'excluir'],
'/emprestimos'             => ['controller' => 'EmprestimoController', 'metodo' => 'index'],
'/emprestimos/adicionar'   => ['controller' => 'EmprestimoController', 'metodo' => 'adicionar'],
'/emprestimos/editar'      => ['controller' => 'EmprestimoController', 'metodo' => 'editar'],
'/emprestimos/excluir'     => ['controller' => 'EmprestimoController', 'metodo' => 'excluir'],
'/pacientes'             => ['controller' => 'PacienteController', 'metodo' => 'index'],
'/pacientes/adicionar'   => ['controller' => 'PacienteController', 'metodo' => 'adicionar'],
'/pacientes/editar'      => ['controller' => 'PacienteController', 'metodo' => 'editar'],
'/pacientes/excluir'     => ['controller' => 'PacienteController', 'metodo' => 'excluir'],
'/pedidos'             => ['controller' => 'PedidoController', 'metodo' => 'index'],
'/pedidos/adicionar'   => ['controller' => 'PedidoController', 'metodo' => 'adicionar'],
'/pedidos/editar'      => ['controller' => 'PedidoController', 'metodo' => 'editar'],
'/pedidos/excluir'     => ['controller' => 'PedidoController', 'metodo' => 'excluir'],
'/jogos'             => ['controller' => 'JogoController', 'metodo' => 'index'],
'/jogos/adicionar'   => ['controller' => 'JogoController', 'metodo' => 'adicionar'],
'/jogos/editar'      => ['controller' => 'JogoController', 'metodo' => 'editar'],
'/jogos/excluir'     => ['controller' => 'JogoController', 'metodo' => 'excluir'],
'/substituires'             => ['controller' => 'SubstituirController', 'metodo' => 'index'],
'/substituires/adicionar'   => ['controller' => 'SubstituirController', 'metodo' => 'adicionar'],
'/substituires/editar'      => ['controller' => 'SubstituirController', 'metodo' => 'editar'],
'/substituires/excluir'     => ['controller' => 'SubstituirController', 'metodo' => 'excluir'],

'/musicas'             => ['controller' => 'MusicaController', 'metodo' => 'index'],
'/musicas/adicionar'   => ['controller' => 'MusicaController', 'metodo' => 'adicionar'],
'/musicas/editar'      => ['controller' => 'MusicaController', 'metodo' => 'editar'],
'/musicas/excluir'     => ['controller' => 'MusicaController', 'metodo' => 'excluir'],


'/tudos'             => ['controller' => 'TudoController', 'metodo' => 'index'],
'/tudos/adicionar'   => ['controller' => 'TudoController', 'metodo' => 'adicionar'],
'/tudos/editar'      => ['controller' => 'TudoController', 'metodo' => 'editar'],
'/tudos/excluir'     => ['controller' => 'TudoController', 'metodo' => 'excluir'],

];

// Verificação de existência da rota
if (array_key_exists($uri, $rotas)) {
    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
